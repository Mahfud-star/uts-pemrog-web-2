<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="page-header flex-between">
    <div>
        <h2 class="page-title"><?= esc($isEdit ? 'Edit Produk Kain' : 'Tambah Produk Baru') ?></h2>
        <p class="text-muted">Masukkan detail produk kain yang akan ditampilkan di E-Katalog & inventaris gudang.</p>
    </div>
    <a href="<?= base_url('produk') ?>" class="btn-secondary"><i class='bx bx-arrow-back'></i> Kembali</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger" style="margin-bottom: 20px;">
        <i class='bx bx-error-circle' style="font-size: 20px;"></i>
        <div>
            <strong>Terjadi kesalahan pengisian form:</strong>
            <ul style="margin-top: 6px; padding-left: 18px;">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<div class="card form-card">
    <form action="<?= $isEdit ? base_url('produk/' . $produk['id_produk'] . '/update') : base_url('produk/simpan') ?>"
          method="POST"
          enctype="multipart/form-data"
          id="formProduk">
        <?= csrf_field() ?>

        <h3 class="form-section-title">Informasi Dasar</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="kode_kain" class="form-label">Kode Kain <span class="text-danger">*</span></label>
                <input type="text" id="kode_kain" name="kode_kain" class="form-control"
                    placeholder="Contoh: KTN-TYB-02"
                    value="<?= esc(old('kode_kain', $produk['kode_kain'] ?? '')) ?>" required>
            </div>

            <div class="form-group">
                <label for="nama_kain" class="form-label">Nama Kain <span class="text-danger">*</span></label>
                <input type="text" id="nama_kain" name="nama_kain" class="form-control"
                    placeholder="Contoh: Katun Twill Stretch Premium"
                    value="<?= esc(old('nama_kain', $produk['nama_kain'] ?? '')) ?>" required>
            </div>

            <div class="form-group">
                <label for="id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                <select id="id_kategori" name="id_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= $k['id_kategori'] ?>" <?= (old('id_kategori', $produk['id_kategori'] ?? '') == $k['id_kategori']) ? 'selected' : '' ?>>
                            <?= esc($k['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="warna" class="form-label">Warna / Motif</label>
                <input type="text" id="warna" name="warna" class="form-control"
                    placeholder="Contoh: Navy Blue / Floral"
                    value="<?= esc(old('warna', $produk['warna'] ?? '')) ?>">
            </div>
        </div>

        <h3 class="form-section-title">Spesifikasi & Harga</h3>
        <div class="form-grid">
            <div class="form-group">
                <label for="lebar_cm" class="form-label">Lebar Kain</label>
                <div class="input-group">
                    <input type="number" id="lebar_cm" name="lebar_cm" class="form-control" placeholder="150"
                        value="<?= esc(old('lebar_cm', $produk['lebar_cm'] ?? '')) ?>">
                    <span class="input-group-text">cm</span>
                </div>
            </div>

            <div class="form-group">
                <label for="gramasi" class="form-label">Gramasi</label>
                <div class="input-group">
                    <input type="number" id="gramasi" name="gramasi" class="form-control" placeholder="180"
                        value="<?= esc(old('gramasi', $produk['gramasi'] ?? '')) ?>">
                    <span class="input-group-text">gsm</span>
                </div>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="harga_per_meter" class="form-label">Harga per Meter <span class="text-danger">*</span></label>
                <div class="input-group input-group-prepend">
                    <span class="input-group-text">Rp</span>
                    <input type="number" id="harga_per_meter" name="harga_per_meter" class="form-control"
                        placeholder="35000"
                        value="<?= esc(old('harga_per_meter', isset($produk['harga_per_meter']) ? (int)$produk['harga_per_meter'] : '')) ?>" required>
                </div>
            </div>
        </div>

        <h3 class="form-section-title">Media & Visibilitas</h3>
        <div class="form-grid">
            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="deskripsi" class="form-label">Deskripsi Lengkap</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"
                    placeholder="Jelaskan karakteristik, tekstur, dan rekomendasi penggunaan kain ini..."><?= esc(old('deskripsi', $produk['deskripsi'] ?? '')) ?></textarea>
            </div>

            <!-- Upload Foto -->
            <div class="form-group">
                <label class="form-label">Foto Produk (Maks 2MB, JPG/PNG)</label>
                <div class="file-upload-wrapper" id="upload-wrapper" style="<?= (!empty($produk['foto'])) ? 'border-style: solid;' : '' ?>">
                    <input type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/jpg" class="file-input">
                    <div class="upload-content <?= (!empty($produk['foto'])) ? 'hidden' : '' ?>" id="upload-content">
                        <i class='bx bx-cloud-upload'></i>
                        <p>Klik atau Seret foto ke sini</p>
                        <small class="text-muted">JPG, PNG (Rekomendasi 800x600px)</small>
                    </div>
                    <?php
                    $previewSrc = (!empty($produk['foto']) && file_exists(FCPATH . 'uploads/produk/' . $produk['foto']))
                        ? base_url('uploads/produk/' . $produk['foto'])
                        : '';
                    ?>
                    <img src="<?= $previewSrc ?>" id="image-preview" class="image-preview <?= empty($previewSrc) ? 'hidden' : '' ?>" alt="Preview Foto">
                    <button type="button" class="btn-remove-photo <?= empty($previewSrc) ? 'hidden' : '' ?>" id="remove-photo">
                        <i class='bx bx-x'></i> Hapus
                    </button>
                </div>
            </div>

            <!-- Toggle Tampil Katalog -->
            <div class="form-group">
                <label class="form-label">Tampilkan di E-Katalog Publik?</label>
                <p class="text-muted" style="margin-bottom: 12px; font-size: 13px;">Jika dinonaktifkan, kain ini hanya terlihat di operasional internal gudang.</p>

                <label class="toggle-switch">
                    <?php
                    $isTampil = old('tampil_katalog', $produk['tampil_katalog'] ?? 1);
                    ?>
                    <input type="checkbox" name="tampil_katalog" value="1" <?= (int)$isTampil === 1 ? 'checked' : '' ?>>
                    <span class="slider round"></span>
                    <span class="toggle-label">Aktifkan di Katalog</span>
                </label>
            </div>
        </div>

        <hr class="form-divider">

        <div class="form-actions">
            <a href="<?= base_url('produk') ?>" class="btn-secondary" style="display:inline-flex; align-items:center; gap:6px;">
                Batal
            </a>
            <button type="submit" class="btn-primary" id="btnSimpanProduk">
                <i class='bx bx-save'></i> <?= $isEdit ? 'Perbarui Produk' : 'Simpan Produk' ?>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Preview Upload Foto
    const fotoInput = document.getElementById('foto');
    const imagePreview = document.getElementById('image-preview');
    const uploadContent = document.getElementById('upload-content');
    const removePhotoBtn = document.getElementById('remove-photo');
    const uploadWrapper = document.getElementById('upload-wrapper');

    fotoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
                removePhotoBtn.classList.remove('hidden');
                uploadContent.classList.add('hidden');
                uploadWrapper.style.borderStyle = 'solid';
            };
            reader.readAsDataURL(file);
        }
    });

    removePhotoBtn.addEventListener('click', function () {
        fotoInput.value = '';
        imagePreview.src = '';
        imagePreview.classList.add('hidden');
        removePhotoBtn.classList.add('hidden');
        uploadContent.classList.remove('hidden');
        uploadWrapper.style.borderStyle = 'dashed';
    });
</script>
<?= $this->endSection() ?>

