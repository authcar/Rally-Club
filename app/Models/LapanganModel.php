<?php

namespace App\Models;

use CodeIgniter\Model;

class LapanganModel extends Model
{
    protected $table         = 'lapangan';
    protected $primaryKey    = 'id_lapangan';
    protected $allowedFields = [
        'nama_lapangan', 'jenis', 'harga_siang', 'harga_malam',
        'deskripsi', 'fasilitas', 'foto', 'status',
    ];
    protected $useTimestamps = true;

    /** All active courts, optional filter by jenis */
    public function getAll(?string $jenis = null): array
    {
        $builder = $this->where('status', 'aktif');
        if ($jenis) {
            $builder->where('jenis', $jenis);
        }
        return $builder->findAll();
    }

    /** Return booked hour slots for a court on a given date (TIME strings) */
    public function getBookedSlots(int $idLapangan, string $tanggal): array
    {
        $db = \Config\Database::connect();
        return $db->table('detail_pemesanan dp')
            ->select('dp.jam_ke')
            ->join('pemesanan p', 'p.id_pemesanan = dp.id_pemesanan')
            ->where('p.id_lapangan', $idLapangan)
            ->where('p.tanggal_main', $tanggal)
            ->whereIn('p.status_pembayaran', ['menunggu', 'lunas'])
            ->get()
            ->getResultArray();
    }

    /**
     * Pessimistic lock — lock this court row FOR UPDATE so concurrent bookings
     * for the same court are serialized. Must be called inside a transaction.
     * Returns the locked court row, or null if it doesn't exist.
     */
    public function lockCourtForUpdate(int $idLapangan): ?array
    {
        return $this->db->query(
            'SELECT * FROM lapangan WHERE id_lapangan = ? FOR UPDATE',
            [$idLapangan]
        )->getRowArray() ?: null;
    }

    /**
     * Booked slots for a court+date read as a LOCKING read (FOR UPDATE).
     * Bypasses the REPEATABLE READ snapshot so it sees the latest committed
     * bookings — use this for the in-transaction double-booking re-check.
     */
    public function getBookedSlotsForUpdate(int $idLapangan, string $tanggal): array
    {
        return $this->db->query(
            'SELECT dp.jam_ke
               FROM detail_pemesanan dp
               JOIN pemesanan p ON p.id_pemesanan = dp.id_pemesanan
              WHERE p.id_lapangan = ?
                AND p.tanggal_main = ?
                AND p.status_pembayaran IN ("menunggu", "lunas")
              FOR UPDATE',
            [$idLapangan, $tanggal]
        )->getResultArray();
    }

    /** Return maintenance slots for a court */
    public function getMaintenanceSlots(int $idLapangan): array
    {
        $db = \Config\Database::connect();
        return $db->table('jadwal_operasional')
            ->where('id_lapangan', $idLapangan)
            ->where('status', 'maintenance')
            ->get()
            ->getResultArray();
    }

    /** Count today's bookings that are pending or paid (for the live stat tile) */
    public function countBookingsToday(): int
    {
        $db = \Config\Database::connect();
        return $db->table('pemesanan')
            ->where('tanggal_main', date('Y-m-d'))
            ->whereIn('status_pembayaran', ['menunggu', 'lunas'])
            ->countAllResults();
    }

    public function toggleStatus(int $id): bool
    {
        $court = $this->find($id);
        if (! $court) return false;
        $newStatus = $court['status'] === 'aktif' ? 'maintenance' : 'aktif';
        return $this->update($id, ['status' => $newStatus]);
    }
}
