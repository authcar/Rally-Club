<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use App\Models\LapanganModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $pemesananModel = new PemesananModel();
        $lapanganModel  = new LapanganModel();

        $stats   = $pemesananModel->getStats();
        $pending = $pemesananModel->getAllWithDetail('menunggu');
        $recent  = array_slice($pemesananModel->getAllWithDetail(), 0, 8);
        $courts  = $lapanganModel->findAll();

        return view('admin/dashboard', [
            'title'   => 'Dashboard Admin — CourtServe',
            'stats'   => $stats,
            'pending' => $pending,
            'recent'  => $recent,
            'courts'  => $courts,
        ]);
    }
}
