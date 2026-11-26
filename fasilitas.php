<?php
/**
 * FASILITAS.PHP — Halaman Fasilitas Sekolah & Galeri Virtual (KF-03 / C2.11 & C5.26)
 * Menampilkan Lab Keperawatan, Lab Komputer, Perpustakaan, Ruang Guru, Lapangan,
 * dan Tampilan Depan Sekolah dengan fitur Virtual Tour Lightbox Zoom.
 */
$PAGE_TITLE = 'Fasilitas & Galeri Virtual';
require_once __DIR__ . '/includes/header.php';

$fasilitasList = [];
if ($pdo) {
    $fasilitasList = $pdo->query("SELECT * FROM fasilitas ORDER BY urutan ASC, id_fasilitas ASC")->fetchAll();
}
?>

<!-- PAGE HERO BANNER -->
<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <span>Fasilitas & Galeri Virtual</span>
        </div>
        <h1 class="section-title" style="text-align:left;margin-bottom:0.5rem;">Fasilitas & Tur Galeri Virtual SMK Bina Kusuma</h1>
        <p style="color:#475569;max-width:780px;">
            Jelajahi ruang Laboratorium Asisten Keperawatan, Laboratorium Komputer (TKJ), Perpustakaan, Ruang Guru (Etalase Piala), dan lingkungan sekolah secara visual dari HP Anda.
        </p>
    </div>
</section>

<!-- GALERI VIRTUAL INTERAKTIF -->
<section class="section-block section-bg-white">
    <div class="container">
        <div class="section-header reveal reveal-up">
            <span class="section-tag tag-red"><i class="fas fa-vr-cardboard"></i> TUR VISUAL INTERAKTIF</span>
            <h2 class="section-title">Sarana Laboratorium & Lingkungan Belajar</h2>
            <p class="section-subtitle">Klik tombol <strong>"Buka Tur Virtual"</strong> pada setiap kartu fasilitas untuk melihat tampilan layar penuh.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($fasilitasList as $idx => $f): ?>
                <div class="teacher-card tilt-card reveal reveal-up" data-tilt data-delay="<?= ($idx % 3) * 100 ?>">
                    <div class="teacher-photo-wrap" style="height:235px;">
                        <img src="<?= e($f['foto_utama']) ?>" alt="<?= e($f['nama_fasilitas']) ?>">
                        <span class="teacher-category-badge"><?= e($f['kategori']) ?></span>
                        <?php if ((int)$f['tampil_galeri_virtual'] === 1): ?>
                            <span style="position:absolute;top:12px;right:12px;background:#982323;color:#FFFFFF;font-size:0.7rem;font-weight:800;padding:0.25rem 0.65rem;border-radius:999px;">
                                <i class="fas fa-camera-retro"></i> VIRTUAL TOUR
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="teacher-body">
                        <h3 class="teacher-name" style="font-size:1.15rem;margin-bottom:0.4rem;"><?= e($f['nama_fasilitas']) ?></h3>
                        <p style="font-size:0.88rem;color:#475569;margin-bottom:0.9rem;flex:1;">
                            <?= e($f['deskripsi']) ?>
                        </p>
                        <?php if (!empty($f['spesifikasi_unggulan'])): ?>
                            <div class="teacher-subject" style="margin-bottom:0.9rem;">
                                <i class="fas fa-check-double"></i>
                                <span><?= e($f['spesifikasi_unggulan']) ?></span>
                            </div>
                        <?php endif; ?>
                        <button type="button" class="btn btn-primary" style="width:100%;font-size:0.84rem;"
                                data-lightbox="<?= e($f['foto_utama']) ?>"
                                data-title="[Galeri Virtual] <?= e($f['nama_fasilitas']) ?>"
                                data-desc="<?= e($f['deskripsi']) ?>">
                            <i class="fas fa-expand"></i> Buka Tur Virtual Ruangan
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
