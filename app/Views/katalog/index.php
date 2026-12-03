<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="page-header" style="text-align: center; margin-bottom: 30px;">
    <h2 class="page-title" style="font-size: 28px; font-weight: 700; color: var(--text-main);">E-Katalog Kain Tekstil</h2>
    <p class="text-muted" style="font-size: 15px;">Telusuri koleksi kain berkualitas tinggi dan periksa ketersediaan total stok meter secara transparan.</p>
</div>

<!-- Toolbar: Filter Kategori & Pencarian -->
<div class="katalog-toolbar">
    <div class="filter-group">
        <a href="<?= base_url('katalog') ?>" class="filter-btn <?= empty($activeKategori) || $activeKategori === 'all' ? 'active' : '' ?>">Semua</a>
        <?php foreach ($kategoriList as $k): ?>
            <a href="<?= base_url('katalog?kategori=' . urlencode(strtolower($k['nama_kategori'])) . (!empty($searchQuery) ? '&q=' . urlencode($searchQuery) : '')) ?>"
               class="filter-btn <?= strtolower($activeKategori) === strtolower($k['nama_kategori']) ? 'active' : '' ?>">
                <?= esc($k['nama_kategori']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form action="<?= base_url('katalog') ?>" method="GET" class="search-box" style="margin: 0;">
        <?php if (!empty($activeKategori) && $activeKategori !== 'all'): ?>
            <input type="hidden" name="kategori" value="<?= esc($activeKategori) ?>">
        <?php endif; ?>
        <i class='bx bx-search'></i>
        <input type="text" name="q" id="katalogSearch" placeholder="Cari kode atau nama kain..." value="<?= esc($searchQuery) ?>">
    </form>
</div>

<!-- Grid Katalog Produk -->
<div class="katalog-grid" id="katalogGrid">
    <?php if (empty($katalogList)): ?>
        <div class="card text-center" style="grid-column: 1 / -1; padding: 48px; width: 100%;">
            <i class='bx bx-search-alt' style="font-size: 48px; color: var(--text-muted);"></i>
            <h3 style="margin-top: 14px; color: var(--text-main);">Tidak Ada Produk Ditemukan</h3>
            <p class="text-muted">Coba ubah kata kunci pencarian atau pilih kategori kain lainnya.</p>
            <div style="margin-top: 16px;">
                <a href="<?= base_url('katalog') ?>" class="btn-secondary">Reset Pencarian</a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($katalogList as $p): ?>
            <?php
            $isTersedia = $p['status_stok'] === 'Tersedia';
            $imgSrc = !empty($p['foto']) && file_exists(FCPATH . 'uploads/produk/' . $p['foto'])
                ? base_url('uploads/produk/' . $p['foto'])
                : 'https://placehold.co/400x300/e2e8f0/64748b?text=' . urlencode($p['nama_kain']);
            ?>
            <div class="katalog-card"
                data-kode="<?= esc($p['kode_kain']) ?>"
                data-nama="<?= esc($p['nama_kain']) ?>"
                data-kategori="<?= esc($p['nama_kategori']) ?>"
                data-warna="<?= esc($p['warna'] ?? '-') ?>"
                data-spek="<?= esc($p['lebar_cm'] ?? '-') ?> cm / <?= esc($p['gramasi'] ?? '-') ?> gsm"
                data-harga="Rp <?= number_format((float)$p['harga_per_meter'], 0, ',', '.') ?>"
                data-stok="<?= number_format((float)$p['total_stok_m'], 2) ?> meter"
                data-status="<?= esc($p['status_stok']) ?>"
                data-deskripsi="<?= esc($p['deskripsi'] ?? 'Kain berkualitas tinggi dengan serat premium, cocok untuk berbagai kebutuhan konveksi dan busana.') ?>"
                data-img="<?= esc($imgSrc) ?>">

                <div class="card-img-wrapper">
                    <span class="badge-kategori"><?= esc($p['nama_kategori']) ?></span>
                    <img src="<?= esc($imgSrc) ?>" alt="<?= esc($p['nama_kain']) ?>" class="card-img" loading="lazy">
                </div>

                <div class="card-body">
                    <div class="card-meta">
                        <span class="kode-kain"><?= esc($p['kode_kain']) ?></span>
                        <span class="status-stok <?= $isTersedia ? 'text-success' : 'text-danger' ?>">
                            <i class='bx bxs-circle'></i> <?= esc($p['status_stok']) ?>
                        </span>
                    </div>

                    <h3 class="nama-kain"><?= esc($p['nama_kain']) ?></h3>
                    <p class="warna-kain">Warna: <?= esc($p['warna'] ?? '-') ?></p>

                    <div class="spek-kain">
                        <span title="Lebar Kain"><i class='bx bx-ruler'></i> <?= esc($p['lebar_cm'] ?? '-') ?> cm</span>
                        <span title="Gramasi"><i class='bx bx-layer'></i> <?= esc($p['gramasi'] ?? '-') ?> gsm</span>
                    </div>

                    <div class="harga-wrapper">
                        <span class="harga">Rp <?= number_format((float)$p['harga_per_meter'], 0, ',', '.') ?></span>
                        <span class="satuan">/ meter</span>
                    </div>

                    <?php if ($isTersedia): ?>
                        <button type="button" class="btn-primary w-100 btn-detail">
                            <i class='bx bx-info-circle'></i> Detail & Cek Stok
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn-secondary w-100 btn-detail" style="opacity: 0.85;">
                            <i class='bx bx-info-circle'></i> Stok Habis (Detail)
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- MODAL DETAIL PRODUK PUBLIK (Tanpa Data Gudang Internal) -->
<div class="modal-overlay" id="detailModal">
    <div class="modal-box" style="max-width: 620px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class='bx bx-package'></i> Informasi Detail Kain</h3>
            <button class="modal-close" onclick="closeDetailModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 16px;">
                <img id="modalImg" src="" alt="Foto Kain" style="width: 160px; height: 160px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                <div style="flex: 1; min-width: 220px;">
                    <span class="badge" id="modalBadgeKategori" style="margin-bottom: 6px; background:#e0f2fe; color:#0369a1;">-</span>
                    <h3 id="modalNama" style="font-size: 18px; margin-bottom: 6px; color: var(--text-main);">-</h3>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 10px;">Kode Produk: <strong id="modalKode" style="color:var(--text-main);">-</strong></p>
                    <div style="font-size: 20px; font-weight: 700; color: var(--primary-color);" id="modalHarga">Rp 0</div>
                    <div style="margin-top: 8px; font-size: 13px;">
                        Status Ketersediaan: <span id="modalStatusBadge" class="badge badge-success">Tersedia</span>
                    </div>
                </div>
            </div>

            <div style="background: #f8fafc; border-radius: 8px; padding: 14px; margin-bottom: 16px; border: 1px solid var(--border-color);">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; font-size: 13px;">
                    <div><strong>Warna / Motif:</strong> <span id="modalWarna">-</span></div>
                    <div><strong>Spesifikasi:</strong> <span id="modalSpek">-</span></div>
                    <div><strong>Total Stok Tersedia:</strong> <span id="modalStok" style="font-weight: 700; color: #0284c7;">-</span></div>
                    <div><strong>Satuan:</strong> Meter</div>
                </div>
            </div>

            <div>
                <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--text-main);">Deskripsi Kain:</h4>
                <p id="modalDeskripsi" style="font-size: 13px; color: var(--text-muted); line-height: 1.6;">-</p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-primary" onclick="closeDetailModal()">Tutup</button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Modal Detail Handler
    const detailModal = document.getElementById('detailModal');
    const modalImg = document.getElementById('modalImg');
    const modalNama = document.getElementById('modalNama');
    const modalKode = document.getElementById('modalKode');
    const modalHarga = document.getElementById('modalHarga');
    const modalWarna = document.getElementById('modalWarna');
    const modalSpek = document.getElementById('modalSpek');
    const modalStok = document.getElementById('modalStok');
    const modalDeskripsi = document.getElementById('modalDeskripsi');
    const modalBadgeKategori = document.getElementById('modalBadgeKategori');
    const modalStatusBadge = document.getElementById('modalStatusBadge');

    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function () {
            const card = this.closest('.katalog-card');
            modalImg.src = card.getAttribute('data-img');
            modalNama.textContent = card.getAttribute('data-nama');
            modalKode.textContent = card.getAttribute('data-kode');
            modalHarga.textContent = card.getAttribute('data-harga') + ' / meter';
            modalWarna.textContent = card.getAttribute('data-warna');
            modalSpek.textContent = card.getAttribute('data-spek');
            modalStok.textContent = card.getAttribute('data-stok');
            modalDeskripsi.textContent = card.getAttribute('data-deskripsi');
            modalBadgeKategori.textContent = card.getAttribute('data-kategori');

            const status = card.getAttribute('data-status');
            modalStatusBadge.textContent = status;
            modalStatusBadge.className = 'badge ' + (status === 'Tersedia' ? 'badge-success' : 'badge-danger');

            detailModal.classList.add('active');
        });
    });

    function closeDetailModal() {
        detailModal.classList.remove('active');
    }

    detailModal.addEventListener('click', function (e) {
        if (e.target === detailModal) closeDetailModal();
    });
</script>
<?= $this->endSection() ?>

