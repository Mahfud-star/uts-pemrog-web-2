<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'E-Katalog') ?> - KatalogKu Tekstil</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <style>
        .public-wrapper {
            margin-left: 0 !important;
            width: 100% !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .public-navbar {
            left: 0 !important;
            width: 100% !important;
            padding: 0 40px;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .public-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
        }
        .public-brand i {
            font-size: 28px;
            color: var(--primary-color);
        }
        .public-brand span {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .public-content {
            flex: 1;
            padding: 30px 40px;
            max-width: 1300px;
            margin: 0 auto;
            width: 100%;
        }
        .public-footer {
            background: #ffffff;
            border-top: 1px solid var(--border-color);
            padding: 20px 40px;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }
        @media (max-width: 768px) {
            .public-navbar { padding: 0 16px; }
            .public-content { padding: 20px 16px; }
        }
    </style>
    <?= $this->renderSection('styles') ?? '' ?>
</head>

<body style="display: block;">

    <div class="public-wrapper">
        <!-- HEADER PUBLIK -->
        <header class="navbar public-navbar">
            <a href="<?= base_url('/') ?>" class="public-brand">
                <i class='bx bx-layer'></i>
                <span>KatalogKu</span>
            </a>

            <div class="nav-right">
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= base_url('dashboard') ?>" class="btn-primary" style="display:inline-flex; align-items:center; gap:6px; font-size:13px; padding: 8px 16px;">
                        <i class='bx bx-grid-alt'></i> Ke Dashboard Gudang
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn-secondary" style="display:inline-flex; align-items:center; gap:6px; font-size:13px; padding: 8px 16px;">
                        <i class='bx bx-lock-alt'></i> Login Staf Gudang
                    </a>
                <?php endif; ?>
            </div>
        </header>

        <!-- KONTEN PUBLIK -->
        <main class="public-content">
            <?= $this->renderSection('content') ?? '' ?>
        </main>

        <!-- FOOTER PUBLIK -->
        <footer class="public-footer">
            &copy; <?= date('Y') ?> KatalogKu Tekstil. Sistem Inventaris Gudang & E-Katalog Terpadu.
        </footer>
    </div>

    <!-- Global App JS -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <?= $this->renderSection('scripts') ?? '' ?>
</body>

</html>

