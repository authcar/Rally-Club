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
        $slots       = $this->request->getPost('slots');
        $tambahanQty = $this->request->getPost('tambahan_qty') ?? [];

        if (! $idLapangan || ! $tanggal || empty($slots)) {
            return redirect()->back()->with('error', 'Please select a court, date, and at least 1 time slot.');
        }

        if ($tanggal < date('Y-m-d')) {
            return redirect()->back()->with('error', 'Cannot book for a past date.');
        }

        $lapanganModel = new LapanganModel();
        $court         = $lapanganModel->find($idLapangan);

        if (! $court || $court['status'] !== 'aktif') {
            return redirect()->back()->with('error', 'This court is not available.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // ── Concurrency control (pessimistic locking) ──────────────────
            $locked = $lapanganModel->lockCourtForUpdate($idLapangan);
            if (! $locked || $locked['status'] !== 'aktif') {
                $db->transRollback();
                return redirect()->back()->with('error', 'This court is not available.');
            }

            $alreadyBooked = array_column(
                $lapanganModel->getBookedSlotsForUpdate($idLapangan, $tanggal),
                'jam_ke'
            );
            foreach ($slots as $slot) {
                if (in_array($slot . ':00', $alreadyBooked, true)) {
                    $db->transRollback();
                    return redirect()->back()->with(
                        'error',
                        "Sorry, the {$slot} slot was just booked by another user. Please choose a different time."
                    );
                }
            }

            // ── Calculate pricing ─────────────────────────────────────────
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

            // ── Add-on items ──────────────────────────────────────────────
            $tambahanList  = [];
            $totalTambahan = 0;
            if (! empty($tambahanQty)) {
                $tambahanModel = new TambahanModel();
                foreach ($tambahanQty as $tid => $qty) {
                    $qty  = (int) $qty;
                    if ($qty <= 0) continue;
                    $item = $tambahanModel->find((int) $tid);
                    if ($item && $item['is_active'] && $item['stok'] >= $qty) {
                        $tambahanList[] = array_merge($item, ['qty_ordered' => $qty]);
                        $totalTambahan += $item['harga_sewa'] * $qty;
                    }
                }
            }

            $totalBayar = $totalSlot + $totalTambahan;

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
                    'qty'          => $item['qty_ordered'],
                    'subtotal'     => $item['harga_sewa'] * $item['qty_ordered'],
                ]);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->back()->with('error', 'A system error occurred. Please try again.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Booking failed: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->back()->with('error', 'A system error occurred. Please try again.');
        }

        return redirect()->to('/booking/success/' . $idPemesanan);
    }

    public function success(int $id)
    {
        $userId  = session()->get('user_id');
        $model   = new PemesananModel();
        $booking = $model->getDetailById($id);

        if (! $booking || $booking['id_user'] != $userId) {
            return redirect()->to('/courts')->with('error', 'Booking not found.');
        }

        $detailModel  = new DetailPemesananModel();
        $slots        = $detailModel->getByPemesanan($id);
        $tambahanList = (new TambahanModel())->getByPemesanan($id);

        return view('booking/success', [
            'title'    => 'Booking Confirmed — Rally Club',
            'booking'  => $booking,
            'slots'    => $slots,
            'tambahan' => $tambahanList,
        ]);
    }

    public function history()
    {
        $userId   = session()->get('user_id');
        $model    = new PemesananModel();
        $bookings = $model->getByUser($userId);

        return view('booking/history', [
            'title'    => 'Booking History — Rally Club',
            'bookings' => $bookings,
        ]);
    }

    public function uploadBukti(int $id)
    {
        $userId  = session()->get('user_id');
        $model   = new PemesananModel();
        $booking = $model->find($id);

        if (! $booking || $booking['id_user'] != $userId) {
            return redirect()->to('/booking/history')->with('error', 'Booking not found.');
        }

        $file = $this->request->getFile('bukti_bayar');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'Invalid file.');
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (! in_array($file->getMimeType(), $allowedTypes)) {
            return redirect()->back()->with('error', 'File must be an image (JPG/PNG/WebP).');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->with('error', 'File size must not exceed 2MB.');
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/bukti', $newName);

        $model->update($id, ['bukti_bayar' => $newName]);

        return redirect()->to('/booking/success/' . $id)->with('success', 'Payment proof uploaded successfully!');
    }
}
