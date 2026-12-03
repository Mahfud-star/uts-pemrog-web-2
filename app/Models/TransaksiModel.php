<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id_transaksi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_transaksi',
        'tipe',
        'tanggal',
        'id_roll',
        'id_supplier',
        'id_user',
        'panjang_m',
        'keterangan',
    ];

    /**
     * Dapatkan ringkasan statistik dashboard dari v_dashboard_stat
     */
    public function getDashboardStat()
    {
        return $this->db->table('v_dashboard_stat')->get()->getRowArray();
    }

    /**
     * Generate nomor transaksi server-side unik: TRX-YYYYMMDD-NNN
     */
    public function generateNomorTransaksi(?string $dateTime = null): string
    {
        $date = ! empty($dateTime) ? date('Ymd', strtotime($dateTime)) : date('Ymd');
        $prefix = 'TRX-' . $date . '-';

        $last = $this->like('no_transaksi', $prefix, 'after')
            ->orderBy('id_transaksi', 'DESC')
            ->first();

        if ($last) {
            $lastNo = substr($last['no_transaksi'], strlen($prefix));
            $nextNum = ((int)$lastNo) + 1;
        } else {
            $nextNum = 1;
        }

        return $prefix . str_pad((string)$nextNum, 3, '0', STR_PAD_LEFT);
    }
}

