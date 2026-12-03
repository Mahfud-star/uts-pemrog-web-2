<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<!-- Banner Sambutan & Aksi Cepat -->
<div class="card" style="margin-bottom: 24px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #ffffff;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h2 style="font-size: 22px; font-weight: 700; margin-bottom: 6px;">Selamat Datang di KatalogKu</h2>
            <p style="color: #94a3b8; font-size: 14px;">Sistem terintegrasi inventaris gudang tekstil, pemotongan roll, dan katalog publik.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="<?= base_url('produk/tambah') ?>" class="btn-primary" style="background:#2563eb; border:none; display:inline-flex; align-items:center; gap:6px;">
                <i class='bx bx-plus-circle'></i> Tambah Produk
            </a>
            <a href="<?= base_url('transaksi') ?>" class="btn-primary" style="background:#059669; border:none; display:inline-flex; align-items:center; gap:6px;">
                <i class='bx bx-transfer'></i> Catat Transaksi
            </a>
            <a href="<?= base_url('katalog') ?>" target="_blank" class="btn-secondary" style="background:rgba(255,255,255,0.1); color:#fff; border:1px solid rgba(255,255,255,0.2); display:inline-flex; align-items:center; gap:6px;">
                <i class='bx bx-store'></i> Buka E-Katalog
            </a>
        </div>
    </div>
</div>

<!-- Ringkasan Statistik Interaktif (Live Data dari v_dashboard_stat) -->
<div class="stat-grid">
    <a href="<?= base_url('produk') ?>" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">
            <i class='bx bx-box'></i>
        </div>
        <div>
            <div class="stat-val"><?= esc($stat['total_produk'] ?? 0) ?></div>
            <div class="stat-label">Total Master Produk</div>
        </div>
    </a>

    <a href="<?= base_url('roll') ?>" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon" style="background: #dcfce7; color: #16a34a;">
            <i class='bx bx-cylinder'></i>
        </div>
        <div>
            <div class="stat-val"><?= esc($stat['total_roll_aktif'] ?? 0) ?></div>
            <div class="stat-label">Total Roll Kain Tersedia</div>
        </div>
    </a>

    <a href="<?= base_url('roll?status=habis') ?>" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon" style="background: #fee2e2; color: #dc2626;">
            <i class='bx bx-error-circle'></i>
        </div>
        <div>
            <div class="stat-val"><?= esc($stat['roll_kritis'] ?? 0) ?></div>
            <div class="stat-label">Stok Roll Habis / Kritis</div>
        </div>
    </a>

    <a href="<?= base_url('transaksi') ?>" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
            <i class='bx bx-transfer-alt'></i>
        </div>
        <div>
            <div class="stat-val"><?= esc($stat['transaksi_bulan_ini'] ?? 0) ?></div>
            <div class="stat-label">Transaksi Bulan Ini</div>
        </div>
    </a>
</div>

<!-- TABEL STATUS STOK KRITIS & PERLU TINDAKAN (Live Data dari v_roll_perhatian) -->
<div class="card">
    <div class="page-header flex-between" style="margin-bottom: 16px;">
        <div>
            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main);">
                <i class='bx bx-bell text-warning'></i> Gulungan Kain Butuh Perhatian
            </h3>
            <p class="text-muted" style="font-size: 13px;">Daftar gulungan dengan status habis, rusak, atau sisa meter &le; 10 meter.</p>
        </div>
        <a href="<?= base_url('roll') ?>" class="btn-secondary" style="font-size: 13px;">
            Lihat Semua Roll <i class='bx bx-right-arrow-alt'></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode Roll</th>
                    <th>Nama Kain</th>
                    <th>Lokasi Rak</th>
                    <th>Sisa Meter</th>
                    <th>Status</th>
                    <th class="text-center">Aksi Cepat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rollPerhatian)): ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 24px; color: var(--text-muted);">
                            <i class='bx bx-check-circle' style="font-size: 32px; color: #10b981; display:block; margin-bottom: 6px;"></i>
                            Semua stok gulungan dalam kondisi aman dan mencukupi.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rollPerhatian as $r): ?>
                        <tr>
                            <td><span class="fw-600"><?= esc($r['kode_roll']) ?></span></td>
                            <td><?= esc($r['nama_kain']) ?> <?= !empty($r['warna']) ? '(' . esc($r['warna']) . ')' : '' ?></td>
                            <td><?= esc($r['lokasi_rak']) ?></td>
                            <td>
                                <?php
                                $sisaClass = 'text-success';
                                if ($r['status'] === 'habis' || (float)$r['sisa_m'] <= 0) {
                                    $sisaClass = 'text-danger';
                                } elseif ($r['status'] === 'rusak' || (float)$r['sisa_m'] <= 10) {
                                    $sisaClass = 'text-warning';
                                }
                                ?>
                                <span class="fw-700 <?= $sisaClass ?>"><?= number_format((float)$r['sisa_m'], 2) ?> m</span>
                            </td>
                            <td>
                                <?php
                                $badgeClass = 'badge-success';
                                if ($r['status'] === 'habis') $badgeClass = 'badge-danger';
                                elseif ($r['status'] === 'rusak') $badgeClass = 'badge-warning';
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= esc(ucfirst($r['status'])) ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($r['status'] === 'habis'): ?>
                                    <a href="<?= base_url('transaksi?tipe=masuk&roll=' . $r['id_roll']) ?>" class="btn-primary" style="padding: 4px 10px; font-size: 12px; display:inline-flex; align-items:center; gap:4px;">
                                        <i class='bx bx-plus'></i> Restok
                                    </a>
                                <?php elseif ($r['status'] === 'rusak'): ?>
                                    <a href="<?= base_url('roll') ?>" class="btn-secondary" style="padding: 4px 10px; font-size: 12px; display:inline-flex; align-items:center; gap:4px;">
                                        <i class='bx bx-show'></i> Cek Fisik
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url('transaksi?tipe=keluar&roll=' . $r['id_roll']) ?>" class="btn-secondary" style="padding: 4px 10px; font-size: 12px; display:inline-flex; align-items:center; gap:4px;">
                                        <i class='bx bx-cut'></i> Potong Kain
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

