<?php

namespace App\Controllers;

use App\Models\LapanganModel;
use App\Models\PemesananModel;
use App\Models\DetailPemesananModel;
use App\Models\TambahanModel;

class Booking extends BaseController
{
    public function store()
    {
        $userId      = session()->get('user_id');
        $idLapangan  = (int) $this->request->getPost('id_lapangan');
        $tanggal     = $this->request->getPost('tanggal_main');
        $slots       = $this->request->getPost('slots');        // array of "HH:MM"
        $tambahanIds = $this->request->getPost('tambahan') ?? [];

        // Basic validation
        if (! $idLapangan || ! $tanggal || empty($slots)) {
            return redirect()->back()->with('error', 'Pilih lapangan, tanggal, dan minimal 1 slot jam.');
        }

        // Date must be today or future
        if ($tanggal < date('Y-m-d')) {
            return redirect()->back()->with('error', 'Tidak dapat memesan untuk tanggal yang sudah lewat.');
        }

        $lapanganModel = new LapanganModel();
        $court         = $lapanganModel->find($idLapangan);

        if (! $court || $court['status'] !== 'aktif') {
            return redirect()->back()->with('error', 'Lapangan tidak tersedia.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // ── Concurrency control (pessimistic locking) ──────────────────
            // Lock the court row FOR UPDATE. Any other booking for the SAME
            // court must wait here until we commit/rollback, so two users can
            // never pass the conflict check at the same instant (no double-booking).
            $locked = $lapanganModel->lockCourtForUpdate($idLapangan);
            if (! $locked || $locked['status'] !== 'aktif') {
                $db->transRollback();
                return redirect()->back()->with('error', 'Lapangan tidak tersedia.');
            }

            // Re-check conflicts INSIDE the lock with a locking read, so it sees
            // any slot a competing transaction committed while we were waiting.
            $alreadyBooked = array_column(
                $lapanganModel->getBookedSlotsForUpdate($idLapangan, $tanggal),
                'jam_ke'
            );
            foreach ($slots as $slot) {
                if (in_array($slot . ':00', $alreadyBooked, true)) {
                    $db->transRollback();
                    return redirect()->back()->with(
                        'error',
                        "Maaf, slot jam {$slot} baru saja dipesan pengguna lain. Silakan pilih jam yang lain."
                    );
                }
            }

            // ── Calculate pricing (court x duration, by day/night rate) ─────
            $details   = [];
            $totalSlot = 0;
            foreach ($slots as $slot) {
                $hour      = (int) explode(':', $slot)[0];
                $isMalam   = $hour >= 18;
                $harga     = $isMalam ? $court['harga_malam'] : $court['harga_siang'];
                $tipe      = $isMalam ? 'malam' : 'siang';
                $totalSlot += $harga;
                $details[]  = ['jam_ke' => $slot . ':00', 'harga_slot' => $harga, 'tipe_harga' => $tipe];
            }

            // ── Tambahan items (racket/ball/coach) ─────────────────────────
            $tambahanList  = [];
            $totalTambahan = 0;
            if (! empty($tambahanIds)) {
                $tambahanModel = new TambahanModel();
                foreach ($tambahanIds as $tid) {
                    $item = $tambahanModel->find((int) $tid);
                    if ($item && $item['is_active'] && $item['stok'] > 0) {
                        $tambahanList[] = $item;
                        $totalTambahan += $item['harga_sewa'];
                    }
                }
            }

            $totalBayar = $totalSlot + $totalTambahan;

            // ── Insert booking + details + extras (all inside the lock) ─────
            $pemesananModel = new PemesananModel();
            $pemesananModel->insert([
                'id_user'           => $userId,
                'id_lapangan'       => $idLapangan,
                'tanggal_main'      => $tanggal,
                'total_bayar'       => $totalBayar,
                'kode_bayar'        => PemesananModel::generateKodeBayar(),
                'status_pembayaran' => 'menunggu',
            ]);
            $idPemesanan = $pemesananModel->getInsertID();

            $detailModel = new DetailPemesananModel();
            foreach ($details as $d) {
                $d['id_pemesanan'] = $idPemesanan;
                $detailModel->insert($d);
            }

            foreach ($tambahanList as $item) {
                $db->table('pemesanan_tambahan')->insert([
                    'id_pemesanan' => $idPemesanan,
                    'id_tambahan'  => $item['id_tambahan'],
                    'qty'          => 1,
                    'subtotal'     => $item['harga_sewa'],
                ]);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Terjadi kesalahan sistem. Coba lagi.');
            }

            $db->transCommit();   // releases the court lock
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Booking gagal: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem. Coba lagi.');
        }

        return redirect()->to('/booking/success/' . $idPemesanan);
    }

    public function success(int $id)
    {
        $userId = session()->get('user_id');
        $model  = new PemesananModel();
        $booking = $model->getDetailById($id);

        if (! $booking || $booking['id_user'] != $userId) {
            return redirect()->to('/courts')->with('error', 'Pemesanan tidak ditemukan.');
        }

        $detailModel = new DetailPemesananModel();
        $slots       = $detailModel->getByPemesanan($id);
        $tambahanList = (new TambahanModel())->getByPemesanan($id);

        return view('booking/success', [
            'title'    => 'Pemesanan Berhasil — CourtServe',
            'booking'  => $booking,
            'slots'    => $slots,
            'tambahan' => $tambahanList,
        ]);
    }

    public function history()
    {
        $userId  = session()->get('user_id');
        $model   = new PemesananModel();
        $bookings = $model->getByUser($userId);

        return view('booking/history', [
            'title'    => 'Riwayat Pemesanan — CourtServe',
            'bookings' => $bookings,
        ]);
    }

    public function uploadBukti(int $id)
    {
        $userId  = session()->get('user_id');
        $model   = new PemesananModel();
        $booking = $model->find($id);

        if (! $booking || $booking['id_user'] != $userId) {
            return redirect()->to('/booking/history')->with('error', 'Pemesanan tidak ditemukan.');
        }

        $file = $this->request->getFile('bukti_bayar');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (! in_array($file->getMimeType(), $allowedTypes)) {
            return redirect()->back()->with('error', 'File harus berupa gambar (JPG/PNG/WebP).');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->with('error', 'Ukuran file maksimal 2MB.');
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/bukti', $newName);

        $model->update($id, ['bukti_bayar' => $newName]);

        return redirect()->to('/booking/success/' . $id)->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}
