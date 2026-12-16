<?= $this->extend('layouts/admin') ?>

<?= $this->section('styles') ?>
<style>
    .table-thumb {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid var(--border-color, #e2e8f0);
        vertical-align: middle;
    }
    .product-meta-sub {
        font-size: 12px;
        color: var(--text-muted, #64748b);
        margin-top: 2px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header Halaman dengan Tombol Tambah -->
<div class="page-header flex-between">
    <div>
        <h2 class="page-title">Master Data Produk</h2>
        <p class="text-muted">Kelola katalog kain, informasi spesifikasi, harga per meter, dan visibilitas publik.</p>
    </div>
    <a href="<?= base_url('produk/tambah') ?>" class="btn-primary">
        <i class='bx bx-plus'></i> Tambah Produk Baru
    </a>
</div>

<!-- Toolbar Tabel: Filter & Search Gabungan -->
<div class="katalog-toolbar">
    <div class="filter-group">
        <button type="button" class="filter-btn active" data-filter="all">Semua</button>
        <?php foreach ($kategoriList as $k): ?>
            <button type="button" class="filter-btn" data-filter="<?= esc(strtolower($k['nama_kategori'])) ?>">
                <?= esc($k['nama_kategori']) ?>
            </button>
        <?php endforeach; ?>
    </div>
    <div class="search-box">
        <i class='bx bx-search'></i>
        <input type="text" id="searchInput" placeholder="Cari kode, nama, atau warna kain...">
    </div>
</div>

<!-- TABEL DATA PRODUK -->
<div class="card">
    <div class="table-responsive">
        <table class="data-table" id="produkTable">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 60px;">Foto</th>
                    <th>Kode Kain</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Warna / Motif</th>
                    <th>Spesifikasi</th>
                    <th>Harga / Meter</th>
                    <th>Katalog</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produkList)): ?>
                    <tr>
                        <td colspan="10" class="text-center" style="padding: 30px; color: var(--text-muted);">
                            Belum ada master produk kain terdaftar.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($produkList as $p): ?>
                        <?php
                        $imgSrc = !empty($p['foto']) && file_exists(FCPATH . 'uploads/produk/' . $p['foto'])
                            ? base_url('uploads/produk/' . rawurlencode($p['foto']))
                            : 'https://placehold.co/100x100/e2e8f0/64748b?text=' . urlencode(substr($p['nama_kain'], 0, 8));
                        ?>
                        <tr data-kategori="<?= esc(strtolower($p['nama_kategori'])) ?>">
                            <td class="row-no"><?= $no++ ?></td>
                            <td>
                                <img src="<?= esc($imgSrc) ?>" alt="<?= esc($p['nama_kain']) ?>" class="table-thumb">
                            </td>
                            <td><span class="fw-600 col-kode"><?= esc($p['kode_kain']) ?></span></td>
                            <td>
                                <span class="fw-600 col-nama"><?= esc($p['nama_kain']) ?></span>
                                <?php if (!empty($p['deskripsi'])): ?>
                                    <div class="product-meta-sub"><?= esc(character_limiter($p['deskripsi'], 45)) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge" style="background:#e0f2fe; color:#0369a1;"><?= esc($p['nama_kategori']) ?></span>
                            </td>
                            <td><?= esc($p['warna'] ?? '-') ?></td>
                            <td><?= esc($p['lebar_cm'] ?? '-') ?> cm / <?= esc($p['gramasi'] ?? '-') ?> gsm</td>
                            <td><span class="fw-700">Rp <?= number_format((float)$p['harga_per_meter'], 0, ',', '.') ?></span></td>
                            <td>
                                <?php if ((int)$p['tampil_katalog'] === 1): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('produk/' . $p['id_produk'] . '/edit') ?>" class="btn-icon btn-edit" title="Edit Produk">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                <a href="<?= base_url('roll?q=' . urlencode($p['kode_kain'])) ?>" class="btn-icon" style="color:#0284c7;" title="Lihat Stok Roll (<?= (int)$p['total_roll'] ?> Roll)">
                                    <i class='bx bx-cylinder'></i>
                                </a>

                                <?php if ($isAdmin): ?>
                                    <form action="<?= base_url('produk/' . $p['id_produk'] . '/delete') ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk <?= esc($p['nama_kain']) ?>?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-icon btn-delete" title="Hapus Produk">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </form>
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

<?= $this->section('scripts') ?>
<script>
    // Logika Gabungan: Pencarian Realtime & Filter Kategori Tanpa Menimpa
    const searchInput = document.getElementById('searchInput');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const tableRows = document.querySelectorAll('#produkTable tbody tr');
    let currentKategori = 'all';

    function filterProduk() {
        const query = searchInput.value.toLowerCase().trim();

        let visibleIndex = 1;
        tableRows.forEach(row => {
            const rowKategori = row.getAttribute('data-kategori');
            const rowText = row.innerText.toLowerCase();

            const matchKategori = (currentKategori === 'all' || rowKategori === currentKategori);
            const matchSearch = (query === '' || rowText.includes(query));

            if (matchKategori && matchSearch) {
                row.style.display = '';
                const noCell = row.querySelector('.row-no');
                if (noCell) noCell.textContent = visibleIndex++;
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterProduk);

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentKategori = this.getAttribute('data-filter');
            filterProduk();
        });
    });
</script>
<?= $this->endSection() ?>

