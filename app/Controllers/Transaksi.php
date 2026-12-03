<?php

namespace App\Controllers;

use App\Models\RollModel;
use App\Models\SupplierModel;
use App\Models\TransaksiModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Transaksi extends BaseController
{
    protected TransaksiModel $transaksiModel;
    protected RollModel $rollModel;
    protected SupplierModel $supplierModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->rollModel      = new RollModel();
        $this->supplierModel  = new SupplierModel();
    }

    /**
     * Form Input Transaksi
     */
    public function index()
    {
        $rollList     = $this->rollModel->getRollDetail();
        $supplierList = $this->supplierModel->findAll();
        $selectedRoll = $this->request->getGet('roll');

        $nomorTrx = $this->transaksiModel->generateNomorTransaksi();

        return view('transaksi/form', [
            'title'        => 'Catat Transaksi Mutasi Kain',
            'rollList'     => $rollList,
            'supplierList' => $supplierList,
            'nomorTrx'     => $nomorTrx,
            'selectedRoll' => $selectedRoll,
        ]);
    }

    /**
     * Simpan Transaksi Masuk / Keluar
     */
    public function simpan()
    {
        $tipe = (string) $this->request->getPost('tipe');

        $rules = [
            'tipe'      => 'required|in_list[masuk,keluar]',
            'tanggal'   => 'required',
            'id_roll'   => 'required|is_natural_no_zero',
            'panjang_m' => 'required|numeric|greater_than[0]',
        ];

        if ($tipe === 'masuk') {
            $rules['id_supplier'] = 'required|is_natural_no_zero';
        }

        if (! $this->validate($rules)) {
            session()->setFlashdata('error', 'Validasi gagal: ' . implode(', ', $this->validator->getErrors()));
            return redirect()->back()->withInput();
        }

        $idRoll   = (int) $this->request->getPost('id_roll');
        $panjangM = (float) $this->request->getPost('panjang_m');
        $tanggal  = (string) $this->request->getPost('tanggal');

        // Validasi ketersediaan roll
        $roll = $this->rollModel->find($idRoll);
        if (! $roll) {
            session()->setFlashdata('error', 'Roll yang dipilih tidak valid.');
            return redirect()->back()->withInput();
        }

        // Validasi aplikasi: untuk keluar, panjang harus <= sisa_m
        if ($tipe === 'keluar' && $panjangM > (float)$roll['sisa_m']) {
            session()->setFlashdata('error', 'Gagal: Panjang pemotongan (' . $panjangM . ' m) melebihi sisa meter pada roll (' . $roll['sisa_m'] . ' m).');
            return redirect()->back()->withInput();
        }

        // Generate nomor transaksi server-side
        $noTransaksi = $this->transaksiModel->generateNomorTransaksi($tanggal);
        $idUser = session()->get('id_user') ?? 1;

        $data = [
            'no_transaksi' => $noTransaksi,
            'tipe'         => $tipe,
            'tanggal'      => date('Y-m-d H:i:s', strtotime($tanggal)),
            'id_roll'      => $idRoll,
            'id_supplier'  => $tipe === 'masuk' ? (int)$this->request->getPost('id_supplier') : null,
            'id_user'      => $idUser,
            'panjang_m'    => $panjangM,
            'keterangan'   => trim((string)$this->request->getPost('keterangan')),
        ];

        try {
            $this->transaksiModel->insert($data);

            $tipeLabel = $tipe === 'masuk' ? 'Barang Masuk' : 'Potong Kain';
            session()->setFlashdata('success', "Transaksi {$noTransaksi} ({$tipeLabel}) sebesar {$panjangM} meter berhasil dicatat! Sisa meter otomatis diperbarui.");
            return redirect()->to(base_url('roll'));
        } catch (DatabaseException $e) {
            // Tangkap exception dari trigger BEFORE INSERT
            $errorMsg = $e->getMessage();
            if (strpos($errorMsg, 'Panjang pemotongan melebihi sisa meter') !== false) {
                $errorMsg = 'Panjang pemotongan melebihi sisa meter pada roll yang tersedia.';
            } elseif (strpos($errorMsg, 'Supplier wajib diisi') !== false) {
                $errorMsg = 'Supplier wajib dipilih untuk transaksi barang masuk.';
            }
            session()->setFlashdata('error', 'Transaksi Ditolak: ' . $errorMsg);
            return redirect()->back()->withInput();
        }
    }
}

