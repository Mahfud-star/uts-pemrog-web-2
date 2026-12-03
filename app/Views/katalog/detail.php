<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="page-header flex-between" style="margin-bottom: 24px;">
    <div>
        <h2 class="page-title"><?= esc($produk['nama_kain']) ?></h2>
        <p class="text-muted">Kode Produk: <strong><?= esc($produk['kode_kain']) ?></strong> | Kategori: <?= esc($produk['nama_kategori']) ?></p>
    </div>
    <a href="<?= base_url('katalog') ?>" class="btn-secondary"><i class='bx bx-arrow-back'></i> Kembali ke Katalog</a>
</div>

<div class="card" style="padding: 30px;">
    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        <?php
        $imgSrc = !empty($produk['foto']) && file_exists(FCPATH . 'uploads/produk/' . $produk['foto'])
            ? base_url('uploads/produk/' . $produk['foto'])
            : 'https://placehold.co/400x300/e2e8f0/64748b?text=' . urlencode($produk['nama_kain']);
        ?>
        <img src="<?= esc($imgSrc) ?>" alt="<?= esc($produk['nama_kain']) ?>" style="width: 320px; max-width: 100%; border-radius: 8px; object-fit: cover; border: 1px solid var(--border-color);">

        <div style="flex: 1; min-width: 280px;">
            <div style="display: flex; gap: 8px; margin-bottom: 12px;">
                <span class="badge" style="background:#e0f2fe; color:#0369a1;"><?= esc($produk['nama_kategori']) ?></span>
                <span class="badge <?= $produk['status_stok'] === 'Tersedia' ? 'badge-success' : 'badge-danger' ?>">
                    <?= esc($produk['status_stok']) ?>
                </span>
            </div>

            <div style="font-size: 26px; font-weight: 700; color: var(--primary-color); margin-bottom: 20px;">
                Rp <?= number_format((float)$produk['harga_per_meter'], 0, ',', '.') ?> <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">/ meter</span>
            </div>

            <div style="background: #f8fafc; border-radius: 8px; padding: 16px; margin-bottom: 20px; border: 1px solid var(--border-color);">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; font-size: 14px;">
                    <div><strong>Warna / Motif:</strong> <?= esc($produk['warna'] ?? '-') ?></div>
                    <div><strong>Lebar Kain:</strong> <?= esc($produk['lebar_cm'] ?? '-') ?> cm</div>
                    <div><strong>Gramasi:</strong> <?= esc($produk['gramasi'] ?? '-') ?> gsm</div>
                    <div><strong>Total Stok Tersedia:</strong> <span style="font-weight: 700; color: #0284c7;"><?= number_format((float)$produk['total_stok_m'], 2) ?> meter</span></div>
                </div>
            </div>

            <div>
                <h4 style="font-size: 15px; font-weight: 600; margin-bottom: 8px;">Deskripsi Kain:</h4>
                <p style="font-size: 14px; color: var(--text-muted); line-height: 1.7;">
                    <?= esc($produk['deskripsi'] ?? 'Kain berkualitas prima, sangat cocok untuk kebutuhan produksi pakaian dan konveksi busana.') ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

