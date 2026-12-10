# Sistem Informasi Pendaftaran Peserta BPJS Kesehatan (JKN-KIS) — CodeIgniter 4

Aplikasi *web* berbasis **CodeIgniter 4** untuk simulasi layanan portal informasi publik, pendaftaran dan aktivasi kepesertaan JKN-KIS, verifikasi berkas lintas kantor cabang oleh Petugas, pembayaran iuran otomatis melalui **Midtrans Sandbox**, serta tata kelola sistem oleh Administrator.

**Pengembang:** Arif Hardiansyah (NPM: 202511016 — Kelas TI A, Program Studi Teknik Informatika)

---

## Fitur Utama Berdasarkan Peran (RBAC)

1. **Pengunjung Publik (Tanpa Login)**
   - Informasi program JKN-KIS (Peserta, Manfaat, Tarif Iuran, Prosedur Pendaftaran), Regulasi, dan FAQ.
   - Pencarian Fasilitas Kesehatan (`/faskes`), Berita & Pengumuman (`/berita`), Pengaduan Peserta (`/pengaduan`), serta Kebijakan Privasi.
   - Dukungan SEO (`robots.txt`, `sitemap.xml` dinamis, dan meta tag).

2. **Peserta JKN (`role: user`) — `/dashboard/*`**
   - Registrasi akun mandiri dilengkapi **CAPTCHA SVG** dan verifikasi **OTP email (6 digit)**.
   - Pendaftaran kepesertaan JKN-KIS berstruktur relasional (3NF) dengan sinkronisasi otomatis wilayah Indonesia terhadap Kantor Cabang, FKTP Umum, dan Dokter Gigi.
   - Pembayaran iuran bulanan dan bayar di muka (1–12 bulan) secara *real-time* via **Midtrans Snap (QRIS & Virtual Account)** dengan ketentuan masa tunggu resmi H+14.
   - **Kartu Indonesia Sehat (KIS) Digital 3D** (*barcode* Code128 & *QR Code*), Ubah Data Peserta (aturan pindah FKTP 3 bulan), Antrean Online FKTP, Skrining Riwayat Kesehatan, Simulasi Program REHAB, Lacak Kartu Fisik, serta unggah foto profil.

3. **Petugas Administrasi Cabang (`role: petugas`) — `/petugas/*`**
   - *Workspace* operasional per Kantor Cabang (`kode_cabang`) lengkap dengan ringkasan KPI, grafik 7 hari, dan *pipeline* kepesertaan.
   - Verifikasi berkas pendaftaran (KYC), pemantauan iuran otomatis, pencatatan cetak dan pengiriman Kartu KIS fisik, tindak lanjut pengaduan, pencarian + *pagination*, serta ekspor laporan (**Cetak PDF, Excel, dan CSV**).
   - Pencatatan otomatis jejak aktivitas petugas pada `log_aktivitas_petugas`.

4. **Administrator (`role: admin`) — `/portal-admin/login` & `/admin/*`**
   - Jalur *login* internal terpisah yang tetap aktif saat *Maintenance Mode* (HTTP 503) dinyalakan.
   - Pengelolaan data Peserta (hapus berelasi 3NF), Fasilitas Kesehatan (termasuk Dokter Gigi), Berita (dengan unggah gambar), *Banner* halaman, Regulasi, FAQ, Pengaduan, dan Statistik JKN.
   - Manajemen peran, penugasan cabang petugas, sakelar hak akses granular **C-R-U-D**, serta pemantauan *Audit Log* keamanan.

---

## Teknologi & Arsitektur

- **Backend:** PHP 8.3, CodeIgniter 4.7.5 (MVC + *Service Layer*)
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript (*Fetch API*)
- **Database:** MySQL / MariaDB (`db_bpjs_kesehatan`) — 7 berkas *Migration* & 4 *Seeder*
- **Payment Gateway:** Midtrans Snap & Core API (*Sandbox* + verifikasi *webhook* SHA-512)
- **Keamanan:** Proteksi CSRF global, *Secure Headers*, *Filter* RBAC (`auth`, `petugas`, `admin`), *Rate Limiting* (`Throttler`), `password_hash`, *output escaping* `esc()`, dan validasi unggahan MIME/ukuran.
- **Pengujian:** 23 *Unit & Feature Tests* PHPUnit (107 *assertions* lulus).

---

## Cara Instalasi & Menjalankan Lokal

1. **Clone repository dan masuk ke folder proyek:**
   ```bash
   git clone [https://github.com/arifhardiansyah/project-arif.git](https://github.com/arifhardiansyah/project-arif.git)
   cd project-arif/Bpjs
