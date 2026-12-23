<?php

namespace Controllers;

use Core\Controller;
use Services\MonitoringLaporanService;
use Throwable;

class MonitoringLaporanController extends Controller
{
    private MonitoringLaporanService $service;

    public function __construct()
    {
        $this->service = new MonitoringLaporanService();
    }

    public function monitoring(): void
    {
        try {
            $data = $this->service->getMonitoringData();
            $this->json(['status' => 'success', 'data' => $data]);
        } catch (Throwable $e) {
            $this->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function laporan(): void
    {
        try {
            $dari = trim((string) ($_GET['dari'] ?? date('Y-m-01')));
            $sampai = trim((string) ($_GET['sampai'] ?? date('Y-m-d')));
            $data = $this->service->getLaporanPeriode($dari, $sampai);
            $this->json(['status' => 'success', 'data' => $data]);
        } catch (Throwable $e) {
            $this->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }
}