<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sistem Inventaris') ?> - KatalogKu</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <?= $this->renderSection('styles') ?? '' ?>
</head>

<body>

    <!-- SIDEBAR KIRI -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class='bx bx-layer icon-logo'></i>
            <span class="logo-name">KatalogKu</span>
            <i class='bx bx-x close-btn' id="close-sidebar"></i>
        </div>

        <ul class="nav-links">
            <li>
                <a href="<?= base_url('dashboard') ?>" class="<?= uri_string() === 'dashboard' ? 'active' : '' ?>">
                    <i class='bx bx-grid-alt'></i>
                    <span class="link-name">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('katalog') ?>" target="_blank">
                    <i class='bx bx-store-alt'></i>
                    <span class="link-name">Lihat E-Katalog <i class='bx bx-link-external' style="font-size:12px; margin-left:4px;"></i></span>
                </a>
            </li>
            <li class="nav-section">MANAJEMEN GUDANG</li>
            <li>
                <a href="<?= base_url('produk') ?>" class="<?= strpos(uri_string(), 'produk') === 0 ? 'active' : '' ?>">
                    <i class='bx bx-box'></i>
                    <span class="link-name">Data Produk</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('roll') ?>" class="<?= strpos(uri_string(), 'roll') === 0 ? 'active' : '' ?>">
                    <i class='bx bx-cylinder'></i>
                    <span class="link-name">Stok Gulungan</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('transaksi') ?>" class="<?= strpos(uri_string(), 'transaksi') === 0 ? 'active' : '' ?>">
                    <i class='bx bx-transfer'></i>
                    <span class="link-name">Transaksi</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- WRAPPER KONTEN KANAN -->
    <div class="main-wrapper">

        <!-- NAVBAR -->
        <header class="navbar">
            <div class="nav-left">
                <i class='bx bx-menu' id="toggle-sidebar"></i>
                <h2 class="page-title"><?= esc($title ?? 'Dashboard') ?></h2>
            </div>

            <div class="nav-right">
                <div class="user-profile">
                    <span class="user-name"><?= esc(session()->get('nama') ?? 'Staf Gudang') ?> <small style="color:var(--text-muted); font-size:11px;">(<?= esc(strtoupper(session()->get('role') ?? 'STAFF')) ?>)</small></span>
                    <i class='bx bx-user-circle avatar'></i>
                    <a href="<?= base_url('logout') ?>" class="user-logout-btn" title="Keluar dari akun">
                        <i class='bx bx-log-out'></i> Keluar
                    </a>
                </div>
            </div>
        </header>

        <!-- KONTEN UTAMA -->
        <main class="content-area">

            <!-- Flash Message Sukses -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success" style="margin-bottom: 20px;">
                    <i class='bx bx-check-circle' style="font-size: 20px;"></i>
                    <span><?= esc(session()->getFlashdata('success')) ?></span>
                </div>
            <?php endif; ?>

            <!-- Flash Message Error -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    <i class='bx bx-error-circle' style="font-size: 20px;"></i>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?? '' ?>

        </main>
    </div>

    <!-- Global App JS -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <?= $this->renderSection('scripts') ?? '' ?>
</body>

</html>

