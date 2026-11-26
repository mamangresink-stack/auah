<?php
/**
 * GALERI.PHP — Halaman Galeri Foto (Maksimal 5 Foto/Kegiatan) & Tautan Video (KF-07)
 * Sesuai wawancara C3 Butir 18 & C4 Butir 22: Maksimal 5 foto per kegiatan
 * serta integrasi tautan YouTube, Instagram (@smkbinakusuma_01), dan TikTok.
 */
$PAGE_TITLE = 'Galeri Foto Kegiatan & Video Medsos';
require_once __DIR__ . '/includes/header.php';

$kegiatanList = [];
if ($pdo) {
    $kegiatanList = $pdo->query("SELECT * FROM galeri_kegiatan ORDER BY tanggal_kegiatan DESC, id_kegiatan DESC")->fetchAll();
    foreach ($kegiatanList as &$keg) {
        $stmtF = $pdo->prepare("SELECT * FROM galeri_foto WHERE id_kegiatan = ? ORDER BY urutan_foto ASC LIMIT 5");
        $stmtF->execute([$keg['id_kegiatan']]);
        $keg['fotos'] = $stmtF->fetchAll();
    }
    unset($keg);
}
?>

<!-- PAGE HERO BANNER -->
<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <span>Galeri Foto & Video</span>
        </div>
        <h1 class="section-title" style="text-align:left;margin-bottom:0.5rem;">Galeri Dokumentasi Kegiatan & Integrasi Medsos</h1>
        <p style="color:#475569;max-width:780px;">
            Arsip terpusat dokumentasi kegiatan siswa dan guru SMK Bina Kusuma Nanga Pinoh (dibatasi maksimal 5 foto pilihan per kegiatan) serta tautan langsung ke Instagram, TikTok, dan YouTube resmi.
        </p>
    </div>
</section>

<section class="section-block section-bg-white">
    <div class="container">
        <?php foreach ($kegiatanList as $keg): ?>
            <div class="major-card reveal reveal-up" style="padding:2rem;margin-bottom:2.5rem;">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;border-bottom:2px solid #FFF3D6;padding-bottom:1rem;">
                    <div>
                        <span class="major-code-badge">
                            <i class="far fa-calendar-check"></i> <?= e(formatTanggalIndo($keg['tanggal_kegiatan'])) ?>
                            • <?= count($keg['fotos']) ?>/5 Foto Pilihan
                        </span>
                        <h2 style="font-size:1.45rem;color:#2B1111;margin-top:0.25rem;"><?= e($keg['judul_kegiatan']) ?></h2>
                        <p style="font-size:0.92rem;color:#475569;"><?= e($keg['deskripsi_singkat']) ?></p>
                    </div>
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                        <?php if (!empty($keg['link_post_instagram'])): ?>
                            <a href="<?= e($keg['link_post_instagram']) ?>" target="_blank" rel="noopener" class="btn btn-crimson" style="padding:0.45rem 0.9rem;font-size:0.8rem;">
                                <i class="fab fa-instagram"></i> Lihat di Instagram
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($keg['link_video_tiktok'])): ?>
                            <a href="<?= e($keg['link_video_tiktok']) ?>" target="_blank" rel="noopener" class="btn btn-primary" style="padding:0.45rem 0.9rem;font-size:0.8rem;">
                                <i class="fab fa-tiktok"></i> Video TikTok
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($keg['link_video_youtube'])): ?>
                            <a href="<?= e($keg['link_video_youtube']) ?>" target="_blank" rel="noopener" class="btn btn-soft-yellow" style="padding:0.45rem 0.9rem;font-size:0.8rem;">
                                <i class="fab fa-youtube"></i> YouTube Sekolah
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Grid Foto Kegiatan (Maks 5 Foto) -->
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:1.1rem;">
                    <?php foreach ($keg['fotos'] as $foto): ?>
                        <div class="tilt-card" data-tilt style="border-radius:14px;overflow:hidden;border:2px solid #E2E8F0;background:#FFFFFF;cursor:pointer;"
                             data-lightbox="<?= e($foto['file_foto']) ?>"
                             data-title="<?= e($keg['judul_kegiatan']) ?>"
                             data-desc="<?= e($foto['caption']) ?>">
                            <div style="height:175px;overflow:hidden;position:relative;">
                                <img src="<?= e($foto['file_foto']) ?>" alt="<?= e($foto['caption']) ?>" style="width:100%;height:100%;object-fit:cover;">
                                <span style="position:absolute;bottom:8px;right:8px;background:rgba(30,58,138,0.85);color:#FFFFFF;font-size:0.7rem;font-weight:700;padding:0.2rem 0.55rem;border-radius:6px;">
                                    Foto #<?= (int)$foto['urutan_foto'] ?>
                                </span>
                            </div>
                            <div style="padding:0.75rem;font-size:0.8rem;font-weight:600;color:#1E293B;">
                                <?= e($foto['caption']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
