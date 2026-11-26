<?php
/**
 * REGISTER.PHP — Halaman Pendaftaran Akun Siswa Baru (Email & Password - KF-12)
 * Menggunakan Full-Screen Background Image Gedung SMK Bina Kusuma Nanga Pinoh
 * & Glassmorphism Card. Role otomatis dikunci sebagai 'siswa' (Keamanan 1 Admin Utama).
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth_check.php';

// Jika sudah login, arahkan ke dashboard masing-masing
if (isLoggedIn()) {
    $u = currentUser();
    header('Location: ' . (($u['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'siswa/dashboard.php'));
    exit;
}

$jurusanList = [];
if ($pdo) {
    $jurusanList = $pdo->query("SELECT id_jurusan, kode_jurusan, nama_jurusan FROM jurusan ORDER BY id_jurusan ASC")->fetchAll();
}

$errorMsg = '';
$old = [
    'nama_lengkap' => '',
    'email'        => '',
    'nisn'         => '',
    'tingkat'      => 'X',
    'id_jurusan'   => '1'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['nama_lengkap'] ?? '');
    $email      = strtolower(trim($_POST['email'] ?? ''));
    $nisn       = trim($_POST['nisn'] ?? '');
    $tingkat    = trim($_POST['tingkat'] ?? 'X');
    $idJurusan  = (int)($_POST['id_jurusan'] ?? 1);
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    $old = [
        'nama_lengkap' => $nama,
        'email'        => $email,
        'nisn'         => $nisn,
        'tingkat'      => $tingkat,
        'id_jurusan'   => (string)$idJurusan
    ];

    if ($nama === '' || $email === '' || $password === '') {
        $errorMsg = 'Nama Lengkap, Email, dan Password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Format alamat email tidak valid. Contoh: nama@email.com';
    } elseif (strlen($password) < 6) {
        $errorMsg = 'Password minimal harus terdiri dari 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $errorMsg = 'Konfirmasi password tidak cocok dengan password yang Anda masukkan.';
    } elseif (!$pdo) {
        $errorMsg = 'Koneksi database MySQL belum tersedia. Pastikan XAMPP sudah berjalan.';
    } else {
        // Cek apakah email sudah terdaftar
        $stmtCek = $pdo->prepare("SELECT id_user FROM users WHERE email = ? LIMIT 1");
        $stmtCek->execute([$email]);
        if ($stmtCek->fetch()) {
            $errorMsg = 'Email tersebut sudah terdaftar. Silakan langsung login atau gunakan email lain.';
        } else {
            // Ambil kode jurusan untuk membentuk nama kelas (contoh: X TKJ)
            $kodeJur = 'TKJ';
            foreach ($jurusanList as $j) {
                if ((int)$j['id_jurusan'] === $idJurusan) {
                    $kodeJur = $j['kode_jurusan'];
                    break;
                }
            }
            $kelasLabel = $tingkat . ' ' . $kodeJur;
            $nisnVal    = $nisn !== '' ? $nisn : ('BK' . date('Y') . rand(1000, 9999));
            $passHash   = password_hash($password, PASSWORD_BCRYPT);

            $stmtIns = $pdo->prepare("
                INSERT INTO users (nama_lengkap, email, password_hash, role, nisn, kelas, id_jurusan, foto_profil)
                VALUES (?, ?, ?, 'siswa', ?, ?, ?, 'assets/img/logo-smk.png')
            ");
            $stmtIns->execute([$nama, $email, $passHash, $nisnVal, $kelasLabel, $idJurusan]);

            $_SESSION['flash_success'] = 'Pendaftaran akun siswa berhasil! Silakan login menggunakan email dan password Anda.';
            $_SESSION['registered_email'] = $email;
            header('Location: login.php?role=siswa');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Siswa — <?= e($PROFIL_SEKOLAH['nama_sekolah']) ?></title>
    <link rel="icon" type="image/png" href="assets/img/logo-smk.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=14.0">
    <link rel="stylesheet" href="assets/css/animations.css?v=14.0">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=14.0">
</head>
<body>

<div class="login-page-wrapper">
    <!-- Full-Screen Background Image Gedung SMK Bina Kusuma -->
    <div class="login-bg-image ken-burns-bg" style="background-image:url('<?= e($PROFIL_SEKOLAH['foto_latar_belakang']) ?>');"></div>
    <div class="login-bg-overlay"></div>

    <!-- Glassmorphism Register Card -->
    <div class="login-glass-card reveal is-visible" style="max-width:520px;">
        <div class="login-brand-header" style="margin-bottom:1.25rem;">
            <a href="index.php" title="Kembali ke Beranda Publik">
                <img src="assets/img/logo-smk.png" alt="Logo SMK Bina Kusuma">
            </a>
            <div style="font-size:0.75rem;font-weight:800;color:#982323;letter-spacing:0.05em;">PENDAFTARAN PORTAL INTERNAL SISWA</div>
            <h1 style="font-size:1.35rem;color:#2B1111;margin:0.2rem 0;">Daftar Akun Siswa Baru</h1>
            <p style="font-size:0.82rem;color:#475569;">Buat akun dengan Email &amp; Password untuk mengakses jadwal, pengumuman internal, dan Kartu Pelajar Digital.</p>
        </div>

        <?php if ($errorMsg !== ''): ?>
            <div class="alert-banner alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?= e($errorMsg) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" autocomplete="on">
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-user" style="color:#982323;"></i> Nama Lengkap Siswa <span style="color:#982323;">*</span>
                </label>
                <input type="text" name="nama_lengkap" class="form-control" required
                       placeholder="Contoh: Rina Oktaviani"
                       value="<?= e($old['nama_lengkap']) ?>">
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-envelope" style="color:#982323;"></i> Alamat Email Aktif <span style="color:#982323;">*</span>
                </label>
                <input type="email" name="email" class="form-control" required
                       placeholder="Contoh: rina.siswa@gmail.com"
                       value="<?= e($old['email']) ?>">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.85rem;">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-id-badge" style="color:#982323;"></i> NISN <span style="font-weight:500;color:#64748B;">(Opsional)</span>
                    </label>
                    <input type="text" name="nisn" class="form-control"
                           placeholder="Contoh: 0081234567"
                           value="<?= e($old['nisn']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-layer-group" style="color:#982323;"></i> Kelas
                    </label>
                    <select name="tingkat" class="form-control">
                        <option value="X" <?= $old['tingkat'] === 'X' ? 'selected' : '' ?>>Kelas X</option>
                        <option value="XI" <?= $old['tingkat'] === 'XI' ? 'selected' : '' ?>>Kelas XI</option>
                        <option value="XII" <?= $old['tingkat'] === 'XII' ? 'selected' : '' ?>>Kelas XII</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-graduation-cap" style="color:#982323;"></i> Program Keahlian (Jurusan)
                </label>
                <select name="id_jurusan" class="form-control" required>
                    <?php foreach ($jurusanList as $j): ?>
                        <option value="<?= (int)$j['id_jurusan'] ?>" <?= (string)$j['id_jurusan'] === $old['id_jurusan'] ? 'selected' : '' ?>>
                            <?= e($j['nama_jurusan']) ?> (<?= e($j['kode_jurusan']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.85rem;">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock" style="color:#982323;"></i> Password <span style="color:#982323;">*</span>
                    </label>
                    <div class="password-input-wrap">
                        <input type="password" name="password" id="regPassword" class="form-control" required minlength="6"
                               placeholder="Min. 6 karakter">
                        <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('regPassword', this)"
                                aria-label="Tampilkan atau sembunyikan password" title="Lihat Password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-check-double" style="color:#982323;"></i> Ulangi Password <span style="color:#982323;">*</span>
                    </label>
                    <div class="password-input-wrap">
                        <input type="password" name="konfirmasi_password" id="regPasswordConfirm" class="form-control" required minlength="6"
                               placeholder="Ketik ulang password">
                        <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('regPasswordConfirm', this)"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password" title="Lihat Password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;padding:0.82rem;font-size:0.95rem;margin-top:0.25rem;">
                <i class="fas fa-user-plus"></i> Daftar Akun Siswa Sekarang
            </button>
        </form>

        <div style="text-align:center;margin-top:1.25rem;padding-top:1rem;border-top:1px solid #E2E8F0;display:flex;flex-direction:column;gap:0.55rem;">
            <div style="font-size:0.86rem;color:#334155;">
                Sudah punya akun siswa?
                <a href="login.php?role=siswa" style="font-weight:800;color:#982323;text-decoration:underline;">
                    Login di sini
                </a>
            </div>
            <a href="index.php" style="font-size:0.82rem;font-weight:700;color:#982323;">
                <i class="fas fa-arrow-left"></i> Kembali ke Halaman Depan Publik (Tanpa Login)
            </a>
        </div>
    </div>
</div>

<script>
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
