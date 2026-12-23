<?php

namespace Models;

use Core\Model;
use PDO;

class MonitoringLaporanDao extends Model
{
    public function ringkasanDashboard(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_transaksi,
                    SUM(CASE WHEN status_proses IN ('Diterima','Dicuci','Dikeringkan','Disetrika') THEN 1 ELSE 0 END) AS sedang_diproses,
                    SUM(CASE WHEN status_proses = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
                    SUM(CASE WHEN status_proses = 'Diambil' THEN 1 ELSE 0 END) AS diambil,
                    SUM(CASE WHEN status_bayar = 'Lunas' THEN 1 ELSE 0 END) AS jumlah_lunas,
                    SUM(CASE WHEN status_bayar = 'Belum Lunas' THEN 1 ELSE 0 END) AS jumlah_belum_lunas,
                    COALESCE(SUM(CASE WHEN status_bayar = 'Lunas' THEN dibayar ELSE 0 END), 0) AS total_pendapatan
                FROM transaksi_laundry";

        $row = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total_transaksi' => (int) ($row['total_transaksi'] ?? 0),
            'sedang_diproses' => (int) ($row['sedang_diproses'] ?? 0),
            'selesai' => (int) ($row['selesai'] ?? 0),
            'diambil' => (int) ($row['diambil'] ?? 0),
            'jumlah_lunas' => (int) ($row['jumlah_lunas'] ?? 0),
            'jumlah_belum_lunas' => (int) ($row['jumlah_belum_lunas'] ?? 0),
            'total_pendapatan' => (int) ($row['total_pendapatan'] ?? 0),
        ];
    }

    public function transaksiSedangDiproses(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM transaksi_laundry
             WHERE status_proses IN ('Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika')
             ORDER BY id_transaksi ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function laporanPeriode(string $dari, string $sampai): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM transaksi_laundry
             WHERE tanggal_masuk BETWEEN :dari AND :sampai
             ORDER BY tanggal_masuk ASC, id_transaksi ASC"
        );
        $stmt->execute([
            'dari' => $dari,
            'sampai' => $sampai,
        ]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmtRekap = $this->db->prepare(
            "SELECT
                COUNT(*) AS jumlah_transaksi,
                COALESCE(SUM(total_biaya), 0) AS total_tagihan,
                COALESCE(SUM(CASE WHEN status_bayar = 'Lunas' THEN dibayar ELSE 0 END), 0) AS total_pendapatan
             FROM transaksi_laundry
             WHERE tanggal_masuk BETWEEN :dari AND :sampai"
        );
        $stmtRekap->execute([
            'dari' => $dari,
            'sampai' => $sampai,
        ]);
        $rekap = $stmtRekap->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'rekap' => [
                'jumlah_transaksi' => (int) ($rekap['jumlah_transaksi'] ?? 0),
                'total_tagihan' => (int) ($rekap['total_tagihan'] ?? 0),
                'total_pendapatan' => (int) ($rekap['total_pendapatan'] ?? 0),
            ],
            'transaksi' => $rows,
        ];
    }
}