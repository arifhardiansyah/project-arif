# Portal Layanan BPJS Kesehatan (JKN-KIS) — CodeIgniter 4

Aplikasi web full-stack berbasis **CodeIgniter 4** untuk simulasi portal informasi publik, pendaftaran & layanan kepesertaan JKN-KIS, operasional verifikasi lintas kantor cabang oleh Petugas, serta tata kelola konten dan keamanan oleh Administrator.

## Fitur Utama Berdasarkan Peran (RBAC)

1. **Publik (Tanpa Login)**
   - Informasi program JKN-KIS, manfaat pelayanan, tarif iuran, Tentang Kami, Regulasi, dan FAQ.
   - Pencarian Fasilitas Kesehatan (`/faskes`), Berita & Pengumuman (`/berita`), Pengaduan Peserta (`/pengaduan`), dan Kebijakan Privasi (`/kebijakan-privasi`).
   - Dukungan SEO (`meta description`, `canonical`, Open Graph, `robots.txt`, dan `sitemap.xml` dinamis).

2. **Peserta (`role: user`) — `/dashboard/*`**
   - Registrasi akun dengan **CAPTCHA SVG**, verifikasi **OTP email (6 digit)**, dan persetujuan **Kebijakan Privasi (UU PDP)**.
   - Pendaftaran kepesertaan JKN-KIS (skema relasional 3NF), pembayaran Virtual Account iuran bulan pertama, dan **Kartu Indonesia Sehat (KIS) Digital 3D**.
   - Layanan ala Mobile JKN: Ubah Data Peserta, Riwayat Kepesertaan, Cek & Bayar Iuran, Simulasi Program REHAB, Skrining Riwayat Kesehatan (hitung IMT & tingkat risiko), Antrean Online FKTP, dan Lacak Kartu KIS Fisik.

3. **Petugas Administrasi (`role: petugas`) — `/petugas/*`**
   - Workspace operasional berbasis cakupan **Kantor Cabang (`kode_cabang`)** dengan ringkasan KPI & grafik 7 hari.
   - Verifikasi berkas KYC, konfirmasi/tolak pelunasan iuran VA, pencetakan & pembaruan logistik Kartu KIS fisik, tanggapan pengaduan Care Center 165, pagination data, dan ekspor laporan CSV.
   - Jejak aktivitas petugas tercatat otomatis pada tabel `log_aktivitas_petugas`.

4. **Administrator (`role: admin`) — `/portal-admin/login` & `/admin/*`**
   - Jalur login internal terpisah (tetap aktif saat **Maintenance Mode / HTTP 503** dinyalakan).
   - Kontrol tampilan beranda, pengumuman, Statistik Data JKN, manajemen akun/role/cabang, serta sakelar izin granular **C-R-U-D** (`can_create`, `can_read`, `can_update`, `can_delete`).
   - Pengelolaan Peserta, Verifikasi 3NF, Faskes, Berita (dengan unggah gambar), Pengaduan, Regulasi & FAQ.
   - Monitoring **Log Aktivitas Petugas** (`/admin/aktivitas`) dan **Audit Log Keamanan Admin** (`/admin/audit-log`).

---

## Arsitektur & Standar Keamanan

- **Arsitektur:** MVC + **Service Layer** (`PetugasOperationalService`, `AuditLogService`) melalui Dependency Injection (`Config\Services`) serta library terisolasi (`JknHelper`).
- **Keamanan (OWASP):**
  - Filter global `csrf`, `maintenance`, dan `secureheaders` (`X-Frame-Options`, `X-Content-Type-Options`, dll.).
  - Middleware pemisah akses per peran: `AuthFilter` (`/dashboard/*`), `PetugasFilter` (`/petugas/*`), dan `AdminFilter` (`/admin/*`).
  - Seluruh aksi ubah, toggle CRUD, dan hapus data wajib menggunakan metode `POST` + token CSRF.
  - Rate limiting (`throttler`) pada endpoint login, login admin, registrasi, verifikasi OTP, dan kirim ulang OTP.
  - Proteksi *mass assignment* pada `UserModel` (`PRIVILEGED_FIELDS`), hashing kata sandi standar PHP (`password_hash`), regenerasi sesi saat login, serta blokir eksekusi PHP di `public/uploads/.htaccess`.
- **Performa & Aksesibilitas:** Caching otomatis pada `SettingModel`, Regulasi, dan FAQ dengan invalidasi instan saat data diperbarui; dukungan *Skip to Main Content*, indikator `:focus-visible`, pasangan `label`/`id`, dan hierarki heading berurutan.

---

## Persyaratan Sistem

- PHP **8.2+** (ekstensi `intl`, `mbstring`, `mysqli`/`mysqlnd`, `json`, `curl`)
- Composer
- MySQL / MariaDB (misalnya via XAMPP)

---

## Cara Instalasi & Menjalankan Lokal

1. **Salin konfigurasi environment:**
   Salin file `env` menjadi `.env`, lalu sesuaikan:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = db_bpjs_kesehatan
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi