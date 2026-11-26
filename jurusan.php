<?php
/**
 * JURUSAN.PHP — Halaman 4 Program Keahlian (KF-03 & KF-08)
 * Menampilkan rincian TKJ, Asisten Keperawatan, Manajemen Perkantoran, dan Akuntansi.
 * TANPA NOMINAL SPP (KNF-05) & dilengkapi Tracker Peminatan Jurusan untuk evaluasi promosi.
 */
$PAGE_TITLE = '4 Program Keahlian (Jurusan)';
require_once __DIR__ . '/includes/header.php';

// Jika pengunjung datang lewat parameter ?kode=TKJ dll, catat minat jurusannya
$kodePilih = strtoupper(trim($_GET['kode'] ?? ''));
$jurusanList = [];

if ($pdo) {
    $jurusanList = $pdo->query("SELECT * FROM jurusan ORDER BY id_jurusan ASC")->fetchAll();
    if ($kodePilih !== '') {
        foreach ($jurusanList as $j) {
            if (strtoupper($j['kode_jurusan']) === $kodePilih) {
                catatKunjungan($pdo, 'jurusan.php', (int)$j['id_jurusan']);
                break;
            }
        }
    }
}
?>

<!-- PAGE HERO BANNER -->
<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <span>Program Keahlian (Jurusan)</span>
        </div>
        <h1 class="section-title" style="text-align:left;margin-bottom:0.5rem;">4 Program Keahlian Unggulan SMK Bina Kusuma</h1>
        <p style="color:#475569;max-width:780px;">
            Informasi lengkap kompetensi, keunggulan laboratorium, dan prospek karir bagi calon siswa maupun orang tua dari Nanga Pinoh, Serawai, Ambalau, dan Kalimantan Tengah.
        </p>
    </div>
</section>

<!-- DAFTAR LENGKAP 4 JURUSAN -->
<section class="section-block section-bg-white">
    <div class="container">
        <div style="display:flex;flex-wrap:wrap;gap:0.75rem;justify-content:center;margin-bottom:3rem;" class="reveal reveal-up">
            <?php foreach ($jurusanList as $j): ?>
                <a href="#<?= e($j['kode_jurusan']) ?>"
                   data-track-jurusan="<?= (int)$j['id_jurusan'] ?>"
                   class="btn <?= $j['warna_aksen'] === 'red' ? 'btn-crimson' : 'btn-primary' ?>">
                    <i class="fas <?= e($j['ikon']) ?>"></i> <?= e($j['nama_jurusan']) ?> (<?= e($j['kode_jurusan']) ?>)
                </a>
            <?php endforeach; ?>
        </div>

        <div style="display:flex;flex-direction:column;gap:3rem;">
            <?php foreach ($jurusanList as $idx => $j): ?>
                <div id="<?= e($j['kode_jurusan']) ?>"
                     class="major-card <?= $j['warna_aksen'] === 'red' ? 'accent-red' : 'accent-blue' ?> reveal reveal-up"
                     style="padding:2.25rem;"
                     data-track-jurusan="<?= (int)$j['id_jurusan'] ?>">
                    <div class="grid-2" style="align-items:center;">
                        <div>
                            <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1rem;">
                                <div class="major-icon-box" style="margin:0;">
                                    <i class="fas <?= e($j['ikon']) ?>"></i>
                                </div>
                                <div>
                                    <span class="major-code-badge">PROGRAM KEAHLIAN #<?= $idx + 1 ?> • KODE: <?= e($j['kode_jurusan']) ?></span>
                                    <h2 style="font-size:1.65rem;color:#2B1111;"><?= e($j['nama_jurusan']) ?></h2>
                                </div>
                            </div>

                            <p style="font-size:0.98rem;color:#334155;margin-bottom:1.25rem;text-align:justify;">
                                <?= e($j['deskripsi']) ?>
                            </p>

                            <div style="background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:14px;padding:1.15rem;margin-bottom:1.15rem;">
                                <h4 style="color:#982323;font-size:0.92rem;margin-bottom:0.5rem;">
                                    <i class="fas fa-check-circle"></i> Keunggulan Program Keahlian <?= e($j['kode_jurusan']) ?>:
                                </h4>
                                <div style="font-size:0.88rem;color:#1E293B;line-height:1.7;">
                                    <?= nl2br(e($j['keunggulan'])) ?>
                                </div>
                            </div>

                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.85rem;">
                                <div style="background:#FFF3D6;border:1px solid #FFF3D6;padding:0.85rem;border-radius:12px;">
                                    <div style="font-size:0.73rem;font-weight:800;color:#982323;">SARANA PRAKTIK UTAMA</div>
                                    <div style="font-size:0.86rem;font-weight:700;color:#2B1111;"><?= e($j['fasilitas_praktik']) ?></div>
                                </div>
                                <div style="background:#FFF3D6;border:1px solid #CBD5E1;padding:0.85rem;border-radius:12px;">
                                    <div style="font-size:0.73rem;font-weight:800;color:#982323;">KOORDINATOR PRODUKTIF</div>
                                    <div style="font-size:0.86rem;font-weight:700;color:#2B1111;"><?= e($j['ketua_jurusan']) ?></div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div style="border-radius:18px;overflow:hidden;border:4px solid #E2E8F0;box-shadow:var(--shadow-md);margin-bottom:1.15rem;">
                                <img src="<?= e($j['foto_sampul']) ?>" alt="<?= e($j['nama_jurusan']) ?>" style="width:100%;height:280px;object-fit:cover;object-position:top center;">
                            </div>

                            <div style="background:#FFFFFF;border:1.5px solid #E2E8F0;border-radius:14px;padding:1.1rem;">
                                <h4 style="font-size:0.9rem;color:#982323;margin-bottom:0.4rem;">
                                    <i class="fas fa-briefcase"></i> Prospek Karir & Lulusan:
                                </h4>
                                <p style="font-size:0.86rem;color:#475569;margin-bottom:0.85rem;">
                                    <?= e($j['prospek_kerja']) ?>
                                </p>
                                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.5rem;">
                                    <span style="font-size:0.8rem;font-weight:700;color:#982323;">
                                        <i class="fas fa-certificate" style="color:#982323;"></i> Kurikulum Resmi SMK Bina Kusuma
                                    </span>
                                    <a href="kontak.php" class="btn btn-soft-yellow" style="padding:0.45rem 0.95rem;font-size:0.8rem;">
                                        <i class="fas fa-phone-alt"></i> Konsultasi Pendaftaran
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
