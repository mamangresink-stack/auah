<?php
/**
 * PRESTASI.PHP — Halaman Etalase Dokumentasi Prestasi Siswa & Sekolah (KF-04)
 * Mendigitalisasi bukti fisik piala di ruang guru dan foto kejuaraan siswa.
 */
$PAGE_TITLE = 'Etalase Piala & Prestasi';
require_once __DIR__ . '/includes/header.php';

$prestasiList = [];
if ($pdo) {
    $prestasiList = $pdo->query("SELECT * FROM prestasi ORDER BY tahun DESC, id_prestasi DESC")->fetchAll();
}
?>

<!-- PAGE HERO BANNER -->
<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <span>Etalase Prestasi</span>
        </div>
        <h1 class="section-title" style="text-align:left;margin-bottom:0.5rem;">Etalase Piala & Rekam Jejak Prestasi</h1>
        <p style="color:#475569;max-width:780px;">
            Pendataan digital piala kejuaraan siswa dan penghargaan sekolah yang tersimpan di ruang dewan guru SMK Bina Kusuma Nanga Pinoh.
        </p>
    </div>
</section>

<section class="section-block section-bg-white">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2.25rem;" class="reveal reveal-up">
            <div>
                <span class="section-tag tag-red"><i class="fas fa-trophy"></i> KOLEKSI PIALA KEJUARAAN</span>
                <h2 style="font-size:1.65rem;color:#2B1111;">Kebanggaan Siswa & Sekolah</h2>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <button type="button" class="btn btn-crimson" data-filter-prestasi="semua">Semua Prestasi</button>
                <button type="button" class="btn btn-outline" data-filter-prestasi="Siswa">Prestasi Siswa</button>
                <button type="button" class="btn btn-outline" data-filter-prestasi="Sekolah">Penghargaan Sekolah</button>
            </div>
        </div>

        <div class="grid-2">
            <?php foreach ($prestasiList as $idx => $pr): ?>
                <div class="major-card accent-red prestasi-item-card tilt-card reveal reveal-up"
                     data-tilt
                     data-delay="<?= ($idx % 2) * 100 ?>"
                     data-kategori="<?= e($pr['kategori']) ?>"
                     style="padding:1.5rem;">
                    <div style="display:grid;grid-template-columns:160px 1fr;gap:1.25rem;align-items:center;">
                        <div style="border-radius:14px;overflow:hidden;border:3px solid #E2E8F0;height:175px;">
                            <img src="<?= e($pr['foto_piala']) ?>" alt="<?= e($pr['judul_prestasi']) ?>" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div>
                            <div style="display:flex;gap:0.45rem;flex-wrap:wrap;margin-bottom:0.5rem;">
                                <span class="major-code-badge" style="margin:0;">
                                    <i class="fas fa-medal"></i> <?= e($pr['peringkat']) ?> • <?= (int)$pr['tahun'] ?>
                                </span>
                                <span class="major-code-badge" style="background:#FFF3D6;color:#982323;margin:0;">
                                    Tingkat <?= e($pr['tingkat_kejuaraan']) ?>
                                </span>
                            </div>
                            <h3 style="font-size:1.15rem;color:#2B1111;margin-bottom:0.35rem;"><?= e($pr['judul_prestasi']) ?></h3>
                            <div style="font-size:0.84rem;font-weight:700;color:#982323;margin-bottom:0.5rem;">
                                <i class="fas fa-user-award"></i> Peraih: <?= e($pr['nama_peraih']) ?> (Kategori <?= e($pr['kategori']) ?>)
                            </div>
                            <p style="font-size:0.86rem;color:#475569;margin-bottom:0.75rem;">
                                <?= e($pr['deskripsi']) ?>
                            </p>
                            <button type="button" class="btn btn-soft-yellow" style="padding:0.35rem 0.85rem;font-size:0.78rem;"
                                    data-lightbox="<?= e($pr['foto_piala']) ?>"
                                    data-title="<?= e($pr['judul_prestasi']) ?> (<?= (int)$pr['tahun'] ?>)"
                                    data-desc="<?= e($pr['deskripsi']) ?>">
                                <i class="fas fa-image"></i> Lihat Dokumentasi Piala
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
