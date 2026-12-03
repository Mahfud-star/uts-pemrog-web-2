<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="page-header flex-between">
    <div>
        <h2 class="page-title">Form Input Transaksi Mutasi Kain</h2>
        <p class="text-muted">Catat barang masuk dari supplier atau pemotongan/keluarnya kain dari gulungan roll.</p>
    </div>
    <a href="<?= base_url('roll') ?>" class="btn-secondary">
        <i class='bx bx-arrow-back'></i> Kembali ke Stok Roll
    </a>
</div>

<div class="card form-card">
    <form action="<?= base_url('transaksi/simpan') ?>" method="POST" id="formTransaksi">
        <?= csrf_field() ?>

        <!-- TIPE TRANSAKSI (Masuk / Keluar) -->
        <div class="form-group">
            <label class="form-label">Tipe Transaksi <span class="text-danger">*</span></label>
            <div class="radio-group">
                <label class="radio-card">
                    <input type="radio" name="tipe" value="masuk" id="tipe-masuk" <?= (old('tipe', request()->getGet('tipe') ?? 'masuk') === 'masuk') ? 'checked' : '' ?>>
                    <div class="radio-content">
                        <i class='bx bx-log-in-circle text-success'></i>
                        <span>Barang Masuk (Restok)</span>
                    </div>
                </label>
                <label class="radio-card">
                    <input type="radio" name="tipe" value="keluar" id="tipe-keluar" <?= (old('tipe', request()->getGet('tipe')) === 'keluar') ? 'checked' : '' ?>>
                    <div class="radio-content">
                        <i class='bx bx-log-out-circle text-danger'></i>
                        <span>Barang Keluar (Potong Kain)</span>
                    </div>
                </label>
            </div>
        </div>

        <!-- GRID FORM -->
        <div class="form-grid">
            <div class="form-group">
                <label for="no_transaksi" class="form-label">No. Transaksi <small style="color:var(--text-muted);">(Server-Generated)</small></label>
                <input type="text" id="no_transaksi" class="form-control" name="no_transaksi_preview"
                    value="<?= esc($nomorTrx) ?>" readonly style="background:#f1f5f9; font-weight:600;">
                <small class="text-muted">Nomor transaksi dibuat otomatis oleh server sesuai tanggal transaksi.</small>
            </div>

            <div class="form-group">
                <label for="tanggal" class="form-label">Tanggal & Jam <span class="text-danger">*</span></label>
                <input type="datetime-local" id="tanggal" class="form-control" name="tanggal"
                    value="<?= esc(old('tanggal', date('Y-m-d\TH:i'))) ?>" required>
            </div>

            <!-- INPUT SUPPLIER (Hanya untuk Barang Masuk) -->
            <div class="form-group" id="grup-supplier">
                <label for="id_supplier" class="form-label">Supplier Rekanan <span class="text-danger">*</span></label>
                <select id="id_supplier" name="id_supplier" class="form-control">
                    <option value="">-- Pilih Supplier --</option>
                    <?php foreach ($supplierList as $s): ?>
                        <option value="<?= $s['id_supplier'] ?>" <?= (old('id_supplier') == $s['id_supplier']) ? 'selected' : '' ?>>
                            <?= esc($s['nama_supplier']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_roll" class="form-label">Pilih Roll Kain <span class="text-danger">*</span></label>
                <select id="id_roll" name="id_roll" class="form-control" required>
                    <option value="">-- Pilih Roll / Kain --</option>
                    <?php foreach ($rollList as $rl): ?>
                        <?php
                        $isSelected = (old('id_roll', $selectedRoll) == $rl['id_roll']);
                        ?>
                        <option value="<?= $rl['id_roll'] ?>"
                                data-sisa="<?= (float)$rl['sisa_m'] ?>"
                                data-status="<?= esc($rl['status']) ?>"
                                <?= $isSelected ? 'selected' : '' ?>>
                            <?= esc($rl['kode_roll']) ?> - <?= esc($rl['nama_kain']) ?> (Sisa: <?= number_format((float)$rl['sisa_m'], 2) ?> m, Status: <?= esc(ucfirst($rl['status'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div id="infoRollSelected" style="margin-top: 6px; font-size: 13px; color: var(--primary-color); display: none;"></div>
            </div>

            <div class="form-group">
                <label for="panjang_m" class="form-label">Panjang (Meter) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" step="0.01" min="0.01" id="panjang_m" class="form-control" name="panjang_m"
                        placeholder="Contoh: 12.50" value="<?= esc(old('panjang_m')) ?>" required>
                    <span class="input-group-text">m</span>
                </div>
                <div id="peringatanSisa" style="display:none; color: #ef4444; font-size: 12px; margin-top: 4px;">
                    <i class='bx bx-error-circle'></i> Panjang potong melebihi sisa meter pada roll yang dipilih!
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-top: 16px;">
            <label for="keterangan" class="form-label">Keterangan / Catatan Transaksi</label>
            <textarea id="keterangan" name="keterangan" class="form-control" rows="3"
                placeholder="Contoh: Restok batch supplier atau Penjualan ke konveksi kemeja..."><?= esc(old('keterangan')) ?></textarea>
        </div>

        <hr class="form-divider">

        <div class="form-actions">
            <a href="<?= base_url('roll') ?>" class="btn-secondary" style="display:inline-flex; align-items:center; gap:6px;">
                Batal
            </a>
            <button type="submit" class="btn-primary" id="btnSimpanTrx">
                <i class='bx bx-save'></i> Simpan Transaksi
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const radioMasuk = document.getElementById('tipe-masuk');
    const radioKeluar = document.getElementById('tipe-keluar');
    const grupSupplier = document.getElementById('grup-supplier');
    const inputSupplier = document.getElementById('id_supplier');
    const selectRoll = document.getElementById('id_roll');
    const inputPanjang = document.getElementById('panjang_m');
    const peringatanSisa = document.getElementById('peringatanSisa');
    const infoRoll = document.getElementById('infoRollSelected');
    const btnSimpan = document.getElementById('btnSimpanTrx');

    function updateFormVisibility() {
        if (radioKeluar.checked) {
            grupSupplier.style.display = 'none';
            inputSupplier.removeAttribute('required');
            inputSupplier.value = '';
        } else {
            grupSupplier.style.display = 'block';
            inputSupplier.setAttribute('required', 'required');
        }
        checkSisaValidasi();
    }

    function checkSisaValidasi() {
        const selectedOption = selectRoll.options[selectRoll.selectedIndex];
        if (!selectedOption || !selectedOption.value) {
            infoRoll.style.display = 'none';
            peringatanSisa.style.display = 'none';
            btnSimpan.removeAttribute('disabled');
            return;
        }

        const sisa = parseFloat(selectedOption.getAttribute('data-sisa')) || 0;
        const status = selectedOption.getAttribute('data-status');
        infoRoll.textContent = `Sisa meter saat ini: ${sisa.toFixed(2)} m (Status: ${status})`;
        infoRoll.style.display = 'block';

        if (radioKeluar.checked) {
            const inputVal = parseFloat(inputPanjang.value) || 0;
            if (inputVal > sisa) {
                peringatanSisa.style.display = 'block';
                inputPanjang.style.borderColor = '#ef4444';
            } else {
                peringatanSisa.style.display = 'none';
                inputPanjang.style.borderColor = '';
            }
        } else {
            peringatanSisa.style.display = 'none';
            inputPanjang.style.borderColor = '';
        }
    }

    radioMasuk.addEventListener('change', updateFormVisibility);
    radioKeluar.addEventListener('change', updateFormVisibility);
    selectRoll.addEventListener('change', checkSisaValidasi);
    inputPanjang.addEventListener('input', checkSisaValidasi);

    // Initial trigger
    updateFormVisibility();
</script>
<?= $this->endSection() ?>

