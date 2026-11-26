<?php
/**
 * DETAIL-BERITA.PHP — Halaman Baca Artikel Berita Kegiatan Sekolah (KF-05)
 */
require_once __DIR__ . '/config/database.php';

$idBerita = (int)($_GET['id'] ?? 1);
$berita = null;
$beritaLain = [];

if ($pdo) {
    $pdo->prepare("UPDATE berita SET views = views + 1 WHERE id_berita = ?")->execute([$idBerita]);
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE id_berita = ? LIMIT 1");
    $stmt->execute([$idBerita]);
    $berita = $stmt->fetch();

    if (!$berita) {
        $berita = $pdo->query("SELECT * FROM berita ORDER BY id_berita ASC LIMIT 1")->fetch();
    }

    $stmtLain = $pdo->prepare("SELECT * FROM berita WHERE id_berita != ? ORDER BY tanggal_kegiatan DESC LIMIT 3");
    $stmtLain->execute([$berita['id_berita'] ?? 0]);
    $beritaLain = $stmtLain->fetchAll();
}

$PAGE_TITLE = $berita['judul'] ?? 'Detail Berita';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <a href="berita.php">Berita & Info</a>
            <span>/</span>
            <span>Baca Artikel</span>
        </div>
        <span class="major-code-badge"><?= e($berita['kategori'] ?? 'Kegiatan') ?></span>
        <h1 class="section-title" style="text-align:left;max-width:900px;margin-bottom:0.65rem;">
            <?= e($berita['judul'] ?? 'Berita SMK Bina Kusuma') ?>
        </h1>
        <div style="font-size:0.88rem;color:#475569;font-weight:600;">
            <i class="far fa-calendar-alt" style="color:#982323;"></i> <?= e(formatTanggalIndo($berita['tanggal_kegiatan'] ?? date('Y-m-d'))) ?>
            &nbsp;&nbsp;|&nbsp;&nbsp;
            <i class="fas fa-user-check" style="color:#982323;"></i> Penulis / Persetujuan: <strong><?= e($berita['penulis'] ?? 'Margaretha Priscillia, S.Kom') ?></strong>
        </div>
    </div>
</section>

<section class="section-block section-bg-white">
    <div class="container">
        <div style="display:grid;grid-template-columns:1.8fr 1fr;gap:2.5rem;align-items:start;">
            <article class="major-card reveal reveal-up" style="padding:2rem;">
                <div style="border-radius:16px;overflow:hidden;border:3px solid #E2E8F0;margin-bottom:1.5rem;">
                    <img src="<?= e($berita['gambar_utama'] ?? 'assets/img/gedung-sekolah.jpg') ?>" alt="<?= e($berita['judul'] ?? '') ?>" style="width:100%;max-height:430px;object-fit:cover;">
                </div>

                <div style="background:#F8FAFC;border-left:5px solid #E55640;padding:1rem 1.25rem;border-radius:0 12px 12px 0;margin-bottom:1.5rem;font-weight:600;color:#982323;">
                    <?= e($berita['ringkasan'] ?? '') ?>
                </div>

                <div style="font-size:1rem;color:#1E293B;line-height:1.85;text-align:justify;">
                    <?= nl2br(e($berita['isi_berita'] ?? '')) ?>
                </div>

                <div style="margin-top:2rem;padding-top:1.25rem;border-top:1px solid #E2E8F0;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
                    <a href="berita.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Berita
                    </a>
                    <a href="<?= e($PROFIL_SEKOLAH['link_instagram']) ?>" target="_blank" rel="noopener" class="btn btn-crimson">
                        <i class="fab fa-instagram"></i> Ikuti Update di @smkbinakusuma_01
                    </a>
                </div>
            </article>

            <aside class="reveal reveal-right">
                <div class="major-card" style="padding:1.5rem;">
                    <h3 style="font-size:1.15rem;color:#982323;margin-bottom:1.1rem;border-bottom:2px solid #E2E8F0;padding-bottom:0.6rem;">
                        <i class="fas fa-newspaper" style="color:#982323;"></i> Berita Kegiatan Lainnya
                    </h3>
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <?php foreach ($beritaLain as $bl): ?>
                            <a href="detail-berita.php?id=<?= (int)$bl['id_berita'] ?>" style="display:flex;gap:0.85rem;align-items:center;padding:0.5rem;border-radius:10px;background:#FFFFFF;border:1px solid #E2E8F0;">
                                <img src="<?= e($bl['gambar_utama']) ?>" alt="<?= e($bl['judul']) ?>" style="width:72px;height:60px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                                <div>
                                    <div style="font-size:0.73rem;color:#982323;font-weight:700;"><?= e(formatTanggalIndo($bl['tanggal_kegiatan'])) ?></div>
                                    <div style="font-size:0.85rem;font-weight:700;color:#2B1111;line-height:1.3;"><?= e(mb_strimwidth($bl['judul'], 0, 58, '...')) ?></div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
