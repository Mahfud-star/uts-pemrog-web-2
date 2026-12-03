<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<!-- Header dengan Tombol Tambah -->
<div class="page-header flex-between">
    <div>
        <h2 class="page-title">Data Stok Gulungan (Roll)</h2>
        <p class="text-muted">Kelola inventaris gulungan, pantau sisa meter per roll, dan lokasi rak gudang.</p>
    </div>
    <button class="btn-primary" id="btnOpenTambahRoll">
        <i class='bx bx-plus'></i> Tambah Roll Baru
    </button>
</div>

<!-- Toolbar Tabel -->
<div class="katalog-toolbar">
    <div class="filter-group">
        <button type="button" class="filter-btn active" data-status="all">Semua</button>
        <button type="button" class="filter-btn" data-status="tersedia">Tersedia</button>
        <button type="button" class="filter-btn" data-status="habis">Habis</button>
        <button type="button" class="filter-btn" data-status="rusak">Rusak</button>
    </div>
    <div class="search-box">
        <i class='bx bx-search'></i>
        <input type="text" id="rollSearch" placeholder="Cari kode roll, nama kain, atau rak..." value="<?= esc($searchQuery) ?>">
    </div>
</div>

<!-- TABEL DATA ROLL -->
<div class="card">
    <div class="table-responsive">
        <table class="data-table" id="rollTable">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kode Roll</th>
                    <th>Nama Kain</th>
                    <th>Lokasi Rak</th>
                    <th>P. Awal</th>
                    <th>Sisa (m)</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rollList)): ?>
                    <tr>
                        <td colspan="8" class="text-center" style="padding: 30px; color: var(--text-muted);">
                            Belum ada data gulungan roll kain.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($rollList as $r): ?>
                        <?php
                        $status = strtolower($r['status']);
                        $badgeClass = 'badge-success';
                        $sisaColor = 'text-success';

                        if ($status === 'habis' || (float)$r['sisa_m'] <= 0) {
                            $badgeClass = 'badge-danger';
                            $sisaColor = 'text-danger';
                        } elseif ($status === 'rusak') {
                            $badgeClass = 'badge-warning';
                            $sisaColor = 'text-warning';
                        }
                        ?>
                        <tr data-status="<?= esc($status) ?>"
                            data-id="<?= esc($r['id_roll']) ?>"
                            data-kode="<?= esc($r['kode_roll']) ?>"
                            data-nama="<?= esc($r['nama_kain']) ?> <?= !empty($r['warna']) ? '(' . esc($r['warna']) . ')' : '' ?>"
                            data-rak="<?= esc($r['lokasi_rak']) ?>"
                            data-awal="<?= number_format((float)$r['panjang_awal_m'], 2, '.', '') ?>"
                            data-sisa="<?= number_format((float)$r['sisa_m'], 2, '.', '') ?>"
                            data-statusval="<?= esc($status) ?>">

                            <td class="row-no"><?= $no++ ?></td>
                            <td><span class="fw-600 col-kode"><?= esc($r['kode_roll']) ?></span></td>
                            <td class="col-nama"><?= esc($r['nama_kain']) ?> <?= !empty($r['warna']) ? '(' . esc($r['warna']) . ')' : '' ?></td>
                            <td class="col-rak"><?= esc($r['lokasi_rak']) ?></td>
                            <td class="col-awal"><?= number_format((float)$r['panjang_awal_m'], 2) ?></td>
                            <td><span class="fw-700 <?= $sisaColor ?> col-sisa"><?= number_format((float)$r['sisa_m'], 2) ?></span></td>
                            <td><span class="badge <?= $badgeClass ?> col-badge"><?= esc(ucfirst($r['status'])) ?></span></td>
                            <td class="text-center">
                                <button type="button" class="btn-icon btn-edit" title="Edit Data Roll" onclick="openEditRoll(this)">
                                    <i class='bx bx-edit-alt'></i>
                                </button>
                                <?php if ($status === 'habis'): ?>
                                    <a href="<?= base_url('transaksi?tipe=masuk&roll=' . $r['id_roll']) ?>" class="btn-icon" style="color:#10b981;" title="Restok Roll">
                                        <i class='bx bx-plus-circle'></i>
                                    </a>
                                <?php elseif ($status === 'rusak'): ?>
                                    <a href="<?= base_url('transaksi?roll=' . $r['id_roll']) ?>" class="btn-icon" style="color:#f59e0b;" title="Catat Mutasi / Koreksi via Transaksi">
                                        <i class='bx bx-transfer'></i>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url('transaksi?tipe=keluar&roll=' . $r['id_roll']) ?>" class="btn-icon" style="color:#0284c7;" title="Potong Kain / Barang Keluar">
                                        <i class='bx bx-cut'></i>
                                    </a>
                                <?php endif; ?>

                                <form action="<?= base_url('roll/' . $r['id_roll'] . '/delete') ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus roll <?= esc($r['kode_roll']) ?>?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-icon btn-delete" title="Hapus Roll">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH ROLL BARU -->
<div class="modal-overlay" id="modalTambahRoll">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title"><i class='bx bx-cylinder'></i> Tambah Roll Kain Baru</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalTambahRoll')">&times;</button>
        </div>
        <form action="<?= base_url('roll/simpan') ?>" method="POST" id="formTambahRoll">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Kode Roll <span class="text-danger">*</span></label>
                    <input type="text" name="kode_roll" id="tambahKode" class="form-control" required placeholder="Contoh: RLL-KTN-002">
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Pilih Produk Kain <span class="text-danger">*</span></label>
                    <select name="id_produk" id="tambahIdProduk" class="form-control" required>
                        <option value="">-- Pilih Master Kain --</option>
                        <?php foreach ($produkList as $pr): ?>
                            <option value="<?= $pr['id_produk'] ?>">
                                <?= esc($pr['nama_kain']) ?> (<?= esc($pr['kode_kain']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Lokasi Rak <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi_rak" id="tambahRak" class="form-control" required placeholder="Contoh: A-01 (Rak Atas)">
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Panjang Awal (m) <span class="text-danger">*</span></label>
                    <input type="number" step="0.1" name="panjang_awal_m" id="tambahAwal" class="form-control" required placeholder="100.00">
                    <small class="text-muted">Sisa meter awal akan otomatis disamakan dengan panjang awal.</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Status Gulungan <span class="text-danger">*</span></label>
                    <select name="status" id="tambahStatus" class="form-control" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="habis">Habis</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalTambahRoll')">Batal</button>
                <button type="submit" class="btn-primary"><i class='bx bx-save'></i> Simpan Roll</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT ROLL (Sisa Meter Read-Only sesuai Keputusan Bisnis 2) -->
<div class="modal-overlay" id="modalEditRoll">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title"><i class='bx bx-edit-alt'></i> Edit Data Roll Kain</h3>
            <button type="button" class="modal-close" onclick="closeModal('modalEditRoll')">&times;</button>
        </div>
        <form action="" method="POST" id="formEditRoll">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Kode Roll</label>
                    <input type="text" id="editKode" class="form-control" readonly style="background:#f1f5f9;">
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Nama Kain</label>
                    <input type="text" id="editNama" class="form-control" readonly style="background:#f1f5f9;">
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Lokasi Rak <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi_rak" id="editRak" class="form-control" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                    <div class="form-group">
                        <label class="form-label">Panjang Awal (m) <span class="text-danger">*</span></label>
                        <input type="number" step="0.1" name="panjang_awal_m" id="editAwal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sisa Meter <small style="color:var(--text-muted);">(Read-Only)</small></label>
                        <input type="text" id="editSisa" class="form-control" readonly style="background:#f1f5f9; font-weight:700;">
                    </div>
                </div>
                <div style="font-size: 12px; color: var(--text-muted); margin-top: -6px; margin-bottom: 14px;">
                    <i class='bx bx-info-circle'></i> Sisa meter dikunci dan hanya dapat berubah melalui riwayat transaksi masuk / pemotongan keluar.
                </div>

                <div class="form-group">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" id="editStatus" class="form-control" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="habis">Habis</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEditRoll')">Batal</button>
                <button type="submit" class="btn-primary"><i class='bx bx-check'></i> Perbarui Data</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function openModal(id) {
        document.getElementById(id).classList.add('active');
    }
    function closeModal(id) {
        document.getElementById(id).classList.remove('active');
    }

    document.getElementById('btnOpenTambahRoll').addEventListener('click', () => {
        openModal('modalTambahRoll');
    });

    function openEditRoll(btn) {
        const row = btn.closest('tr');
        const id = row.getAttribute('data-id');
        const kode = row.getAttribute('data-kode');
        const nama = row.getAttribute('data-nama');
        const rak = row.getAttribute('data-rak');
        const awal = row.getAttribute('data-awal');
        const sisa = row.getAttribute('data-sisa');
        const status = row.getAttribute('data-statusval');

        document.getElementById('editKode').value = kode;
        document.getElementById('editNama').value = nama;
        document.getElementById('editRak').value = rak;
        document.getElementById('editAwal').value = awal;
        document.getElementById('editSisa').value = sisa + ' m';
        document.getElementById('editStatus').value = status;

        document.getElementById('formEditRoll').action = '<?= base_url('roll') ?>/' + id + '/update';
        openModal('modalEditRoll');
    }

    // Filter & Search Real-time Roll
    const rollSearch = document.getElementById('rollSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const rows = document.querySelectorAll('#rollTable tbody tr');
    let currentStatus = 'all';

    function filterRolls() {
        const query = rollSearch.value.toLowerCase().trim();
        let visibleIndex = 1;

        rows.forEach(row => {
            const status = row.getAttribute('data-status');
            const text = row.innerText.toLowerCase();

            const matchStatus = (currentStatus === 'all' || status === currentStatus);
            const matchSearch = (query === '' || text.includes(query));

            if (matchStatus && matchSearch) {
                row.style.display = '';
                const noCell = row.querySelector('.row-no');
                if (noCell) noCell.textContent = visibleIndex++;
            } else {
                row.style.display = 'none';
            }
        });
    }

    rollSearch.addEventListener('input', filterRolls);

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentStatus = this.getAttribute('data-status');
            filterRolls();
        });
    });

    // Close on overlay click
    ['modalTambahRoll', 'modalEditRoll'].forEach(id => {
        const modal = document.getElementById(id);
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal(id);
            });
        }
    });
</script>
<?= $this->endSection() ?>

