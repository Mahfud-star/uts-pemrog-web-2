<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\RollModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Roll extends BaseController
{
    protected RollModel $rollModel;
    protected ProdukModel $produkModel;

    public function __construct()
    {
        $this->rollModel   = new RollModel();
        $this->produkModel = new ProdukModel();
    }

    /**
     * Tampilan Daftar Gulungan
     */
    public function index()
    {
        $statusParam = $this->request->getGet('status');
        $searchParam = $this->request->getGet('q');

        $rollList   = $this->rollModel->getRollDetail($statusParam, $searchParam);
        $produkList = $this->produkModel->orderBy('nama_kain', 'ASC')->findAll();

        return view('roll/index', [
            'title'        => 'Stok Gulungan Kain',
            'rollList'     => $rollList,
            'produkList'   => $produkList,
            'activeStatus' => $statusParam ?? 'all',
            'searchQuery'  => $searchParam ?? '',
            'isAdmin'      => session()->get('role') === 'admin',
        ]);
    }

    /**
     * Simpan Roll Baru
     */
    public function simpan()
    {
        $rules = [
            'kode_roll'      => 'required|min_length[3]|max_length[30]|is_unique[roll.kode_roll]',
            'id_produk'      => 'required|is_natural_no_zero',
            'lokasi_rak'     => 'required|max_length[50]',
            'panjang_awal_m' => 'required|numeric|greater_than[0]',
            'status'         => 'required|in_list[tersedia,habis,rusak]',
        ];

        if (! $this->validate($rules)) {
            session()->setFlashdata('error', 'Validasi gagal: ' . implode(', ', $this->validator->getErrors()));
            return redirect()->back()->withInput();
        }

        $panjangAwal = (float) $this->request->getPost('panjang_awal_m');
        $status      = (string) $this->request->getPost('status');
        $sisa        = $status === 'habis' ? 0.00 : $panjangAwal;

        $data = [
            'kode_roll'      => strtoupper(trim((string)$this->request->getPost('kode_roll'))),
            'id_produk'      => (int) $this->request->getPost('id_produk'),
            'lokasi_rak'     => trim((string)$this->request->getPost('lokasi_rak')),
            'panjang_awal_m' => $panjangAwal,
            'sisa_m'         => $sisa,
            'status'         => $status,
        ];

        $this->rollModel->insert($data);

        session()->setFlashdata('success', 'Roll baru "' . esc($data['kode_roll']) . '" berhasil ditambahkan!');
        return redirect()->to(base_url('roll'));
    }

    /**
     * Update Roll (Lokasi Rak, Panjang Awal, Status; Sisa Meter read-only)
     */
    public function update(int $id)
    {
        $roll = $this->rollModel->find($id);
        if (! $roll) {
            session()->setFlashdata('error', 'Data roll tidak ditemukan.');
            return redirect()->to(base_url('roll'));
        }

        $rules = [
            'lokasi_rak'     => 'required|max_length[50]',
            'panjang_awal_m' => 'required|numeric|greater_than[0]',
            'status'         => 'required|in_list[tersedia,habis,rusak]',
        ];

        if (! $this->validate($rules)) {
            session()->setFlashdata('error', 'Validasi gagal: ' . implode(', ', $this->validator->getErrors()));
            return redirect()->back();
        }

        $data = [
            'lokasi_rak'     => trim((string)$this->request->getPost('lokasi_rak')),
            'panjang_awal_m' => (float)$this->request->getPost('panjang_awal_m'),
            'status'         => (string)$this->request->getPost('status'),
            // Sisa meter dipertahankan (read-only), tidak diubah langsung di sini
        ];

        $this->rollModel->update($id, $data);

        session()->setFlashdata('success', 'Data roll "' . esc($roll['kode_roll']) . '" berhasil diperbarui!');
        return redirect()->to(base_url('roll'));
    }

    /**
     * Hapus Roll
     */
    public function delete(int $id)
    {
        $roll = $this->rollModel->find($id);
        if (! $roll) {
            session()->setFlashdata('error', 'Roll tidak ditemukan.');
            return redirect()->to(base_url('roll'));
        }

        // Cek apakah roll sudah memiliki riwayat transaksi
        if ($this->rollModel->hasTransactions($id)) {
            $msg = 'Roll "' . esc($roll['kode_roll']) . '" tidak dapat dihapus karena sudah memiliki riwayat mutasi transaksi.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => $msg]);
            }
            session()->setFlashdata('error', $msg);
            return redirect()->to(base_url('roll'));
        }

        try {
            $this->rollModel->delete($id);
            $msg = 'Roll "' . esc($roll['kode_roll']) . '" berhasil dihapus.';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
            }
            session()->setFlashdata('success', $msg);
        } catch (DatabaseException $e) {
            $msg = 'Gagal menghapus roll: ' . $e->getMessage();
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => $msg]);
            }
            session()->setFlashdata('error', $msg);
        }

        return redirect()->to(base_url('roll'));
    }
}

