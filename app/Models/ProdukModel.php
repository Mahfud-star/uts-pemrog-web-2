<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id_produk';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_kain',
        'nama_kain',
        'id_kategori',
        'warna',
        'lebar_cm',
        'gramasi',
        'harga_per_meter',
        'deskripsi',
        'foto',
        'tampil_katalog',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil semua produk dengan nama kategori dan jumlah roll
     */
    public function getProdukWithKategori(?string $kategori = null, ?string $search = null)
    {
        $builder = $this->db->table('produk p')
            ->select('p.*, k.nama_kategori, COUNT(r.id_roll) as total_roll')
            ->join('kategori k', 'k.id_kategori = p.id_kategori', 'inner')
            ->join('roll r', 'r.id_produk = p.id_produk', 'left')
            ->groupBy('p.id_produk')
            ->orderBy('p.id_produk', 'DESC');

        if (! empty($kategori) && strtolower($kategori) !== 'all') {
            $builder->where('LOWER(k.nama_kategori)', strtolower($kategori));
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('p.nama_kain', $search)
                ->orLike('p.kode_kain', $search)
                ->orLike('p.warna', $search)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Ambil data dari v_katalog untuk E-Katalog Publik
     */
    public function getKatalog(?string $kategori = null, ?string $search = null)
    {
        $builder = $this->db->table('v_katalog');

        if (! empty($kategori) && strtolower($kategori) !== 'all') {
            $builder->where('LOWER(nama_kategori)', strtolower($kategori));
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('nama_kain', $search)
                ->orLike('kode_kain', $search)
                ->orLike('warna', $search)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Ambil detail satu produk dari v_katalog
     */
    public function getKatalogDetail(int|string $idOrKode)
    {
        $builder = $this->db->table('v_katalog');
        if (is_numeric($idOrKode)) {
            $builder->where('id_produk', (int)$idOrKode);
        } else {
            $builder->where('kode_kain', $idOrKode);
        }

        return $builder->get()->getRowArray();
    }

    /**
     * Cek apakah produk memiliki roll aktif/terkait
     */
    public function hasRolls(int $idProduk): bool
    {
        $count = $this->db->table('roll')
            ->where('id_produk', $idProduk)
            ->countAllResults();

        return $count > 0;
    }
}
