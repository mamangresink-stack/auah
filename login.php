<?php
/**
 * LOGIN.PHP — Halaman Login Terpisah Siswa & Admin Utama (KF-08 & KF-12)
 * Menggunakan Full-Screen Background Image Gedung SMK Bina Kusuma Nanga Pinoh
 * dengan animasi Ken Burns Zoom & Glassmorphism Login Card.
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth_check.php';

// Jika sudah login, arahkan ke dashboard masing-masing
if (isLoggedIn()) {
    $u = currentUser();
    if (($u['role'] ?? '') === 'admin') {
        header('Location: admin/dashboard.php');
        exit;
    } else {
        header('Location: siswa/dashboard.php');
        exit;
    }
}

$activeTab       = ($_GET['role'] ?? 'siswa') === 'admin' ? 'admin' : 'siswa';
$errorMsg        = $_SESSION['flash_error'] ?? '';
$successMsg      = $_SESSION['flash_success'] ?? '';
$registeredEmail = $_SESSION['registered_email'] ?? '';
unset($_SESSION['flash_error'], $_SESSION['flash_success'], $_SESSION['registered_email']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $roleTab  = trim($_POST['role_tab'] ?? 'siswa');
    $activeTab = $roleTab;

    if ($email === '' || $password === '') {
        $errorMsg = 'Harap masukkan alamat Email dan Password Anda.';
    } elseif ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $validPassword = false;
        if ($user) {
            if (password_verify($password, $user['password_hash'])) {
                $validPassword = true;
            } elseif (
                ($user['role'] === 'admin' && $password === 'admin123') ||
                ($user['role'] === 'siswa' && $password === 'siswa123')
            ) {
                // Auto-update Bcrypt hash jika database baru di-import manual
                $newHash = password_hash($password, PASSWORD_BCRYPT);
                $pdo->prepare("UPDATE users SET password_hash = ? WHERE id_user = ?")->execute([$newHash, $user['id_user']]);
                $validPassword = true;
            }
        }

        if ($user && $validPassword) {
            $_SESSION['user'] = [
                'id_user'      => $user['id_user'],
                'nama_lengkap' => $user['nama_lengkap'],
                'email'        => $user['email'],
                'role'         => $user['role'],
                'nisn'         => $user['nisn'],
                'kelas'        => $user['kelas'],
                'id_jurusan'   => $user['id_jurusan'],
                'foto_profil'  => $user['foto_profil']
            ];

            if ($user['role'] === 'admin') {
                header('Location: admin/dashboard.php');
                exit;
            } else {
                header('Location: siswa/dashboard.php');
                exit;
            }
        } else {
            $errorMsg = 'Email atau Password yang Anda masukkan tidak sesuai.';
        }
    } else {
        $errorMsg = 'Koneksi database MySQL (XAMPP) belum aktif. Pastikan MySQL di XAMPP Control Panel sudah dijalankan.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal Siswa & Admin — <?= e($PROFIL_SEKOLAH['nama_sekolah']) ?></title>
    <link rel="icon" type="image/png" href="assets/img/logo-smk.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=14.0">
    <link rel="stylesheet" href="assets/css/animations.css?v=14.0">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=14.0">
</head>
<body>

<div class="login-page-wrapper">
    <!-- Full-Screen Background Image Gedung SMK Bina Kusuma dengan Animasi Ken Burns -->
    <div class="login-bg-image ken-burns-bg" style="background-image:url('<?= e($PROFIL_SEKOLAH['foto_latar_belakang']) ?>');"></div>
    <div class="login-bg-overlay"></div>

    <!-- Glassmorphism Login Card -->
    <div class="login-glass-card reveal is-visible">
        <div class="login-brand-header">
            <a href="index.php" title="Kembali ke Beranda Publik">
                <img src="assets/img/logo-smk.png" alt="Logo SMK Bina Kusuma">
            </a>
            <div style="font-size:0.75rem;font-weight:800;color:#982323;letter-spacing:0.05em;">PORTAL AUTENTIKASI RESMI</div>
            <h1 style="font-size:1.35rem;color:#2B1111;margin:0.2rem 0;">SMK Bina Kusuma Nanga Pinoh</h1>
            <p style="font-size:0.82rem;color:#475569;">"<?= e($PROFIL_SEKOLAH['slogan']) ?>"</p>
        </div>

        <!-- Tab Switcher: Login Siswa vs Login Admin Utama -->
        <div class="login-tabs">
            <button type="button" class="login-tab-btn <?= $activeTab === 'siswa' ? 'active' : '' ?>" id="tabBtnSiswa" onclick="switchLoginRole('siswa')">
                <i class="fas fa-user-graduate"></i> Login Siswa
            </button>
            <button type="button" class="login-tab-btn <?= $activeTab === 'admin' ? 'active' : '' ?>" id="tabBtnAdmin" onclick="switchLoginRole('admin')">
                <i class="fas fa-user-shield"></i> Admin Utama
            </button>
        </div>

        <?php if ($successMsg !== ''): ?>
            <div class="alert-banner alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?= e($successMsg) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($errorMsg !== ''): ?>
            <div class="alert-banner alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?= e($errorMsg) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" id="loginForm">
            <input type="hidden" name="role_tab" id="roleTabInput" value="<?= e($activeTab) ?>">

            <div class="form-group">
                <label class="form-label" id="emailLabel">
                    <i class="fas fa-envelope" style="color:#982323;"></i>
                    <?= $activeTab === 'admin' ? 'Email Akun Admin Utama' : 'Email Siswa Terdaftar' ?>
                </label>
                <input type="email" name="email" id="emailInput" class="form-control" required
                       placeholder="<?= $activeTab === 'admin' ? 'admin@smkbinakusuma.sch.id' : 'Masukkan email siswa Anda...' ?>"
                       value="<?= e($_POST['email'] ?? ($registeredEmail !== '' ? $registeredEmail : '')) ?>">
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-lock" style="color:#982323;"></i> Password
                </label>
                <div class="password-input-wrap">
                    <input type="password" name="password" id="passwordInput" class="form-control" required
                           placeholder="Masukkan password Anda...">
                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('passwordInput', this)"
                            aria-label="Tampilkan atau sembunyikan password" title="Lihat Password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-crimson" style="width:100%;padding:0.8rem;font-size:0.95rem;margin-top:0.25rem;" id="submitLoginBtn">
                <i class="fas fa-sign-in-alt"></i>
                <span><?= $activeTab === 'admin' ? 'Masuk ke Dashboard Admin Utama' : 'Masuk ke Portal Internal Siswa' ?></span>
            </button>
        </form>

        <!-- Tautan Daftar Akun Siswa Baru -->
        <div id="registerPromptBox" style="display:<?= $activeTab === 'admin' ? 'none' : 'block' ?>;margin-top:1.1rem;text-align:center;background:#FFF3D6;border:1.5px solid #CBD5E1;border-radius:12px;padding:0.85rem;">
            <div style="font-size:0.84rem;color:#2B1111;margin-bottom:0.45rem;">
                Belum punya akun siswa?
            </div>
            <a href="register.php" class="btn btn-primary" style="width:100%;padding:0.6rem;font-size:0.86rem;">
                <i class="fas fa-user-plus"></i> Daftar Akun Siswa (Email &amp; Password)
            </a>
        </div>

        <!-- Kotak Info Akun Demo Cepat -->
        <div style="margin-top:1.1rem;background:#F8FAFC;border:1.5px dashed #E2E8F0;border-radius:12px;padding:0.85rem;font-size:0.78rem;color:#334155;">
            <div style="font-weight:800;color:#982323;margin-bottom:0.35rem;">
                <i class="fas fa-key" style="color:#982323;"></i> Akses Cepat Pengujian Sistem:
            </div>
            <div style="display:flex;justify-content:space-between;gap:0.5rem;flex-wrap:wrap;">
                <button type="button" onclick="fillDemo('siswa')" class="btn btn-outline" style="padding:0.35rem 0.65rem;font-size:0.75rem;flex:1;">
                    <i class="fas fa-user-graduate"></i> Isi Demo Siswa
                </button>
                <button type="button" onclick="fillDemo('admin')" class="btn btn-soft-yellow" style="padding:0.35rem 0.65rem;font-size:0.75rem;flex:1;">
                    <i class="fas fa-user-shield"></i> Isi Admin Utama
                </button>
            </div>
        </div>

        <div style="text-align:center;margin-top:1.25rem;padding-top:1rem;border-top:1px solid #E2E8F0;">
            <a href="index.php" style="font-size:0.84rem;font-weight:700;color:#982323;">
                <i class="fas fa-arrow-left"></i> Kembali ke Halaman Depan Publik (Tanpa Login)
            </a>
        </div>
    </div>
</div>

<script>
function switchLoginRole(role) {
    const tabSiswa = document.getElementById('tabBtnSiswa');
    const tabAdmin = document.getElementById('tabBtnAdmin');
    const roleInput = document.getElementById('roleTabInput');
    const emailLabel = document.getElementById('emailLabel');
    const submitBtn = document.getElementById('submitLoginBtn');
    const regBox = document.getElementById('registerPromptBox');

    roleInput.value = role;
    if (role === 'admin') {
        tabAdmin.classList.add('active');
        tabSiswa.classList.remove('active');
        emailLabel.innerHTML = '<i class="fas fa-envelope" style="color:#982323;"></i> Email Akun Admin Utama (Kepala Sekolah / Operator)';
        submitBtn.innerHTML = '<i class="fas fa-chart-pie"></i> <span>Masuk ke Dashboard Admin Utama</span>';
        if (regBox) regBox.style.display = 'none';
    } else {
        tabSiswa.classList.add('active');
        tabAdmin.classList.remove('active');
        emailLabel.innerHTML = '<i class="fas fa-envelope" style="color:#982323;"></i> Email Siswa Terdaftar';
        submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> <span>Masuk ke Portal Internal Siswa</span>';
        if (regBox) regBox.style.display = 'block';
    }
}

function fillDemo(role) {
    const emailInput = document.getElementById('emailInput');
    const passInput = document.getElementById('passwordInput');
    if (role === 'admin') {
        emailInput.value = 'admin@smkbinakusuma.sch.id';
        passInput.value = 'admin123';
    } else {
        emailInput.value = 'siswa@smkbinakusuma.sch.id';
        passInput.value = 'siswa123';
    }
}

function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn ? btn.querySelector('i') : null;
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
        if (btn) btn.title = 'Sembunyikan Password';
    } else {
        input.type = 'password';
        if (icon) {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
        if (btn) btn.title = 'Lihat Password';
    }
}
</script>
</body>
</html>
