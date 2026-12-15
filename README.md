# Portal Layanan Pendaftaran & Kepesertaan BPJS Kesehatan (JKN-KIS)

Aplikasi web sistem informasi pendaftaran, administrasi kepesertaan, verifikasi berkas (KYC), pembayaran iuran otomatis, dan layanan digital **BPJS Kesehatan (JKN-KIS)** berbasis **CodeIgniter 4** dan **MySQL/MariaDB**.

Dikembangkan sebagai Tugas Project Akhir Semester Mata Kuliah **Pemrograman Web II** — Program Studi Teknik Informatika, Universitas Sepuluh Nopember Papua.

---

## Fitur Utama

### 1. Portal Publik (Tanpa Login)
- **Beranda Interaktif:** Hero slider 4 banner, 8 pintasan layanan cepat bergaya kotak persegi 3D (grid 4×2 berbasis *inline SVG*), pengumuman dinamis, berita terkini, serta kanal Care Center 165 & PANDAWA.
- **Informasi Program JKN-KIS:** Halaman Peserta, Manfaat, Tarif Iuran (dinamis dari database), dan Prosedur Pendaftaran.
- **Pencarian Fasilitas Kesehatan (`/faskes`):** Pencarian AJAX untuk 87 faskes mitra (Puskesmas, Klinik Pratama, Dokter Gigi, Rumah Sakit).
- **Informasi Publik & Pengaduan:** Berita, Pengumuman Resmi, Regulasi JKN, FAQ, Alamat Kantor Cabang BPJS Kesehatan, Kebijakan Privasi, dan formulir Pengaduan Masyarakat.

### 2. Autentikasi & Keamanan
- **Registrasi Terverifikasi:** Validasi NIK 16 digit, email unik, **CAPTCHA SVG**, dan verifikasi **OTP 6 digit via Email**.
- **Halaman Login Interaktif (`/login`):** 4 karakter animasi SVG berbasis *spring physics* (mengikuti kursor & ketikan NIK/Email, tutup mata saat isi sandi, animasi teropong saat tampilkan sandi, serta reaksi geleng saat login gagal).
- **Lupa & Reset Kata Sandi (`/lupa-password`, `/reset-password`):** Pemulihan akun aman via OTP 6 digit ke email.
- **Login Internal Admin (`/portal-admin/login`):** Tetap aktif saat *Maintenance Mode* diaktifkan.
- **Perlindungan Aplikasi:** `password_hash`, CSRF Protection, Secure Headers, Rate Limiting, Mass Assignment Guard (`UserModel`), dan RBAC Filter (`AuthFilter`, `PetugasFilter`, `AdminFilter`, `MaintenanceFilter`).

### 3. Dashboard Peserta JKN (`/dashboard`)
- **14 Layanan Kotak Persegi 3D (Grid 7×2):** Ikon vektor multi-warna *inline SVG* dan dropdown profil minimalis di navbar.
- **Kartu KIS Digital 3D Interaktif:** Efek *3D tilt*, *glare*, bolak-balik (*flip card*), emblem vektor resmi BPJS Kesehatan, Barcode Code128, QR Code, dan ekspor PNG siap cetak (1500×945 px).
- **Pendaftaran JKN 3NF (`/dashboard/pendaftaran-jkn`):** Pemilihan wilayah berjenjang (26 Provinsi → Kab/Kota → Kecamatan → Kelurahan) yang otomatis menyaring Kantor Cabang, FKTP Umum, dan Dokter Gigi sesuai domisili.
- **Anggota Keluarga 1 KK (`/dashboard/keluarga`):** CRUD berbasis **AJAX** tanpa refresh halaman (termasuk tombol cepat *Mode Bayi Baru Lahir*), **deteksi otomatis 1 KK dua arah**, dan Kartu KIS Digital 3D untuk setiap anggota.
- **Pembayaran Iuran Real-Time (`/dashboard/iuran`):** Integrasi **Midtrans Snap Sandbox** (QRIS & Virtual Account Bank), webhook SHA-512, cek status bank, masa tunggu H+14, dan jatuh tempo tanggal 10.
- **Layanan Lanjutan:** Ubah Data Peserta (aturan pindah FKTP minimal 3 bulan), Antrean Online FKTP, Skrining Riwayat Kesehatan, Simulasi Program REHAB, Lacak Kartu KIS Fisik, Riwayat Kepesertaan, Profil & Unggah Foto, serta Notifikasi Melayang Real-Time.

### 4. Ruang Kerja Petugas Cabang (`/petugas/*`)
- Ringkasan KPI cabang, grafik tren 7 hari, dan pipeline kepesertaan.
- Verifikasi berkas KYC (otomatis menerbitkan tagihan H+14 saat disetujui), monitoring iuran (*read-only*), cetak & pelacakan kirim Kartu KIS fisik, balas pengaduan, serta ekspor laporan (PDF cetak, Excel, CSV).

### 5. Panel Administrator (`/admin/*`)
- Manajemen Peserta lintas cabang, Faskes, Berita & Pengumuman, Banner Dinamis per halaman, Regulasi & FAQ.
- Pengaturan Role, penugasan Kantor Cabang petugas, sakelar izin granular **C-R-U-D**, statistik beranda, **Mode Maintenance**, Log Aktivitas Petugas, dan **Audit Log**.

---

## Ringkasan Arsitektur & Teknologi

| Komponen | Spesifikasi |
| :--- | :--- |
| **Backend** | PHP 8.2+ (diuji pada PHP 8.3), CodeIgniter 4 (`v4.7.5`) |
| **Frontend** | HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Vanilla JS (Fetch API) |
| **Database** | MySQL / MariaDB InnoDB (**32 tabel**, **8 Migrations**, **4 Seeders**) |
| **Komponen Kode** | 25 Controllers, 6 Services, 3 Models, 4 Filters, 1 CLI Command (`billing:sync`), 1 Library (`JknHelper`) |
| **Payment Gateway** | Midtrans Snap & Core API Sandbox (Webhook SHA-512) |
| **Pengujian** | PHPUnit `10.5.66` (**23 pengujian, 107 assertions lulus**) |
| **Akses Jaringan** | `localhost:8080`, LAN, dan **VS Code Ports (Dev Tunnels)** via resolusi `baseURL` dinamis di `app/Config/App.php` |

---

## Instalasi & Menjalankan Lokal

1. **Clone repositori dan masuk ke folder proyek**
   ```bash
   git clone [https://github.com/arifhardiansyah/project-arif.git](https://github.com/arifhardiansyah/project-arif.git)
   cd project-arif/Bpjs