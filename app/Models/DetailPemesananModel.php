<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPemesananModel extends Model
{
    protected $table         = 'detail_pemesanan';
    protected $primaryKey    = 'id_detail';
    protected $allowedFields = ['id_pemesanan', 'jam_ke', 'harga_slot', 'tipe_harga'];
    protected $useTimestamps = false;

    public function getByPemesanan(int $idPemesanan): array
    {
        return $this->where('id_pemesanan', $idPemesanan)
                    ->orderBy('jam_ke', 'ASC')
                    ->findAll();
    }
}
