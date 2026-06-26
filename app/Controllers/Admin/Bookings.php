<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use App\Models\DetailPemesananModel;
use App\Models\TambahanModel;

class Bookings extends BaseController
{
    protected PemesananModel $model;

    public function __construct()
    {
        $this->model = new PemesananModel();
    }

    public function index()
    {
        $status   = $this->request->getGet('status') ?? '';
        $bookings = $this->model->getAllWithDetail($status);

        return view('admin/bookings/index', [
            'title'    => 'Kelola Pemesanan — Admin',
            'bookings' => $bookings,
            'status'   => $status,
        ]);
    }

    public function detail(int $id)
    {
        $booking = $this->model->getDetailById($id);
        if (! $booking) return redirect()->to('/admin/bookings')->with('error', 'Pemesanan tidak ditemukan.');

        $slots    = (new DetailPemesananModel())->getByPemesanan($id);
        $tambahan = (new TambahanModel())->getByPemesanan($id);

        return view('admin/bookings/detail', [
            'title'    => 'Detail Pemesanan #' . $id,
            'booking'  => $booking,
            'slots'    => $slots,
            'tambahan' => $tambahan,
        ]);
    }

    public function approve(int $id)
    {
        $booking = $this->model->find($id);
        if (! $booking) return redirect()->to('/admin/bookings')->with('error', 'Pemesanan tidak ditemukan.');

        $this->model->update($id, ['status_pembayaran' => 'lunas']);
        return redirect()->to('/admin/bookings')->with('success', 'Pembayaran dikonfirmasi ✓');
    }

    public function reject(int $id)
    {
        $booking = $this->model->find($id);
        if (! $booking) return redirect()->to('/admin/bookings')->with('error', 'Pemesanan tidak ditemukan.');

        $catatan = $this->request->getPost('catatan') ?? 'Bukti pembayaran tidak valid.';
        $this->model->update($id, [
            'status_pembayaran' => 'ditolak',
            'catatan_admin'     => $catatan,
        ]);

        return redirect()->to('/admin/bookings')->with('success', 'Pemesanan ditolak.');
    }
}
