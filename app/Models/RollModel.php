<?php

namespace App\Models;

use CodeIgniter\Model;

class RollModel extends Model
{
    protected $table            = 'roll';
    protected $primaryKey       = 'id_roll';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_roll',
        'id_produk',
        'lokasi_rak',
        'panjang_awal_m',
        'sisa_m',
        'status',
    ];

    /**
     * Ambil data detail roll dari view v_roll_detail
     */
    public function getRollDetail(?string $status = null, ?string $search = null)
    {
        $builder = $this->db->table('v_roll_detail');

        if (! empty($status) && strtolower($status) !== 'all') {
            $builder->where('status', strtolower($status));
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('kode_roll', $search)
                ->orLike('nama_kain', $search)
                ->orLike('kode_kain', $search)
                ->orLike('lokasi_rak', $search)
                ->groupEnd();
        }

        $builder->orderBy('id_roll', 'DESC');

        return $builder->get()->getResultArray();
    }

    /**
     * Ambil daftar roll yang butuh perhatian dari v_roll_perhatian
     */
    public function getRollPerhatian()
    {
        return $this->db->table('v_roll_perhatian')
            ->orderBy('id_roll', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Cek apakah roll sudah memiliki transaksi
     */
    public function hasTransactions(int $idRoll): bool
    {
        $count = $this->db->table('transaksi')
            ->where('id_roll', $idRoll)
            ->countAllResults();

        return $count > 0;
    }
}

