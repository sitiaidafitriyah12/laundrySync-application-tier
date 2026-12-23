<?php

namespace Services;

use Config\WebSocketBroadcaster;
use InvalidArgumentException;
use Models\TransaksiLaundryDao;

class PengambilanService
{
    private TransaksiLaundryDao $dao;

    public function __construct()
    {
        $this->dao = new TransaksiLaundryDao();
    }

    public function ambil(string $id): array
    {
        $trx = $this->dao->findById($id);
        if (!$trx) {
            throw new InvalidArgumentException('Transaksi tidak ditemukan.');
        }
        if ($trx['status_bayar'] !== 'Lunas') {
            throw new InvalidArgumentException('Laundry belum dapat diambil karena status pembayaran Belum Lunas.');
        }
        if ($trx['status_proses'] === 'Diambil') {
            throw new InvalidArgumentException('Laundry sudah tercatat Diambil.');
        }

        $waktu = date('Y-m-d H:i:s');
        $this->dao->updatePengambilan($id, $waktu);
        WebSocketBroadcaster::notify('REFRESH_TRANSAKSI', ['id_transaksi' => $id]);

        return $this->dao->findById($id);
    }
}