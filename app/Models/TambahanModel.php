<?php

namespace App\Models;

use CodeIgniter\Model;

class TambahanModel extends Model
{
    protected $table         = 'tambahan';
    protected $primaryKey    = 'id_tambahan';
    protected $allowedFields = ['nama_item', 'harga_sewa', 'stok', 'satuan', 'is_active'];
    protected $useTimestamps = false;

    public function getActive(): array
    {
        return $this->where('is_active', 1)->findAll();
    }

    public function getByPemesanan(int $idPemesanan): array
    {
        return $this->db->table('pemesanan_tambahan pt')
            ->select('pt.*, t.nama_item, t.satuan')
            ->join('tambahan t', 't.id_tambahan = pt.id_tambahan')
            ->where('pt.id_pemesanan', $idPemesanan)
            ->get()
            ->getResultArray();
    }
}
