<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Produk extends BaseController
{
    protected ProdukModel $produkModel;
    protected KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->produkModel   = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
    }

    /**
     * Daftar Master Produk
     */
    public function index()
    {
        $kategoriParam = $this->request->getGet('kategori');
        $searchParam   = $this->request->getGet('q');

        $produkList   = $this->produkModel->getProdukWithKategori($kategoriParam, $searchParam);
        $kategoriList = $this->kategoriModel->findAll();

        return view('produk/index', [
            'title'          => 'Data Produk Kain',
            'produkList'     => $produkList,
            'kategoriList'   => $kategoriList,
            'activeKategori' => $kategoriParam ?? 'all',
            'searchQuery'    => $searchParam ?? '',
            'isAdmin'        => session()->get('role') === 'admin',
        ]);
    }

    /**
     * Form Tambah Produk
     */
    public function tambah()
    {
        return view('produk/form', [
            'title'        => 'Tambah Produk Kain',
            'kategoriList' => $this->kategoriModel->findAll(),
            'produk'       => null,
            'isEdit'       => false,
        ]);
    }

    /**
     * Simpan Produk Baru
     */
    public function simpan()
    {
        $rules = [
            'kode_kain'       => 'required|min_length[3]|max_length[30]|is_unique[produk.kode_kain]',
            'nama_kain'       => 'required|min_length[3]|max_length[150]',
            'id_kategori'     => 'required|is_natural_no_zero',
            'harga_per_meter' => 'required|numeric|greater_than[0]',
            'foto'            => 'permit_empty|uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fotoName = null;
        $fotoFile = $this->request->getFile('foto');
        if ($fotoFile && $fotoFile->isValid() && ! $fotoFile->hasMoved()) {
            $fotoName = $fotoFile->getRandomName();
            $fotoFile->move(FCPATH . 'uploads/produk', $fotoName);
        }

        $data = [
            'kode_kain'       => strtoupper(trim((string)$this->request->getPost('kode_kain'))),
            'nama_kain'       => trim((string)$this->request->getPost('nama_kain')),
            'id_kategori'     => (int)$this->request->getPost('id_kategori'),
            'warna'           => trim((string)$this->request->getPost('warna')),
            'lebar_cm'        => $this->request->getPost('lebar_cm') ?: null,
            'gramasi'         => $this->request->getPost('gramasi') ?: null,
            'harga_per_meter' => (float)$this->request->getPost('harga_per_meter'),
            'deskripsi'       => trim((string)$this->request->getPost('deskripsi')),
            'foto'            => $fotoName,
            'tampil_katalog'  => $this->request->getPost('tampil_katalog') ? 1 : 0,
        ];

        $this->produkModel->insert($data);

        session()->setFlashdata('success', 'Produk "' . esc($data['nama_kain']) . '" berhasil disimpan!');
        return redirect()->to(base_url('produk'));
    }

    /**
     * Form Edit Produk
     */
    public function edit(int $id)
    {
        $produk = $this->produkModel->find($id);
        if (! $produk) {
            throw PageNotFoundException::forPageNotFound('Produk dengan ID ' . $id . ' tidak ditemukan.');
        }

        return view('produk/form', [
            'title'        => 'Edit Produk: ' . $produk['nama_kain'],
            'kategoriList' => $this->kategoriModel->findAll(),
            'produk'       => $produk,
            'isEdit'       => true,
        ]);
    }

    /**
     * Update Produk
     */
    public function update(int $id)
    {
        $produk = $this->produkModel->find($id);
        if (! $produk) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $rules = [
            'kode_kain'       => "required|min_length[3]|max_length[30]|is_unique[produk.kode_kain,id_produk,{$id}]",
            'nama_kain'       => 'required|min_length[3]|max_length[150]',
            'id_kategori'     => 'required|is_natural_no_zero',
            'harga_per_meter' => 'required|numeric|greater_than[0]',
            'foto'            => 'permit_empty|uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fotoName = $produk['foto'];
        $fotoFile = $this->request->getFile('foto');
        if ($fotoFile && $fotoFile->isValid() && ! $fotoFile->hasMoved()) {
            // Hapus foto lama jika ada
            if (! empty($produk['foto']) && file_exists(FCPATH . 'uploads/produk/' . $produk['foto'])) {
                @unlink(FCPATH . 'uploads/produk/' . $produk['foto']);
            }
            $fotoName = $fotoFile->getRandomName();
            $fotoFile->move(FCPATH . 'uploads/produk', $fotoName);
        }

        $data = [
            'kode_kain'       => strtoupper(trim((string)$this->request->getPost('kode_kain'))),
            'nama_kain'       => trim((string)$this->request->getPost('nama_kain')),
            'id_kategori'     => (int)$this->request->getPost('id_kategori'),
            'warna'           => trim((string)$this->request->getPost('warna')),
            'lebar_cm'        => $this->request->getPost('lebar_cm') ?: null,
            'gramasi'         => $this->request->getPost('gramasi') ?: null,
            'harga_per_meter' => (float)$this->request->getPost('harga_per_meter'),
            'deskripsi'       => trim((string)$this->request->getPost('deskripsi')),
            'foto'            => $fotoName,
            'tampil_katalog'  => $this->request->getPost('tampil_katalog') ? 1 : 0,
        ];

        $this->produkModel->update($id, $data);

        session()->setFlashdata('success', 'Data produk "' . esc($data['nama_kain']) . '" berhasil diperbarui!');
        return redirect()->to(base_url('produk'));
    }

    /**
     * Hapus Produk (Khusus Role Admin)
     */
    public function delete(int $id)
    {
        // 1. Verifikasi role admin di sisi server (tolak 403 untuk staff)
        if (session()->get('role') !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akses Ditolak: Hanya Administrator yang berhak menghapus master produk.',
            ]);
        }

        $produk = $this->produkModel->find($id);
        if (! $produk) {
            session()->setFlashdata('error', 'Produk tidak ditemukan.');
            return redirect()->to(base_url('produk'));
        }

        // 2. Cek apakah produk memiliki relasi roll
        if ($this->produkModel->hasRolls($id)) {
            $msg = 'Produk "' . esc($produk['nama_kain']) . '" tidak dapat dihapus karena masih memiliki gulungan roll di gudang.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => $msg,
                ]);
            }
            session()->setFlashdata('error', $msg);
            return redirect()->to(base_url('produk'));
        }

        try {
            // Hapus file foto jika ada
            if (! empty($produk['foto']) && file_exists(FCPATH . 'uploads/produk/' . $produk['foto'])) {
                @unlink(FCPATH . 'uploads/produk/' . $produk['foto']);
            }

            $this->produkModel->delete($id);

            $msg = 'Produk "' . esc($produk['nama_kain']) . '" berhasil dihapus.';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
            }
            session()->setFlashdata('success', $msg);
        } catch (DatabaseException $e) {
            $msg = 'Gagal menghapus produk: Terikat dengan data lain di sistem.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => $msg]);
            }
            session()->setFlashdata('error', $msg);
        }

        return redirect()->to(base_url('produk'));
    }
}

