<?php

namespace Models;

use Core\Model;
use PDO;

class TransaksiLaundryDao extends Model
{
    public function getAll(string $cari = ''): array
    {
        if ($cari !== '') {
            $stmt = $this->db->prepare(
                "SELECT * FROM transaksi_laundry
                 WHERE id_transaksi LIKE :q OR pelanggan LIKE :q
                 ORDER BY id_transaksi ASC"
            );
            $stmt->execute(['q' => '%' . $cari . '%']);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $this->db->query("SELECT * FROM transaksi_laundry ORDER BY id_transaksi ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM transaksi_laundry WHERE id_transaksi = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function updateStatus(string $id, string $status): void
    {
        $stmt = $this->db->prepare("UPDATE transaksi_laundry SET status_proses = :s WHERE id_transaksi = :id");
        $stmt->execute(['s' => $status, 'id' => $id]);
    }

    public function updatePembayaran(string $id, int $dibayar, string $waktu): void
    {
        $stmt = $this->db->prepare(
            "UPDATE transaksi_laundry
             SET status_bayar = 'Lunas', dibayar = :d, waktu_pembayaran = :w
             WHERE id_transaksi = :id"
        );
        $stmt->execute(['d' => $dibayar, 'w' => $waktu, 'id' => $id]);
    }

    public function updatePengambilan(string $id, string $waktu): void
    {
        $stmt = $this->db->prepare(
            "UPDATE transaksi_laundry
             SET status_proses = 'Diambil', waktu_pengambilan = :w
             WHERE id_transaksi = :id"
        );
        $stmt->execute(['w' => $waktu, 'id' => $id]);
    }
}