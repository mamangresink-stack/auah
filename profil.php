<?php
/**
 * PROFIL.PHP — Halaman Profil Sekolah (KF-01)
 * Memuat Sejarah Sekolah (Verifikasi Ketua Yayasan Ibu Maria Saliman),
 * Visi & Misi Terbaru (Oktober 2026), Sambutan Kepala Sekolah,
 * serta Bagan Struktur Organisasi Interaktif (Kepsek -> Wakasek -> Kajur).
 */
$PAGE_TITLE = 'Profil, Visi-Misi & Struktur Organisasi';
require_once __DIR__ . '/includes/header.php';

$strukturYayasan = [];
$strukturKepsek = [];
$strukturWakasek = [];
$strukturKajur = [];

if ($pdo) {
    $rows = $pdo->query("SELECT * FROM struktur_organisasi ORDER BY urutan ASC")->fetchAll();
    foreach ($rows as $r) {
        if ($r['level_hierarki'] === 'yayasan') $strukturYayasan[] = $r;
        elseif ($r['level_hierarki'] === 'kepsek') $strukturKepsek[] = $r;
        elseif ($r['level_hierarki'] === 'wakasek') $strukturWakasek[] = $r;
        elseif ($r['level_hierarki'] === 'kajur') $strukturKajur[] = $r;
    }
}
?>

<!-- PAGE HERO BANNER -->
<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <span>Profil Sekolah</span>
        </div>
        <h1 class="section-title" style="text-align:left;margin-bottom:0.5rem;">Profil Resmi SMK Bina Kusuma Nanga Pinoh</h1>
        <p style="color:#475569;max-width:750px;">
            Mengenal sejarah berdirinya sekolah, Visi & Misi terbaru yang ditetapkan per Oktober 2026, serta tata kelola Struktur Organisasi hingga tingkat Ketua Jurusan.
        </p>
    </div>
</section>

<!-- 1. IDENTITAS & SEJARAH SEKOLAH (C2 Butir 7) -->
<section class="section-block section-bg-white">
    <div class="container">
        <div class="grid-2" style="align-items:center;">
            <div class="reveal reveal-left">
                <span class="section-tag"><i class="fas fa-landmark"></i> SEJARAH & IDENTITAS RESMI</span>
                <h2 class="section-title" style="text-align:left;">Sejarah Singkat & Dedikasi Yayasan Pendidikan Bina Kusuma</h2>
                <p style="margin-bottom:1.15rem;text-align:justify;">
                    <?= nl2br(e($PROFIL_SEKOLAH['sejarah'])) ?>
                </p>

                <div style="background:#F8FAFC;border:2px solid #E2E8F0;border-radius:16px;padding:1.25rem;display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <div style="font-size:0.75rem;font-weight:700;color:#64748B;">NAMA SEKOLAH & NPSN</div>
                        <div style="font-weight:800;color:#982323;"><?= e($PROFIL_SEKOLAH['nama_sekolah']) ?> (<?= e($PROFIL_SEKOLAH['npsn']) ?>)</div>
                    </div>
                    <div>
                        <div style="font-size:0.75rem;font-weight:700;color:#64748B;">NAUNGAN YAYASAN</div>
                        <div style="font-weight:800;color:#982323;"><?= e($PROFIL_SEKOLAH['yayasan']) ?></div>
                    </div>
                    <div>
                        <div style="font-size:0.75rem;font-weight:700;color:#64748B;">KETUA YAYASAN (VERIFIKATOR SEJARAH)</div>
                        <div style="font-weight:800;color:#2B1111;"><?= e($PROFIL_SEKOLAH['ketua_yayasan']) ?></div>
                    </div>
                    <div>
                        <div style="font-size:0.75rem;font-weight:700;color:#64748B;">KEPALA SEKOLAH</div>
                        <div style="font-weight:800;color:#2B1111;"><?= e($PROFIL_SEKOLAH['kepala_sekolah']) ?></div>
                    </div>
                </div>
            </div>

            <div class="reveal reveal-right">
                <div style="border-radius:20px;overflow:hidden;border:4px solid #E2E8F0;box-shadow:var(--shadow-lg);">
                    <img src="assets/img/dewan-guru-banner.jpg" alt="Keluarga Besar Guru SMK Bina Kusuma" style="width:100%;object-fit:cover;">
                    <div style="background:#982323;color:#FFFFFF;padding:1rem 1.25rem;font-size:0.88rem;font-weight:600;">
                        <i class="fas fa-users" style="color:#FFFFFF;"></i> Keluarga Besar Dewan Guru & Tenaga Kependidikan SMK Bina Kusuma Nanga Pinoh
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. VISI & MISI TERBARU (OKTOBER 2026 - C2 Butir 8) -->
<section class="section-block section-bg-soft-yellow" id="visi-misi">
    <div class="container">
        <div class="section-header reveal reveal-up">
            <span class="section-tag tag-red"><i class="fas fa-bullseye"></i> BERLAKU EFEKTIF OKTOBER 2026</span>
            <h2 class="section-title">Visi, Misi & Slogan Resmi Sekolah</h2>
            <p class="section-subtitle">"<?= e($PROFIL_SEKOLAH['slogan']) ?>"</p>
        </div>

        <div class="grid-2">
            <div class="major-card accent-blue reveal reveal-left" style="padding:2rem;">
                <div>
                    <div class="major-icon-box">
                        <i class="fas fa-eye"></i>
                    </div>
                    <span class="major-code-badge">VISI SEKOLAH (OKTOBER 2026)</span>
                    <h3 class="major-title" style="font-size:1.4rem;">Visi SMK Bina Kusuma</h3>
                    <p style="font-size:1.08rem;font-weight:600;color:#982323;background:#F8FAFC;padding:1.25rem;border-radius:14px;border:1.5px solid #E2E8F0;line-height:1.6;">
                        "<?= e($PROFIL_SEKOLAH['visi']) ?>"
                    </p>
                </div>
            </div>

            <div class="major-card accent-red reveal reveal-right" style="padding:2rem;">
                <div>
                    <div class="major-icon-box">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <span class="major-code-badge">MISI PENYELENGGARAAN PENDIDIKAN</span>
                    <h3 class="major-title" style="font-size:1.4rem;">Misi SMK Bina Kusuma</h3>
                    <div style="font-size:0.95rem;color:#334155;line-height:1.75;">
                        <?= nl2br(e($PROFIL_SEKOLAH['misi'])) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. BAGAN STRUKTUR ORGANISASI INTERAKTIF (C2 Butir 9: Kepsek s/d Kajur) -->
<section class="section-block section-bg-white" id="struktur-organisasi">
    <div class="container">
        <div class="section-header reveal reveal-up">
            <span class="section-tag"><i class="fas fa-sitemap"></i> TATA KELOLA SEKOLAH</span>
            <h2 class="section-title">Bagan Struktur Organisasi Interaktif</h2>
            <p class="section-subtitle">
                Struktur kepemimpinan dari Yayasan, Kepala Sekolah, Wakil Kepala Sekolah & Bendahara, hingga Ketua Program Keahlian (Kajur). <strong>Klik salah satu kartu pejabat</strong> untuk melihat rincian tugas pokoknya.
            </p>
        </div>

        <!-- Kotak Detail Tugas Pejabat Saat Diklik -->
        <div id="orgDetailInfoBox" class="reveal reveal-up" style="max-width:780px;margin:0 auto 2rem;background:#FFF3D6;border:2px solid #FCAE35;border-left:6px solid #E55640;border-radius:16px;padding:1.15rem 1.5rem;box-shadow:var(--shadow-sm);">
            <div style="display:flex;align-items:center;gap:1rem;">
                <div style="background:#982323;color:#FFFFFF;width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div>
                    <h4 style="color:#2B1111;margin-bottom:0.15rem;">Bagan Organisasi Interaktif</h4>
                    <p style="font-size:0.88rem;color:#4A2C2A;margin:0;">Klik pada salah satu kartu pejabat di bawah ini untuk menampilkan deskripsi tugas dan tanggung jawab strukturalnya.</p>
                </div>
            </div>
        </div>

        <div class="org-tree-container">
            <!-- Level 1: Yayasan -->
            <?php if (!empty($strukturYayasan)): ?>
                <div class="org-level-row">
                    <?php foreach ($strukturYayasan as $node): ?>
                        <div class="org-node-card reveal reveal-zoom"
                             data-nama="<?= e($node['nama_pejabat']) ?>"
                             data-jabatan="<?= e($node['jabatan']) ?>"
                             data-tugas="<?= e($node['tugas_pokok']) ?>">
                            <img src="<?= e($node['foto']) ?>" alt="<?= e($node['nama_pejabat']) ?>" class="org-node-avatar">
                            <div style="font-size:0.72rem;font-weight:800;color:#982323;text-transform:uppercase;">PEMBINA / YAYASAN</div>
                            <h4 style="font-size:0.98rem;color:#2B1111;margin:0.2rem 0;"><?= e($node['nama_pejabat']) ?></h4>
                            <div style="font-size:0.8rem;color:#475569;font-weight:600;"><?= e($node['jabatan']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="org-connector-line"></div>
            <?php endif; ?>

            <!-- Level 2: Kepala Sekolah -->
            <?php if (!empty($strukturKepsek)): ?>
                <div class="org-level-row">
                    <?php foreach ($strukturKepsek as $node): ?>
                        <div class="org-node-card level-kepsek active-node reveal reveal-zoom"
                             data-nama="<?= e($node['nama_pejabat']) ?>"
                             data-jabatan="<?= e($node['jabatan']) ?>"
                             data-tugas="<?= e($node['tugas_pokok']) ?>">
                            <img src="<?= e($node['foto']) ?>" alt="<?= e($node['nama_pejabat']) ?>" class="org-node-avatar">
                            <div style="font-size:0.74rem;font-weight:800;color:#982323;text-transform:uppercase;">PIMPINAN UTAMA</div>
                            <h4 style="font-size:1.08rem;color:#982323;margin:0.2rem 0;"><?= e($node['nama_pejabat']) ?></h4>
                            <div style="font-size:0.84rem;color:#2B1111;font-weight:700;"><?= e($node['jabatan']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="org-connector-line"></div>
            <?php endif; ?>

            <!-- Level 3: Wakasek & Bendahara -->
            <?php if (!empty($strukturWakasek)): ?>
                <div class="org-level-row">
                    <?php foreach ($strukturWakasek as $node): ?>
                        <div class="org-node-card reveal reveal-up"
                             data-nama="<?= e($node['nama_pejabat']) ?>"
                             data-jabatan="<?= e($node['jabatan']) ?>"
                             data-tugas="<?= e($node['tugas_pokok']) ?>">
                            <img src="<?= e($node['foto']) ?>" alt="<?= e($node['nama_pejabat']) ?>" class="org-node-avatar">
                            <div style="font-size:0.72rem;font-weight:800;color:#982323;text-transform:uppercase;">WAKASEK & ADMINISTRASI</div>
                            <h4 style="font-size:0.96rem;color:#2B1111;margin:0.2rem 0;"><?= e($node['nama_pejabat']) ?></h4>
                            <div style="font-size:0.8rem;color:#982323;font-weight:700;"><?= e($node['jabatan']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="org-connector-line"></div>
            <?php endif; ?>

            <!-- Level 4: Ketua Program Keahlian (Kajur 4 Jurusan) -->
            <?php if (!empty($strukturKajur)): ?>
                <div class="org-level-row">
                    <?php foreach ($strukturKajur as $node): ?>
                        <div class="org-node-card reveal reveal-up"
                             data-nama="<?= e($node['nama_pejabat']) ?>"
                             data-jabatan="<?= e($node['jabatan']) ?>"
                             data-tugas="<?= e($node['tugas_pokok']) ?>">
                            <img src="<?= e($node['foto']) ?>" alt="<?= e($node['nama_pejabat']) ?>" class="org-node-avatar">
                            <div style="font-size:0.72rem;font-weight:800;color:#982323;text-transform:uppercase;">KETUA JURUSAN (KAJUR)</div>
                            <h4 style="font-size:0.95rem;color:#2B1111;margin:0.2rem 0;"><?= e($node['nama_pejabat']) ?></h4>
                            <div style="font-size:0.79rem;color:#982323;font-weight:700;"><?= e($node['jabatan']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
