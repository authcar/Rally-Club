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
            'title'    => 'Manage Bookings — Admin',
            'bookings' => $bookings,
            'status'   => $status,
        ]);
    }

    public function detail(int $id)
    {
        $booking = $this->model->getDetailById($id);
        if (! $booking) return redirect()->to('/admin/bookings')->with('error', 'Booking not found.');

        $slots    = (new DetailPemesananModel())->getByPemesanan($id);
        $tambahan = (new TambahanModel())->getByPemesanan($id);

        return view('admin/bookings/detail', [
            'title'    => 'Booking #' . $id,
            'booking'  => $booking,
            'slots'    => $slots,
            'tambahan' => $tambahan,
        ]);
    }

    public function approve(int $id)
    {
        $booking = $this->model->find($id);
        if (! $booking) return redirect()->to('/admin/bookings')->with('error', 'Booking not found.');

        $this->model->update($id, ['status_pembayaran' => 'lunas']);
        return redirect()->to('/admin/bookings')->with('success', 'Payment confirmed ✓');
    }

    public function reject(int $id)
    {
        $booking = $this->model->find($id);
        if (! $booking) return redirect()->to('/admin/bookings')->with('error', 'Booking not found.');

        $catatan = $this->request->getPost('catatan') ?? 'Payment proof is invalid.';
        $this->model->update($id, [
            'status_pembayaran' => 'ditolak',
            'catatan_admin'     => $catatan,
        ]);

        return redirect()->to('/admin/bookings')->with('success', 'Booking rejected.');
    }
}
