<?php

namespace Controllers;

use Core\Controller;
use Services\PembayaranService;
use Services\PengambilanService;
use Services\StatusProsesService;
use Throwable;

class ProsesPembayaranController extends Controller
{
    private StatusProsesService $statusService;
    private PembayaranService $bayarService;
    private PengambilanService $ambilService;

    public function __construct()
    {
        $this->statusService = new StatusProsesService();
        $this->bayarService = new PembayaranService();
        $this->ambilService = new PengambilanService();
    }

    public function listTransaksi(): void
    {
        try {
            $cari = trim((string) ($_GET['cari'] ?? ''));
            $this->json(['status' => 'success', 'data' => $this->statusService->daftar($cari)]);
        } catch (Throwable $e) {
            $this->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function ubahStatus(): void
    {
        try {
            $id = trim((string) ($_POST['id_transaksi'] ?? ''));
            $status = trim((string) ($_POST['status_proses'] ?? ''));
            $data = $this->statusService->ubahStatus($id, $status);
            $this->json(['status' => 'success', 'message' => 'Status proses diperbarui.', 'data' => $data]);
        } catch (Throwable $e) {
            $this->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function catatPembayaran(): void
    {
        try {
            $id = trim((string) ($_POST['id_transaksi'] ?? ''));
            $dibayar = (int) ($_POST['dibayar'] ?? 0);
            $res = $this->bayarService->bayar($id, $dibayar);
            $this->json([
                'status' => 'success',
                'message' => 'Pembayaran berhasil dicatat.',
                'kembalian' => $res['kembalian'],
                'data' => $res['transaksi'],
            ]);
        } catch (Throwable $e) {
            $this->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function catatPengambilan(): void
    {
        try {
            $id = trim((string) ($_POST['id_transaksi'] ?? ''));
            $data = $this->ambilService->ambil($id);
            $this->json(['status' => 'success', 'message' => 'Waktu pengambilan dicatat.', 'data' => $data]);
        } catch (Throwable $e) {
            $this->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function notFound(): void
    {
        $this->json(['status' => 'error', 'message' => 'Endpoint tidak ditemukan.'], 404);
    }
}