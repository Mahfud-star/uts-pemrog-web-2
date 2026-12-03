<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;

class Katalog extends BaseController
{
    protected ProdukModel $produkModel;
    protected KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->produkModel   = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $kategoriParam = $this->request->getGet('kategori');
        $searchParam   = $this->request->getGet('q');

        $katalogList  = $this->produkModel->getKatalog($kategoriParam, $searchParam);
        $kategoriList = $this->kategoriModel->findAll();

        return view('katalog/index', [
            'title'          => 'E-Katalog Kain',
            'katalogList'    => $katalogList,
            'kategoriList'   => $kategoriList,
            'activeKategori' => $kategoriParam ?? 'all',
            'searchQuery'    => $searchParam ?? '',
        ]);
    }

    public function detail(int|string $kode)
    {
        $produk = $this->produkModel->getKatalogDetail($kode);

        if (! $produk) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Produk kain tidak ditemukan.',
                ]);
            }
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk kain tidak ditemukan.');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $produk,
            ]);
        }

        return view('katalog/detail', [
            'title'  => $produk['nama_kain'],
            'produk' => $produk,
        ]);
    }
}
