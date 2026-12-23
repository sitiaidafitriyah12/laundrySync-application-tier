<?php

namespace Services;

use Config\WebSocketBroadcaster;
use InvalidArgumentException;
use Models\TransaksiLaundryDao;

class PembayaranService
{
    private TransaksiLaundryDao $dao;

    public function __construct()
    {
        $this->dao = new TransaksiLaundryDao();
    }

    public function bayar(string $id, int $jumlahBayar): array
    {
        $trx = $this->dao->findById($id);
        if (!$trx) {
            throw new InvalidArgumentException('Transaksi tidak ditemukan.');
        }
        if ($trx['status_bayar'] === 'Lunas') {
            throw new InvalidArgumentException('Transaksi sudah berstatus Lunas.');
        }

        $total = (int) $trx['total_biaya'];
        if ($jumlahBayar < $total) {
            throw new InvalidArgumentException(
                'Jumlah bayar (Rp' . number_format($jumlahBayar, 0, ',', '.') .
                ') kurang dari total biaya (Rp' . number_format($total, 0, ',', '.') . ').'
            );
        }

        $waktu = date('Y-m-d H:i:s');
        $this->dao->updatePembayaran($id, $jumlahBayar, $waktu);
        WebSocketBroadcaster::notify('REFRESH_TRANSAKSI', ['id_transaksi' => $id]);

        return [
            'kembalian' => $jumlahBayar - $total,
            'transaksi' => $this->dao->findById($id),
        ];
    }
}