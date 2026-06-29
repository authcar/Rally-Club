<?php

namespace App\Controllers;

use App\Models\LapanganModel;
use App\Models\TambahanModel;

class Courts extends BaseController
{
    protected LapanganModel $lapanganModel;

    public function __construct()
    {
        $this->lapanganModel = new LapanganModel();
    }

    public function index()
    {
        $jenis  = $this->request->getGet('jenis');
        $courts = $this->lapanganModel->getAll($jenis ?: null);

        $allCourts = $this->lapanganModel->getAll(null);
        $stats = [
            'total'          => count($allCourts),
            'indoor'         => count(array_filter($allCourts, fn ($c) => $c['jenis'] === 'indoor')),
            'outdoor'        => count(array_filter($allCourts, fn ($c) => $c['jenis'] === 'outdoor')),
            'bookingHariIni' => $this->lapanganModel->countBookingsToday(),
        ];

        return view('courts/index', [
            'title'   => 'Courts — Rally Club',
            'courts'  => $courts,
            'jenis'   => $jenis,
            'stats'   => $stats,
        ]);
    }

    public function detail(int $id)
    {
        $court = $this->lapanganModel->find($id);
        if (! $court) {
            return redirect()->to('/courts')->with('error', 'Court not found.');
        }

        $tambahan = (new TambahanModel())->getActive();
        $today    = date('Y-m-d');

        return view('courts/detail', [
            'title'    => $court['nama_lapangan'] . ' — Rally Club',
            'court'    => $court,
            'tambahan' => $tambahan,
            'today'    => $today,
        ]);
    }

    /** AJAX endpoint — returns booked slots as JSON */
    public function getSlots(int $id)
    {
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return $this->response->setJSON(['error' => 'Invalid date format']);
        }

        $bookedSlots      = $this->lapanganModel->getBookedSlots($id, $tanggal);
        $maintenanceSlots = $this->lapanganModel->getMaintenanceSlots($id);
        $court            = $this->lapanganModel->find($id);

        return $this->response->setJSON([
            'booked'      => array_column($bookedSlots, 'jam_ke'),
            'maintenance' => array_column($maintenanceSlots, 'jam_mulai'),
            'status'      => $court['status'] ?? 'aktif',
        ]);
    }
}
