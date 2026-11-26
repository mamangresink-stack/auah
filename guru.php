<?php
/**
 * GURU.PHP — Halaman Direktori 18 Guru & Tenaga Kependidikan (KF-02)
 * Hanya menampilkan Foto, Nama, Jabatan, dan Mata Pelajaran (TANPA NIP - KNF-05)
 * Dilengkapi Live Search JS, Filter Kategori, dan Lightbox Poster Resmi.
 */
$PAGE_TITLE = 'Direktori 18 Guru & Tenaga Kependidikan';
require_once __DIR__ . '/includes/header.php';

$guruList = [];
if ($pdo) {
    $guruList = $pdo->query("SELECT * FROM guru ORDER BY urutan_tampil ASC, id_guru ASC")->fetchAll();
}
?>

<!-- PAGE HERO BANNER -->
<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <span>Direktori Guru & Tenaga Kependidikan</span>
        </div>
        <h1 class="section-title" style="text-align:left;margin-bottom:0.5rem;">Dewan Guru & Tenaga Kependidikan SMK Bina Kusuma</h1>
        <p style="color:#475569;max-width:780px;">
            Daftar resmi pendidik dan tenaga kependidikan SMK Bina Kusuma Nanga Pinoh yang membimbing siswa pada 4 program keahlian dan mata pelajaran umum.
        </p>
    </div>
</section>

<!-- BANNER FOTO BERSAMA DEWAN GURU (Slide 1.jpg) -->
<section class="section-block section-bg-white" style="padding-bottom:2rem;">
    <div class="container">
        <div class="reveal reveal-zoom" style="border-radius:22px;overflow:hidden;border:4px solid #E2E8F0;box-shadow:var(--shadow-lg);position:relative;">
            <img src="assets/img/dewan-guru-banner.jpg" alt="Foto Bersama Guru SMK Bina Kusuma Nanga Pinoh" style="width:100%;max-height:440px;object-fit:cover;object-position:center top;">
            <div style="background:#982323;color:#FFFFFF;padding:1.15rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div>
                    <strong style="color:#FFFFFF;font-size:1.02rem;"><i class="fas fa-chalkboard-teacher"></i> "<?= e($PROFIL_SEKOLAH['slogan']) ?>"</strong>
                    <div style="font-size:0.82rem;color:#E2E8F0;">Total <?= count($guruList) ?> Pendidik & Tenaga Kependidikan Aktif</div>
                </div>
                <button type="button" class="btn btn-soft-yellow" style="padding:0.45rem 1rem;font-size:0.82rem;"
                        data-lightbox="assets/img/dewan-guru-banner.jpg"
                        data-title="Keluarga Besar Guru SMK Bina Kusuma Nanga Pinoh"
                        data-desc="Dipimpin oleh Ibu Margaretha Priscillia, S.Kom">
                    <i class="fas fa-search-plus"></i> Perbesar Foto Bersama
                </button>
            </div>
        </div>
    </div>
</section>

<!-- LIVE SEARCH & FILTER KATEGORI GURU -->
<section class="section-block section-bg-soft-yellow" style="padding-top:2.5rem;">
    <div class="container">
        <div class="panel-card reveal reveal-up" style="background:#FFFFFF;border:2px solid #E2E8F0;border-radius:18px;padding:1.35rem;margin-bottom:2.25rem;box-shadow:var(--shadow-sm);">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div style="flex:1;min-width:260px;position:relative;">
                    <i class="fas fa-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#982323;"></i>
                    <input type="text" id="searchGuruInput"
                           placeholder="Cari nama guru, jabatan, atau mata pelajaran (misal: Keperawatan, TKJ, Inggris)..."
                           style="width:100%;padding:0.75rem 1rem 0.75rem 2.5rem;border:1.5px solid #CBD5E1;border-radius:10px;font-size:0.9rem;">
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                    <button type="button" class="btn btn-primary" data-filter-guru="semua" style="padding:0.55rem 1rem;font-size:0.82rem;">Semua (<?= count($guruList) ?>)</button>
                    <button type="button" class="btn btn-outline" data-filter-guru="Pimpinan" style="padding:0.55rem 1rem;font-size:0.82rem;">Pimpinan</button>
                    <button type="button" class="btn btn-outline" data-filter-guru="Produktif" style="padding:0.55rem 1rem;font-size:0.82rem;">Guru Produktif Jurusan</button>
                    <button type="button" class="btn btn-outline" data-filter-guru="Mapel Umum" style="padding:0.55rem 1rem;font-size:0.82rem;">Guru Mapel Umum</button>
                    <button type="button" class="btn btn-outline" data-filter-guru="Tendik" style="padding:0.55rem 1rem;font-size:0.82rem;">Tendik / Bendahara</button>
                </div>
            </div>
            <div id="guruCountBadge" style="margin-top:0.75rem;font-size:0.8rem;font-weight:700;color:#982323;">
                Menampilkan <?= count($guruList) ?> Guru & Tenaga Kependidikan
            </div>
        </div>

        <!-- GRID 18 KARTU GURU (TANPA NIP) -->
        <div class="grid-4">
            <?php foreach ($guruList as $idx => $g): ?>
                <div class="teacher-card guru-item-card tilt-card reveal reveal-up"
                     data-tilt
                     data-delay="<?= ($idx % 4) * 80 ?>"
                     data-name="<?= e($g['nama_guru']) ?>"
                     data-role="<?= e($g['jabatan']) ?>"
                     data-mapel="<?= e($g['mata_pelajaran']) ?>"
                     data-category="<?= e($g['kategori']) ?>">
                    <div class="teacher-photo-wrap">
                        <img src="<?= e($g['foto']) ?>" alt="<?= e($g['nama_guru']) ?>" loading="lazy">
                        <span class="teacher-category-badge"><?= e($g['kategori']) ?></span>
                        <?php if (!empty($g['foto_poster'])): ?>
                            <button type="button" class="teacher-poster-btn"
                                    data-lightbox="<?= e($g['foto_poster']) ?>"
                                    data-title="<?= e($g['nama_guru']) ?> — <?= e($g['jabatan']) ?>"
                                    data-desc="Mata Pelajaran: <?= e($g['mata_pelajaran']) ?>"
                                    title="Lihat Poster Resmi">
                                <i class="fas fa-expand-alt"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="teacher-body">
                        <h3 class="teacher-name"><?= e($g['nama_guru']) ?></h3>
                        <div class="teacher-role"><?= e($g['jabatan']) ?></div>
                        <div class="teacher-subject">
                            <i class="fas fa-book-reader"></i>
                            <span><?= e($g['mata_pelajaran']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
