<?php

namespace App\Models;

use CodeIgniter\Model;

class PemesananModel extends Model
{
    protected $table         = 'pemesanan';
    protected $primaryKey    = 'id_pemesanan';
    protected $allowedFields = [
        'id_user', 'id_lapangan', 'tanggal_main', 'total_bayar',
        'kode_bayar', 'bukti_bayar', 'status_pembayaran', 'catatan_admin',
    ];
    protected $useTimestamps = true;

    /** Generate unique payment code */
    public static function generateKodeBayar(): string
    {
        return 'CS-' . strtoupper(substr(md5(uniqid()), 0, 8));
    }

    /** Bookings with court + user info for admin */
    public function getAllWithDetail(string $status = ''): array
    {
        $builder = $this->db->table('pemesanan p')
            ->select('p.*, u.nama AS nama_user, u.email, u.no_telp, l.nama_lapangan, l.jenis')
            ->join('users u', 'u.id_user = p.id_user')
            ->join('lapangan l', 'l.id_lapangan = p.id_lapangan')
            ->orderBy('p.created_at', 'DESC');

        if ($status) {
            $builder->where('p.status_pembayaran', $status);
        }

        return $builder->get()->getResultArray();
    }

    /** History for a specific customer */
    public function getByUser(int $userId): array
    {
        return $this->db->table('pemesanan p')
            ->select('p.*, l.nama_lapangan, l.jenis, l.foto')
            ->join('lapangan l', 'l.id_lapangan = p.id_lapangan')
            ->where('p.id_user', $userId)
            ->orderBy('p.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /** Single booking with full details */
    public function getDetailById(int $id): ?array
    {
        $row = $this->db->table('pemesanan p')
            ->select('p.*, u.nama AS nama_user, u.email, u.no_telp, l.nama_lapangan, l.jenis, l.foto, l.harga_siang, l.harga_malam')
            ->join('users u', 'u.id_user = p.id_user')
            ->join('lapangan l', 'l.id_lapangan = p.id_lapangan')
            ->where('p.id_pemesanan', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    /** Admin: count stats */
    public function getStats(): array
    {
        $today = date('Y-m-d');
        return [
            'menunggu'    => $this->where('status_pembayaran', 'menunggu')->countAllResults(false),
            'lunas'       => $this->where('status_pembayaran', 'lunas')->countAllResults(false),
            'hari_ini'    => $this->where('tanggal_main', $today)->countAllResults(false),
            'pendapatan'  => $this->db->table('pemesanan')
                                ->selectSum('total_bayar')
                                ->where('status_pembayaran', 'lunas')
                                ->get()->getRowArray()['total_bayar'] ?? 0,
        ];
    }
}
