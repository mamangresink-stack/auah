# Sistem Informasi Profil Sekolah — SMK Bina Kusuma Nanga Pinoh
**NPSN:** `30104896` | **Sekolah Mitra:** SMK Bina Kusuma Nanga Pinoh (Yayasan Pendidikan Bina Kusuma)  
**Tim Pengembang:** Kelompok 2 — MK Rekayasa Perangkat Lunak (STKIP Persada Khatulistiwa)

---

## 1. Cara Menjalankan di XAMPP
1. Pastikan **Apache** dan **MySQL** sudah di-*Start* pada **XAMPP Control Panel**.
2. Jalankan file **`deploy_ke_xampp.bat`** (klik 2x) untuk menyalin proyek ini secara otomatis ke `C:\xampp\htdocs\smk-binakusuma\`.
3. Buka browser dan akses:
   - **Beranda Publik:** `http://localhost/smk-binakusuma/`
   - **Halaman Login (Background Gedung Sekolah):** `http://localhost/smk-binakusuma/login.php`
   - *(Catatan: File `config/database.php` sudah dilengkapi **Auto-Installer** — saat pertama kali halaman dibuka, database `db_smk_binakusuma` beserta seluruh 12 tabel, 18 data guru resmi, 4 jurusan, dan pengumuman akan otomatis ter-import ke MySQL XAMPP tanpa perlu import manual. File SQL murni juga tersedia di `database/db_smk_binakusuma.sql` jika ingin di-import manual lewat phpMyAdmin).*

---

## 2. Akun Login Default (Bcrypt Encrypted)

| Role Aktor | Email Login | Password | Halaman Tujuan |
| :--- | :--- | :--- | :--- |
| **Admin Utama** *(Kepala Sekolah / Operator)* | `admin@smkbinakusuma.sch.id` | `admin123` | `admin/dashboard.php` |
| **Siswa Terdaftar** *(Portal Internal Siswa)* | `siswa@smkbinakusuma.sch.id` | `siswa123` | `siswa/dashboard.php` |

---

## 3. Daftar Halaman Terpisah (Multi-Page Architecture)

### A. Zona Publik (Tanpa Login — 10 File)
* `index.php` — Beranda Utama, Hero Typewriter, 4 Jurusan, Pengumuman Aktif, Cuplikan Guru & Berita
* `profil.php` — Sejarah Sekolah (Verifikasi Yayasan), Visi-Misi Terbaru (Oktober 2026) & Bagan Struktur Organisasi Interaktif
* `jurusan.php` — Detail 4 Program Keahlian (**TKJ, Asisten Keperawatan, Manajemen Perkantoran, Akuntansi**) + Tracker Peminatan
* `guru.php` — Direktori Resmi **18 Guru & Tenaga Kependidikan** (Tanpa NIP) + Live Search, Filter & Poster Lightbox
* `fasilitas.php` — Fasilitas Sekolah & Tur Galeri Virtual (Lab Keperawatan, Lab Komputer, Perpustakaan, Ruang Guru, Lapangan)
* `prestasi.php` — Etalase Digital Piala Kejuaraan Siswa & Sekolah
* `berita.php` & `detail-berita.php` — Artikel Kegiatan Bulanan & Papan Pengumuman Akademik Berjadwal (+ Unduh PDF)
* `galeri.php` — Album Dokumentasi Kegiatan (Maksimal 5 Foto/Kegiatan) & Tautan YouTube, IG `@smkbinakusuma_01`, TikTok
* `kontak.php` — Google Maps Lokasi Sekolah, Kontak Resmi & Generator QR Code Brosur/Kartu Pelajar

### B. Zona Autentikasi (2 File)
* `login.php` — Halaman Login dengan *Full-Screen Background Image Gedung SMK Bina Kusuma* (Ken Burns Zoom + Glassmorphism Card)
* `logout.php` — Keluar & hapus session

### C. Zona Portal Internal Siswa (3 File)
* `siswa/dashboard.php` — Beranda Personal Siswa & Pengumuman Internal
* `siswa/pengumuman-akademik.php` — Arsip Jadwal Ujian, Kalender Akademik & Unduhan PDF
* `siswa/kartu-pelajar.php` — Kartu Pelajar Digital terintegrasi QR Code Profil Sekolah

### D. Zona Dashboard Admin Utama (9 File)
* `admin/dashboard.php` — Grafik Persentase Peminatan 4 Jurusan, Jangkauan Wilayah Pengunjung & Statistik Perangkat
* `admin/kelola-profil.php` — Edit Profil, Sejarah & Visi-Misi
* `admin/kelola-guru.php` — CRUD Data Guru (Tanpa NIP)
* `admin/kelola-pengumuman.php` — CRUD Pengumuman Berjadwal (Tanggal Mulai & Akhir Tayang + Lampiran PDF)
* `admin/kelola-berita.php` — CRUD Artikel Berita Kegiatan
* `admin/kelola-fasilitas.php` — CRUD Fasilitas & Galeri Virtual
* `admin/kelola-prestasi.php` — CRUD Etalase Piala Prestasi
* `admin/kelola-galeri.php` — CRUD Album Galeri (Validasi Maksimal 5 Foto per Kegiatan) & Link Video Medsos
