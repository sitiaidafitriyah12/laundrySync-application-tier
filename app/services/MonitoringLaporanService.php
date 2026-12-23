<?php

namespace Services;

use InvalidArgumentException;
use Models\MonitoringLaporanDao;

class MonitoringLaporanService
{
    private MonitoringLaporanDao $dao;

    public function __construct()
    {
        $this->dao = new MonitoringLaporanDao();
    }

    public function getMonitoringData(): array
    {
        return [
            'ringkasan' => $this->dao->ringkasanDashboard(),
            'sedang_diproses' => $this->dao->transaksiSedangDiproses(),
        ];
    }

    public function getLaporanPeriode(string $dari, string $sampai): array
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
            throw new InvalidArgumentException('Format tanggal harus YYYY-MM-DD.');
        }

        if ($dari > $sampai) {
            throw new InvalidArgumentException('Tanggal awal tidak boleh melebihi tanggal akhir.');
        }

        return $this->dao->laporanPeriode($dari, $sampai);
    }
}