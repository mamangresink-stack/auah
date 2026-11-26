<?php
/**
 * BERITA.PHP — Halaman Berita Kegiatan & Pengumuman Akademik Berjadwal (KF-05 & KF-06)
 * Menampilkan Pengumuman Akademik yang masih dalam masa tayang (dengan Live Countdown & Lampiran PDF)
 * serta Artikel Berita Kegiatan Sekolah.
 */
$PAGE_TITLE = 'Berita Kegiatan & Pengumuman Akademik';
require_once __DIR__ . '/includes/header.php';

$pengumumanList = [];
$beritaList = [];
$kategoriFilter = trim($_GET['kategori'] ?? '');

if ($pdo) {
    $pengumumanList = $pdo->query("
        SELECT * FROM pengumuman
        WHERE target_audiens = 'Publik'
          AND CURDATE() BETWEEN tanggal_mulai_tayang AND tanggal_akhir_tayang
        ORDER BY is_penting DESC, tanggal_mulai_tayang DESC
    ")->fetchAll();

    if ($kategoriFilter !== '' && in_array($kategoriFilter, ['Kegiatan', 'Prestasi', 'Informasi'], true)) {
        $stmtB = $pdo->prepare("SELECT * FROM berita WHERE kategori = ? ORDER BY tanggal_kegiatan DESC, id_berita DESC");
        $stmtB->execute([$kategoriFilter]);
        $beritaList = $stmtB->fetchAll();
    } else {
        $beritaList = $pdo->query("SELECT * FROM berita ORDER BY tanggal_kegiatan DESC, id_berita DESC")->fetchAll();
    }
}
?>

<!-- PAGE HERO BANNER -->
<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <span>Berita & Pengumuman Akademik</span>
        </div>
        <h1 class="section-title" style="text-align:left;margin-bottom:0.5rem;">Pusat Berita & Pengumuman Akademik</h1>
        <p style="color:#475569;max-width:780px;">
            Portal informasi jadwal ujian, kalender akademik, pembagian rapor, dan rilis berita kegiatan bulanan yang disetujui langsung oleh Kepala Sekolah.
        </p>
    </div>
</section>

<!-- 1. PAPAN PENGUMUMAN AKADEMIK BERJADWAL (KF-06) -->
<section class="section-block section-bg-soft-yellow" id="papan-pengumuman">
    <div class="container">
        <div class="section-header reveal reveal-up">
            <span class="section-tag tag-red"><i class="fas fa-bullhorn"></i> PENGUMUMAN AKADEMIK AKTIF</span>
            <h2 class="section-title">Papan Pengumuman Resmi Sekolah</h2>
            <p class="section-subtitle">
                Setiap pengumuman memiliki batas tanggal tayang otomatis dan dilengkapi lampiran dokumen resmi yang dapat diunduh oleh orang tua maupun siswa.
            </p>
        </div>

        <div style="display:flex;flex-direction:column;gap:1.35rem;">
            <?php foreach ($pengumumanList as $idx => $p): ?>
                <div id="pengumuman-<?= (int)$p['id_pengumuman'] ?>" class="announcement-card reveal reveal-up" data-delay="<?= $idx * 80 ?>">
                    <div class="announcement-top">
                        <div style="display:flex;align-items:center;gap:0.6rem;flex-wrap:wrap;">
                            <?php if ((int)$p['is_penting'] === 1): ?>
                                <span class="ticker-badge"><i class="fas fa-exclamation-circle"></i> PENTING</span>
                            <?php endif; ?>
                            <span class="major-code-badge" style="background:#FFF3D6;color:#982323;margin:0;">
                                <i class="fas fa-calendar-alt"></i> <?= e($p['kategori_akademik']) ?>
                            </span>
                            <span style="font-size:0.8rem;color:#64748B;font-weight:600;">
                                Periode Tayang: <?= e(formatTanggalIndo($p['tanggal_mulai_tayang'])) ?> s/d <?= e(formatTanggalIndo($p['tanggal_akhir_tayang'])) ?>
                            </span>
                        </div>
                        <span class="countdown-box" data-countdown="<?= e($p['tanggal_akhir_tayang']) ?>">
                            <i class="fas fa-hourglass-half"></i> Aktif s/d <?= e(formatTanggalIndo($p['tanggal_akhir_tayang'])) ?>
                        </span>
                    </div>

                    <h3 style="font-size:1.25rem;color:#2B1111;"><?= e($p['judul_pengumuman']) ?></h3>
                    <p style="font-size:0.94rem;color:#334155;line-height:1.7;">
                        <?= nl2br(e($p['isi_pengumuman'])) ?>
                    </p>

                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.75rem;padding-top:0.85rem;border-top:1px dashed #CBD5E1;">
                        <span style="font-size:0.8rem;color:#982323;font-weight:700;">
                            <i class="fas fa-check-circle"></i> Diverifikasi Kepala Sekolah: <?= e($PROFIL_SEKOLAH['kepala_sekolah']) ?>
                        </span>
                        <?php if (!empty($p['file_lampiran'])): ?>
                            <a href="<?= e($p['file_lampiran']) ?>" download class="btn btn-crimson" style="padding:0.5rem 1.1rem;font-size:0.84rem;">
                                <i class="fas fa-file-download"></i> Unduh Lampiran Resmi (PDF)
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 2. ARTIKEL BERITA KEGIATAN SEKOLAH (KF-05) -->
<section class="section-block section-bg-white" id="artikel-berita">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2.25rem;" class="reveal reveal-up">
            <div>
                <span class="section-tag"><i class="fas fa-newspaper"></i> RILIS KEGIATAN BULANAN</span>
                <h2 style="font-size:1.75rem;color:#2B1111;">Artikel & Berita Kegiatan Sekolah</h2>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a href="berita.php#artikel-berita" class="btn <?= $kategoriFilter === '' ? 'btn-primary' : 'btn-outline' ?>" style="padding:0.5rem 1rem;font-size:0.84rem;">Semua</a>
                <a href="berita.php?kategori=Kegiatan#artikel-berita" class="btn <?= $kategoriFilter === 'Kegiatan' ? 'btn-primary' : 'btn-outline' ?>" style="padding:0.5rem 1rem;font-size:0.84rem;">Kegiatan</a>
                <a href="berita.php?kategori=Prestasi#artikel-berita" class="btn <?= $kategoriFilter === 'Prestasi' ? 'btn-primary' : 'btn-outline' ?>" style="padding:0.5rem 1rem;font-size:0.84rem;">Prestasi</a>
                <a href="berita.php?kategori=Informasi#artikel-berita" class="btn <?= $kategoriFilter === 'Informasi' ? 'btn-primary' : 'btn-outline' ?>" style="padding:0.5rem 1rem;font-size:0.84rem;">Informasi</a>
            </div>
        </div>

        <div class="grid-3">
            <?php foreach ($beritaList as $idx => $b): ?>
                <article class="teacher-card reveal reveal-up" data-delay="<?= ($idx % 3) * 100 ?>">
                    <div class="teacher-photo-wrap" style="height:220px;">
                        <img src="<?= e($b['gambar_utama']) ?>" alt="<?= e($b['judul']) ?>">
                        <span class="teacher-category-badge"><?= e($b['kategori']) ?></span>
                    </div>
                    <div class="teacher-body">
                        <div style="font-size:0.78rem;color:#64748B;margin-bottom:0.45rem;">
                            <i class="far fa-calendar-alt" style="color:#982323;"></i> <?= e(formatTanggalIndo($b['tanggal_kegiatan'])) ?>
                            &nbsp;•&nbsp; <i class="far fa-user"></i> <?= e($b['penulis']) ?>
                        </div>
                        <h3 class="teacher-name" style="font-size:1.1rem;margin-bottom:0.65rem;">
                            <a href="detail-berita.php?id=<?= (int)$b['id_berita'] ?>"><?= e($b['judul']) ?></a>
                        </h3>
                        <p style="font-size:0.88rem;color:#475569;margin-bottom:1.15rem;flex:1;">
                            <?= e($b['ringkasan']) ?>
                        </p>
                        <a href="detail-berita.php?id=<?= (int)$b['id_berita'] ?>" class="btn btn-primary" style="width:100%;font-size:0.84rem;">
                            Baca Artikel Lengkap <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
