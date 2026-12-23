<?php

namespace Services;

use Config\WebSocketBroadcaster;
use InvalidArgumentException;
use Models\TransaksiLaundryDao;

class StatusProsesService
{
    private const STATUS_VALID = ['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Selesai', 'Diambil'];
    private TransaksiLaundryDao $dao;

    public function __construct()
    {
        $this->dao = new TransaksiLaundryDao();
    }

    public function daftar(string $cari = ''): array
    {
        return $this->dao->getAll($cari);
    }

    public function ubahStatus(string $id, string $status): array
    {
        if (!in_array($status, self::STATUS_VALID, true)) {
            throw new InvalidArgumentException('Status pengerjaan tidak valid.');
        }
        if (!$this->dao->findById($id)) {
            throw new InvalidArgumentException('Transaksi tidak ditemukan.');
        }

        $this->dao->updateStatus($id, $status);
        WebSocketBroadcaster::notify('REFRESH_TRANSAKSI', ['id_transaksi' => $id]);
        return $this->dao->findById($id);
    }
}