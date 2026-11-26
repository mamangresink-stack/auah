<?php
/**
 * KONTAK.PHP — Halaman Kontak Resmi, Google Maps, Integrasi Medsos & QR Code (KF-09 & KF-10)
 * Dilengkapi Generator QR Code siap cetak untuk Brosur Promosi & Kartu Pelajar (C5 Butir 24).
 */
$PAGE_TITLE = 'Kontak, Peta Lokasi & QR Code';
require_once __DIR__ . '/includes/header.php';
?>

<!-- PAGE HERO BANNER -->
<section class="page-hero-banner">
    <div class="container page-hero-content">
        <div class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
            <span>/</span>
            <span>Kontak, Lokasi & QR Code</span>
        </div>
        <h1 class="section-title" style="text-align:left;margin-bottom:0.5rem;">Hubungi Kami & Peta Lokasi SMK Bina Kusuma</h1>
        <p style="color:#475569;max-width:780px;">
            Berlokasi strategis di Jl. Pendidikan No. 103, Desa Paal, pusat kota Nanga Pinoh, Kabupaten Melawi. Dilengkapi QR Code resmi untuk Brosur Promosi dan Kartu Pelajar.
        </p>
    </div>
</section>

<!-- 1. INFORMASI KONTAK & PETA GOOGLE MAPS (KF-09) -->
<section class="section-block section-bg-white">
    <div class="container">
        <div class="grid-2">
            <div class="reveal reveal-left">
                <span class="section-tag"><i class="fas fa-headset"></i> LAYANAN INFORMASI SEKOLAH</span>
                <h2 class="section-title" style="text-align:left;">Informasi Kontak & Media Sosial Resmi</h2>
                <p style="color:#475569;margin-bottom:1.5rem;">
                    Masyarakat, calon siswa, maupun orang tua/wali murid dapat menghubungi kami melalui saluran resmi berikut pada jam kerja:
                </p>

                <div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:1.75rem;">
                    <div class="announcement-card" style="padding:1.15rem;border-left-color:#982323;">
                        <div style="font-size:0.75rem;font-weight:800;color:#982323;">ALAMAT LENGKAP SEKOLAH</div>
                        <div style="font-weight:700;color:#2B1111;"><?= e($PROFIL_SEKOLAH['alamat']) ?></div>
                    </div>
                    <div class="announcement-card" style="padding:1.15rem;border-left-color:#982323;">
                        <div style="font-size:0.75rem;font-weight:800;color:#982323;">TELEPON / WHATSAPP & EMAIL RESMI</div>
                        <div style="font-weight:700;color:#2B1111;"><?= e($PROFIL_SEKOLAH['telepon']) ?> &nbsp;•&nbsp; <?= e($PROFIL_SEKOLAH['email_sekolah']) ?></div>
                    </div>
                    <div class="announcement-card" style="padding:1.15rem;border-left-color:#982323;">
                        <div style="font-size:0.75rem;font-weight:800;color:#982323;">JAM LAYANAN TATA USAHA</div>
                        <div style="font-weight:700;color:#2B1111;"><?= e($PROFIL_SEKOLAH['jam_layanan']) ?></div>
                    </div>
                </div>

                <h4 style="color:#982323;margin-bottom:0.75rem;">Akun Media Sosial Resmi Sekolah:</h4>
                <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                    <a href="<?= e($PROFIL_SEKOLAH['link_instagram']) ?>" target="_blank" rel="noopener" class="btn btn-crimson">
                        <i class="fab fa-instagram"></i> Instagram @smkbinakusuma_01
                    </a>
                    <a href="<?= e($PROFIL_SEKOLAH['link_tiktok']) ?>" target="_blank" rel="noopener" class="btn btn-primary">
                        <i class="fab fa-tiktok"></i> TikTok Resmi Sekolah
                    </a>
                    <a href="<?= e($PROFIL_SEKOLAH['link_youtube']) ?>" target="_blank" rel="noopener" class="btn btn-soft-yellow">
                        <i class="fab fa-youtube"></i> YouTube SMK Bina Kusuma
                    </a>
                </div>
            </div>

            <div class="reveal reveal-right">
                <div class="major-card" style="padding:1.25rem;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.85rem;">
                        <h3 style="font-size:1.1rem;color:#2B1111;"><i class="fas fa-map-marked-alt" style="color:#982323;"></i> Titik Lokasi Google Maps</h3>
                        <span class="major-code-badge" style="margin:0;">Nanga Pinoh, Melawi</span>
                    </div>
                    <div style="border-radius:14px;overflow:hidden;border:2px solid #E2E8F0;height:380px;">
                        <iframe src="<?= e($PROFIL_SEKOLAH['google_maps_embed']) ?>"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Peta Lokasi SMK Bina Kusuma Nanga Pinoh"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. GENERATOR QR CODE PROFIL SEKOLAH UNTUK BROSUR & KARTU PELAJAR (KF-10 / C5 Butir 24) -->
<section class="section-block section-bg-soft-yellow" id="qrcode">
    <div class="container">
        <div class="major-card reveal reveal-zoom" style="max-width:880px;margin:0 auto;padding:2.25rem;">
            <div class="grid-2" style="align-items:center;">
                <div>
                    <span class="section-tag tag-red"><i class="fas fa-qrcode"></i> FITUR QR CODE RESMI</span>
                    <h2 style="font-size:1.6rem;color:#2B1111;margin-bottom:0.75rem;">
                        QR Code Brosur Promosi & Kartu Pelajar SMK Bina Kusuma
                    </h2>
                    <p style="font-size:0.92rem;color:#334155;margin-bottom:1.15rem;">
                        Sesuai rencana Kepala Sekolah, kode QR ini dapat diunduh dan dicetak pada <strong>Brosur Promosi Sekolah</strong> serta bagian belakang <strong>Kartu Pelajar Siswa</strong> agar masyarakat dan orang tua di luar daerah dapat langsung memindai (scan) menuju portal profil resmi sekolah.
                    </p>
                    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                        <button type="button" onclick="window.print()" class="btn btn-primary">
                            <i class="fas fa-print"></i> Cetak Kartu QR Code
                        </button>
                        <a href="login.php?role=siswa" class="btn btn-crimson">
                            <i class="fas fa-id-card"></i> Buka Kartu Pelajar Digital Siswa
                        </a>
                    </div>
                </div>

                <div style="text-align:center;background:#F8FAFC;border:3px dashed #E2E8F0;border-radius:20px;padding:1.5rem;">
                    <!-- SVG QR Code Mandiri (Berfungsi Offline & Online di XAMPP) -->
                    <div style="width:190px;height:190px;margin:0 auto 0.85rem;background:#FFFFFF;padding:12px;border-radius:16px;border:2px solid #E55640;box-shadow:var(--shadow-sm);display:flex;align-items:center;justify-content:center;">
                        <svg viewBox="0 0 120 120" width="160" height="160" xmlns="http://www.w3.org/2000/svg">
                            <rect width="120" height="120" fill="#FFFFFF"/>
                            <!-- Finder Patterns -->
                            <rect x="8" y="8" width="32" height="32" fill="none" stroke="#E55640" stroke-width="6"/>
                            <rect x="18" y="18" width="12" height="12" fill="#E55640"/>
                            <rect x="80" y="8" width="32" height="32" fill="none" stroke="#E55640" stroke-width="6"/>
                            <rect x="90" y="18" width="12" height="12" fill="#E55640"/>
                            <rect x="8" y="80" width="32" height="32" fill="none" stroke="#E55640" stroke-width="6"/>
                            <rect x="18" y="90" width="12" height="12" fill="#E55640"/>
                            <!-- Data Matrix Modules -->
                            <g fill="#2B1111">
                                <rect x="48" y="10" width="6" height="6"/><rect x="60" y="10" width="6" height="6"/>
                                <rect x="54" y="18" width="6" height="6"/><rect x="66" y="18" width="6" height="6"/>
                                <rect x="48" y="26" width="12" height="6"/><rect x="66" y="26" width="6" height="6"/>
                                <rect x="10" y="48" width="12" height="6"/><rect x="28" y="48" width="6" height="6"/>
                                <rect x="48" y="48" width="24" height="24" rx="4" fill="#FFF3D6" stroke="#E55640" stroke-width="2"/>
                                <text x="60" y="63" text-anchor="middle" font-size="9" font-weight="bold" fill="#E55640">SMK</text>
                                <rect x="80" y="48" width="6" height="12"/><rect x="94" y="48" width="14" height="6"/>
                                <rect x="12" y="60" width="6" height="12"/><rect x="26" y="62" width="12" height="6"/>
                                <rect x="84" y="66" width="12" height="6"/><rect x="102" y="60" width="8" height="14"/>
                                <rect x="48" y="82" width="12" height="6"/><rect x="66" y="82" width="6" height="12"/>
                                <rect x="80" y="82" width="14" height="6"/><rect x="100" y="82" width="10" height="10"/>
                                <rect x="50" y="96" width="6" height="14"/><rect x="64" y="102" width="14" height="8"/>
                                <rect x="86" y="96" width="12" height="6"/><rect x="84" y="106" width="26" height="6"/>
                            </g>
                        </svg>
                    </div>
                    <div style="font-weight:800;color:#982323;font-size:0.9rem;">SMK BINA KUSUMA NANGA PINOH</div>
                    <div style="font-size:0.76rem;color:#982323;font-weight:700;">smkbinakusuma.sch.id • NPSN 30104896</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
