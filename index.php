<?php
/**
 * INDEX.PHP — Halaman Beranda Publik (Tanpa Login - KNF-02 & C6 Butir 32)
 * Menampilkan Hero Promosi Sekolah, 4 Jurusan Unggulan, Pengumuman Akademik Berjadwal,
 * Cuplikan Dewan Guru, Fasilitas Galeri Virtual, Prestasi, & Berita Kegiatan.
 */
$PAGE_TITLE = 'Beranda Resmi';
require_once __DIR__ . '/includes/header.php';

// Ambil data dari MySQL
$jurusanList = [];
$pengumumanList = [];
$beritaList = [];
$guruHighlight = [];
$prestasiCount = 12;
$guruCount = 18;

if ($pdo) {
    $jurusanList = $pdo->query("SELECT * FROM jurusan ORDER BY id_jurusan ASC")->fetchAll();
    $pengumumanList = $pdo->query("
        SELECT * FROM pengumuman
        WHERE target_audiens = 'Publik'
          AND CURDATE() BETWEEN tanggal_mulai_tayang AND tanggal_akhir_tayang
        ORDER BY is_penting DESC, tanggal_mulai_tayang DESC
        LIMIT 3
    ")->fetchAll();
    $beritaList = $pdo->query("SELECT * FROM berita ORDER BY tanggal_kegiatan DESC, id_berita DESC LIMIT 3")->fetchAll();
    $guruHighlight = $pdo->query("SELECT * FROM guru ORDER BY urutan_tampil ASC LIMIT 4")->fetchAll();
    $guruCount = (int)$pdo->query("SELECT COUNT(*) FROM guru")->fetchColumn() ?: 18;
    $prestasiCount = (int)$pdo->query("SELECT COUNT(*) FROM prestasi")->fetchColumn() ?: 4;
}
$heroStyleAttr = '';
$modeLatar = $PROFIL_SEKOLAH['warna_latar_beranda'] ?? 'soft_yellow';
$fotoLatar = $PROFIL_SEKOLAH['foto_latar_belakang'] ?? 'assets/img/gedung-sekolah.jpg';
if ($modeLatar === 'putih_bersih') {
    $heroStyleAttr = 'background-color:#FFFFFF;';
} elseif ($modeLatar === 'tosca_lembut') {
    $heroStyleAttr = 'background-color:#FFFFFF;';
} elseif ($modeLatar === 'foto_gedung') {
    $heroStyleAttr = "background-image:url('" . e($fotoLatar) . "');background-size:cover;background-position:center;background-color:#F8FAFC;background-blend-mode:soft-light;";
}
?>

<!-- 1. HERO SECTION (60% Putih & Kuning Soft + 40% Biru Tosca & Merah Maroon) -->
<section class="hero-section" style="<?= $heroStyleAttr ?>">
    <div class="hero-floating-shape hero-shape-1" data-parallax="1.4"></div>
    <div class="hero-floating-shape hero-shape-2" data-parallax="-1.2"></div>

    <div class="container hero-grid">
        <div class="reveal reveal-left">
            <div class="hero-pill">
                <i class="fas fa-award"></i> TERAKREDITASI • NPSN <?= e($PROFIL_SEKOLAH['npsn']) ?> • KAB. MELAWI
            </div>
            <h1 class="hero-title">
                Selamat Datang di Portal Resmi SMK Bina Kusuma Nanga Pinoh
            </h1>

            <div class="hero-typewriter-box">
                <i class="fas fa-graduation-cap" style="color:#982323;font-size:1.2rem;"></i>
                <span id="heroTypewriter"><?= e($PROFIL_SEKOLAH['slogan']) ?></span>
                <span class="typewriter-cursor"></span>
            </div>

            <p class="hero-desc">
                <?= e($PROFIL_SEKOLAH['deskripsi_beranda']) ?>
            </p>

            <div class="hero-cta-group">
                <a href="jurusan.php" class="btn btn-crimson">
                    <i class="fas fa-compass"></i> Jelajahi 4 Jurusan Unggulan
                </a>
                <a href="berita.php" class="btn btn-primary">
                    <i class="fas fa-bullhorn"></i> Pengumuman & Jadwal Akademik
                </a>
                <a href="fasilitas.php" class="btn btn-soft-yellow">
                    <i class="fas fa-vr-cardboard"></i> Galeri Virtual Lab
                </a>
            </div>

            <!-- Animated Number Counters -->
            <div class="hero-stats-row">
                <div class="hero-stat-card">
                    <div class="hero-stat-num" data-counter="4">4</div>
                    <div class="hero-stat-label">Program Keahlian</div>
                </div>
                <div class="hero-stat-card">
                    <div class="hero-stat-num" data-counter="<?= $guruCount ?>"><?= $guruCount ?></div>
                    <div class="hero-stat-label">Guru & Tendik</div>
                </div>
                <div class="hero-stat-card">
                    <div class="hero-stat-num" data-counter="6">6</div>
                    <div class="hero-stat-label">Lab & Fasilitas</div>
                </div>
                <div class="hero-stat-card">
                    <div class="hero-stat-num" data-counter="<?= $prestasiCount ?>" data-suffix="+"><?= $prestasiCount ?>+</div>
                    <div class="hero-stat-label">Piala Kejuaraan</div>
                </div>
            </div>
        </div>

        <div class="hero-visual-wrap reveal reveal-right">
            <div class="hero-main-photo tilt-card" data-tilt>
                <img src="<?= e($PROFIL_SEKOLAH['foto_beranda']) ?>" alt="Tampilan Utama SMK Bina Kusuma Nanga Pinoh">
                <div class="hero-photo-caption">
                    <div style="font-weight:800;color:#FFFFFF;font-size:0.95rem;">
                        <i class="fas fa-map-pin" style="color:#FFFFFF;"></i> Jl. Pendidikan No. 103, Desa Paal, Kec. Nanga Pinoh
                    </div>
                    <div style="font-size:0.8rem;opacity:0.9;">Yayasan Pendidikan Bina Kusuma — Kabupaten Melawi, Kalimantan Barat</div>
                </div>
            </div>

            <div class="hero-floating-badge animate-float">
                <img src="<?= e($PROFIL_SEKOLAH['foto_kepala_sekolah']) ?>"
                     alt="<?= e($PROFIL_SEKOLAH['kepala_sekolah']) ?>"
                     style="width:48px;height:48px;border-radius:50%;object-fit:cover;object-position:top center;border:2.5px solid #E55640;background:#FFF3D6;flex-shrink:0;">
                <div>
                    <div style="font-size:0.74rem;font-weight:700;color:#64748B;">KEPALA SEKOLAH</div>
                    <div style="font-size:0.9rem;font-weight:800;color:#2B1111;"><?= e($PROFIL_SEKOLAH['kepala_sekolah']) ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. SHOWCASE 4 PROGRAM KEAHLIAN / JURUSAN (KNF-02: Langsung Terlihat Jelas di Beranda) -->
<section class="section-block section-bg-white" id="program-keahlian">
    <div class="container">
        <div class="section-header reveal reveal-up">
            <span class="section-tag"><i class="fas fa-star"></i> PROGRAM KEAHLIAN RESMI</span>
            <h2 class="section-title">4 Jurusan Unggulan SMK Bina Kusuma</h2>
            <p class="section-subtitle">
                Dirancang dengan porsi praktik laboratorium yang intensif agar lulusan siap bekerja, berwirausaha, maupun melanjutkan pendidikan tinggi. Klik kartu jurusan untuk melihat detail keunggulan.
            </p>
        </div>

        <div class="grid-4">
            <?php foreach ($jurusanList as $idx => $jur): ?>
                <?php
                $accentClass = 'accent-blue';
                if ($jur['warna_aksen'] === 'red') $accentClass = 'accent-red';
                if ($jur['warna_aksen'] === 'yellow') $accentClass = 'accent-yellow';
                ?>
                <div class="major-card <?= $accentClass ?> tilt-card reveal reveal-up" data-tilt data-delay="<?= $idx * 100 ?>">
                    <div>
                        <div class="major-icon-box">
                            <i class="fas <?= e($jur['ikon']) ?>"></i>
                        </div>
                        <span class="major-code-badge">KODE: <?= e($jur['kode_jurusan']) ?></span>
                        <h3 class="major-title"><?= e($jur['nama_jurusan']) ?></h3>
                        <p class="major-desc"><?= e(mb_strimwidth($jur['deskripsi'], 0, 130, '...')) ?></p>
                    </div>
                    <div>
                        <div style="font-size:0.78rem;color:#475569;background:#F8FAFC;padding:0.5rem 0.7rem;border-radius:8px;border:1px solid #E2E8F0;margin-bottom:0.9rem;">
                            <i class="fas fa-chalkboard-teacher" style="color:#982323;"></i> <strong>Koordinator:</strong> <?= e($jur['ketua_jurusan']) ?>
                        </div>
                        <div class="major-meta">
                            <span><i class="fas fa-check-circle" style="color:#982323;"></i> Program Terakreditasi</span>
                            <a href="jurusan.php#<?= e($jur['kode_jurusan']) ?>" data-track-jurusan="<?= (int)$jur['id_jurusan'] ?>" style="color:#982323;font-weight:800;">
                                Lihat Detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. PENGUMUMAN AKADEMIK BERJADWAL & LIVE COUNTDOWN (KF-06) -->
<section class="section-block section-bg-soft-yellow">
    <div class="container">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2.25rem;" class="reveal reveal-up">
            <div>
                <span class="section-tag tag-red"><i class="fas fa-bell"></i> PAPAN PENGUMUMAN TERPUSAT</span>
                <h2 class="section-title" style="margin-bottom:0.25rem;">Pengumuman Akademik & Jadwal Resmi</h2>
                <p style="color:#475569;font-size:0.95rem;">Dilengkapi batas tanggal tayang otomatis dan unduhan surat edaran/jadwal (PDF) bagi orang tua dan siswa.</p>
            </div>
            <a href="berita.php#papan-pengumuman" class="btn btn-primary">
                Lihat Semua Pengumuman <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid-3">
            <?php foreach ($pengumumanList as $idx => $p): ?>
                <div class="announcement-card reveal reveal-up" data-delay="<?= $idx * 100 ?>">
                    <div class="announcement-top">
                        <span class="major-code-badge" style="background:#FFF3D6;color:#982323;margin:0;">
                            <i class="fas fa-calendar-check"></i> <?= e($p['kategori_akademik']) ?>
                        </span>
                        <span class="countdown-box" data-countdown="<?= e($p['tanggal_akhir_tayang']) ?>">
                            <i class="fas fa-hourglass-half"></i> Berlaku s/d <?= e(formatTanggalIndo($p['tanggal_akhir_tayang'])) ?>
                        </span>
                    </div>
                    <h3 style="font-size:1.1rem;color:#2B1111;"><?= e($p['judul_pengumuman']) ?></h3>
                    <p style="font-size:0.88rem;color:#334155;flex:1;">
                        <?= e(mb_strimwidth($p['isi_pengumuman'], 0, 165, '...')) ?>
                    </p>
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.5rem;padding-top:0.75rem;border-top:1px dashed #E2E8F0;">
                        <span style="font-size:0.76rem;color:#64748B;">
                            Tayang: <?= e(formatTanggalIndo($p['tanggal_mulai_tayang'])) ?>
                        </span>
                        <?php if (!empty($p['file_lampiran'])): ?>
                            <a href="<?= e($p['file_lampiran']) ?>" download class="btn btn-crimson" style="padding:0.4rem 0.85rem;font-size:0.78rem;">
                                <i class="fas fa-file-pdf"></i> Unduh Lampiran
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. CUPLIKAN PIMPINAN & DEWAN GURU (KF-02: Tanpa NIP) -->
<section class="section-block section-bg-white">
    <div class="container">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2.5rem;" class="reveal reveal-up">
            <div>
                <span class="section-tag"><i class="fas fa-chalkboard-teacher"></i> TENAGA PENDIDIK BERDEDIKASI</span>
                <h2 class="section-title" style="margin-bottom:0.25rem;">Pimpinan & Dewan Guru SMK Bina Kusuma</h2>
                <p style="color:#475569;font-size:0.95rem;">Kenali 18 Guru dan Tenaga Kependidikan yang membimbing siswa dengan sepenuh hati.</p>
            </div>
            <a href="guru.php" class="btn btn-crimson">
                Lihat Seluruh 18 Guru <i class="fas fa-users"></i>
            </a>
        </div>

        <div class="grid-4">
            <?php foreach ($guruHighlight as $idx => $g): ?>
                <div class="teacher-card reveal reveal-up" data-delay="<?= $idx * 100 ?>">
                    <div class="teacher-photo-wrap">
                        <img src="<?= e($g['foto']) ?>" alt="<?= e($g['nama_guru']) ?>">
                        <span class="teacher-category-badge"><?= e($g['kategori']) ?></span>
                        <?php if (!empty($g['foto_poster'])): ?>
                            <button type="button" class="teacher-poster-btn"
                                    data-lightbox="<?= e($g['foto_poster']) ?>"
                                    data-title="<?= e($g['nama_guru']) ?> — <?= e($g['jabatan']) ?>"
                                    data-desc="Mata Pelajaran: <?= e($g['mata_pelajaran']) ?>"
                                    title="Lihat Poster Resmi Guru">
                                <i class="fas fa-expand-alt"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="teacher-body">
                        <h3 class="teacher-name"><?= e($g['nama_guru']) ?></h3>
                        <div class="teacher-role"><?= e($g['jabatan']) ?></div>
                        <div class="teacher-subject">
                            <i class="fas fa-book-open"></i>
                            <span><?= e($g['mata_pelajaran']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 5. BERITA & ARTIKEL KEGIATAN TERBARU (KF-05) -->
<section class="section-block section-bg-soft-yellow">
    <div class="container">
        <div class="section-header reveal reveal-up">
            <span class="section-tag"><i class="fas fa-newspaper"></i> KABAR SEKOLAH</span>
            <h2 class="section-title">Berita Kegiatan & Informasi Terbaru</h2>
            <p class="section-subtitle">Dokumentasi kegiatan rutin siswa dan guru SMK Bina Kusuma Nanga Pinoh setiap bulannya.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($beritaList as $idx => $b): ?>
                <article class="teacher-card reveal reveal-up" data-delay="<?= $idx * 100 ?>">
                    <div class="teacher-photo-wrap" style="height:210px;">
                        <img src="<?= e($b['gambar_utama']) ?>" alt="<?= e($b['judul']) ?>">
                        <span class="teacher-category-badge"><?= e($b['kategori']) ?></span>
                    </div>
                    <div class="teacher-body">
                        <div style="font-size:0.78rem;color:#64748B;margin-bottom:0.4rem;">
                            <i class="far fa-calendar-alt" style="color:#982323;"></i> <?= e(formatTanggalIndo($b['tanggal_kegiatan'])) ?>
                        </div>
                        <h3 class="teacher-name" style="font-size:1.08rem;margin-bottom:0.6rem;">
                            <a href="detail-berita.php?id=<?= (int)$b['id_berita'] ?>"><?= e($b['judul']) ?></a>
                        </h3>
                        <p style="font-size:0.88rem;color:#475569;margin-bottom:1rem;flex:1;">
                            <?= e(mb_strimwidth($b['ringkasan'], 0, 130, '...')) ?>
                        </p>
                        <a href="detail-berita.php?id=<?= (int)$b['id_berita'] ?>" class="btn btn-outline" style="width:100%;font-size:0.84rem;">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. CTA BANNER QR CODE & LOKASI SEKOLAH -->
<section class="section-block section-bg-white">
    <div class="container">
        <div style="background:#982323;border-radius:24px;padding:3rem 2.5rem;color:#FFFFFF;border:4px solid #E2E8F0;display:grid;grid-template-columns:1.3fr 0.7fr;gap:2rem;align-items:center;" class="reveal reveal-zoom">
            <div>
                <span class="ticker-badge" style="margin-bottom:1rem;"><i class="fas fa-qrcode"></i> AKSES MUDAH DARI MANA SAJA</span>
                <h2 style="color:#FFFFFF;font-size:clamp(1.5rem,2.6vw,2.1rem);margin-bottom:0.85rem;">
                    Tinggal Jauh di Luar Nanga Pinoh? Gunakan Chatbot AI atau Scan QR Code Resmi Kami!
                </h2>
                <p style="color:#E2E8F0;font-size:0.95rem;margin-bottom:1.5rem;">
                    Orang tua dan calon siswa dari Kecamatan Serawai, Ambalau, maupun Kalimantan Tengah dapat langsung berkonsultasi mengenai keunggulan jurusan melalui <strong>Chatbot AI</strong> di pojok kanan bawah atau mengunduh QR Code resmi sekolah.
                </p>
                <div style="display:flex;flex-wrap:wrap;gap:0.85rem;">
                    <a href="kontak.php" class="btn btn-soft-yellow">
                        <i class="fas fa-map-marked-alt"></i> Lihat Peta Lokasi & QR Code
                    </a>
                    <a href="login.php" class="btn btn-crimson">
                        <i class="fas fa-id-card"></i> Portal Login Siswa & Admin
                    </a>
                </div>
            </div>
            <div style="text-align:center;">
                <img src="assets/img/slogan-banner.jpg" alt="Slogan SMK Bina Kusuma" style="border-radius:16px;border:3px solid #FFF3D6;max-height:220px;margin:0 auto;box-shadow:0 15px 35px rgba(0,0,0,0.35);">
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
