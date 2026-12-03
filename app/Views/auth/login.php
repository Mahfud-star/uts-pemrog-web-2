<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login') ?> - KatalogKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body class="login-body">

    <div class="login-container">
        <!-- Bagian Kiri: Ilustrasi / Branding -->
        <div class="login-brand">
            <div class="brand-content">
                <i class='bx bx-layer brand-logo'></i>
                <h2>KatalogKu</h2>
                <p>Sistem Informasi Inventaris dan E-Katalog Tekstil Terpadu.</p>
            </div>
            <!-- Lingkaran dekoratif -->
            <div class="brand-circle circle-1"></div>
            <div class="brand-circle circle-2"></div>
        </div>

        <!-- Bagian Kanan: Form Login -->
        <div class="login-form-wrapper">
            <div class="login-header">
                <h2>Selamat Datang!</h2>
                <p class="text-muted">Silakan masuk ke akun Anda untuk mengelola inventaris gudang.</p>
            </div>

            <!-- Flash Error / Success -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" style="margin-bottom: 16px;">
                    <i class='bx bx-error-circle' style="font-size: 18px;"></i>
                    <span style="font-size: 13px;"><?= esc(session()->getFlashdata('error')) ?></span>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success" style="margin-bottom: 16px;">
                    <i class='bx bx-check-circle' style="font-size: 18px;"></i>
                    <span style="font-size: 13px;"><?= esc(session()->getFlashdata('success')) ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="POST" class="login-form" id="loginForm">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <div class="input-icon-wrapper">
                        <i class='bx bx-envelope'></i>
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="admin@katalogku.com" value="<?= esc(old('email')) ?>" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon-wrapper">
                        <i class='bx bx-lock-alt'></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                        <!-- Tombol untuk melihat password -->
                        <i class='bx bx-hide toggle-password' id="toggle-password" title="Lihat Password"></i>
                    </div>
                </div>

                <!-- Opsi tambahan -->
                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" name="remember" checked>
                        <span class="checkmark"></span>
                        Ingat Saya
                    </label>
                    <a href="javascript:void(0)" class="forgot-link" onclick="openForgotModal()">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-primary w-100 btn-login">
                    Masuk ke Sistem <i class='bx bx-right-arrow-alt'></i>
                </button>
            </form>

            <!-- Akun Demo Info -->
            <div style="margin-top: 18px; padding: 12px; background: #f8fafc; border: 1px dashed var(--border-color); border-radius: 6px; font-size: 12px; color: var(--text-muted);">
                <div style="font-weight: 600; color: var(--text-main); margin-bottom: 4px;"><i class='bx bx-info-circle'></i> Akun Demo Tersedia:</div>
                <div>• Admin: <code>admin@katalogku.com</code> / <code>admin123</code></div>
                <div>• Staff: <code>staff@katalogku.com</code> / <code>staff123</code></div>
            </div>

            <!-- Link ke E-Katalog Publik -->
            <div class="login-footer">
                <p>Bukan staf gudang? <a href="<?= base_url('katalog') ?>">Lihat E-Katalog Publik</a></p>
            </div>
        </div>
    </div>

    <!-- MODAL LUPA PASSWORD -->
    <div class="modal-overlay" id="forgotModal">
        <div class="modal-box" style="max-width: 440px;">
            <div class="modal-header">
                <h3 class="modal-title"><i class='bx bx-help-circle'></i> Bantuan Lupa Password</h3>
                <button class="modal-close" onclick="closeForgotModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                    Untuk keamanan sistem gudang terpadu, reset kata sandi dilakukan secara terpusat oleh Departemen IT / Administrator Gudang.
                </p>
                <div style="background: #f8fafc; border-radius: 8px; padding: 14px; margin-top: 14px; border: 1px solid var(--border-color); font-size: 13px;">
                    <div><strong>Email IT Support:</strong> it-support@katalogku.com</div>
                    <div style="margin-top: 4px;"><strong>Hotline Internal:</strong> Ext. 104 / 0812-3456-7890</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-primary" onclick="closeForgotModal()">Mengerti</button>
            </div>
        </div>
    </div>

    <script>
        // Toggle Show/Hide Password
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('bx-hide');
                this.classList.toggle('bx-show');
            });
        }

        // Modal Lupa Password
        const forgotModal = document.getElementById('forgotModal');
        function openForgotModal() {
            forgotModal.classList.add('active');
        }
        function closeForgotModal() {
            forgotModal.classList.remove('active');
        }
        if (forgotModal) {
            forgotModal.addEventListener('click', function(e) {
                if (e.target === forgotModal) closeForgotModal();
            });
        }
    </script>
</body>

</html>

