<?php

namespace Core;

use Controllers\ProsesPembayaranController;

class App
{
    public function run(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($base !== '/' && $base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');

        $ctrl = new ProsesPembayaranController();

        if ($uri === '/transaksi' && $method === 'GET') {
            $ctrl->listTransaksi();
        } elseif ($uri === '/transaksi/status' && $method === 'POST') {
            $ctrl->ubahStatus();
        } elseif ($uri === '/transaksi/bayar' && $method === 'POST') {
            $ctrl->catatPembayaran();
        } elseif ($uri === '/transaksi/ambil' && $method === 'POST') {
            $ctrl->catatPengambilan();
        } elseif ($uri === '/monitoring' && $method === 'GET') {
            (new \Controllers\MonitoringLaporanController())->monitoring();
        } elseif ($uri === '/laporan' && $method === 'GET') {
            (new \Controllers\MonitoringLaporanController())->laporan();
        } else {
            $ctrl->notFound();
        }
    }
}