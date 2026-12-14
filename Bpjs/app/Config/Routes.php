<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('sitemap.xml', 'Sitemap::index');

// Webhook Resmi Real-Time Payment Gateway (Midtrans — dilindungi SHA-512 Signature)
$routes->post('api/payment/webhook', 'PaymentController::webhook');

// API Notifikasi Melayang Real-Time (Admin, Petugas, & Peserta)
$routes->get('api/notifications/feed', 'NotificationController::feed');
$routes->post('api/notifications/read-all', 'NotificationController::markAllRead');

// Route Autentikasi Publik (Peserta & Petugas)
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');
$routes->get('auth/auto-logout', 'AuthController::autoLogout');

// Jalur Login Khusus Administrator (Tersembunyi dari Publik, Tetap Aktif Saat Maintenance)
$routes->get('portal-admin/login', 'AuthController::adminLogin');
$routes->post('portal-admin/login', 'AuthController::attemptAdminLogin');

// Route CAPTCHA & Verifikasi Email / OTP
$routes->get('captcha', 'AuthController::captcha');
$routes->get('verify-otp', 'AuthController::verifyOtpForm');
$routes->post('verify-otp', 'AuthController::attemptVerifyOtp');
$routes->post('resend-otp', 'AuthController::resendOtp');

// Route Lupa & Reset Kata Sandi via OTP Email
$routes->get('lupa-password', 'ForgotPasswordController::index');
$routes->post('lupa-password', 'ForgotPasswordController::sendOtp');
$routes->get('reset-password', 'ForgotPasswordController::resetForm');
$routes->post('reset-password', 'ForgotPasswordController::processReset');
$routes->post('reset-password/resend', 'ForgotPasswordController::resendOtp');
$routes->post('lupa-password/dari-profil', 'ForgotPasswordController::sendOtpFromProfile');

// Route Dashboard Utama & Layanan Mobile JKN Peserta (Dilindungi AuthFilter)
$routes->group('dashboard', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('profil', 'DashboardController::profil');
    $routes->post('profil/update', 'DashboardController::updateProfil');
    $routes->get('pendaftaran-jkn', 'DashboardController::pendaftaranJkn');
    $routes->post('proses-pendaftaran', 'DashboardController::prosesPendaftaran');
    $routes->post('ajukan-ulang', 'DashboardController::ajukanUlang');
    $routes->get('ubah-data', 'DashboardController::ubahData');
    $routes->post('ubah-data', 'DashboardController::updateDataPeserta');

    // Route Anggota Keluarga (1 KK)
    $routes->get('keluarga', 'KeluargaController::index');
    $routes->post('keluarga/store', 'KeluargaController::store');
    $routes->post('keluarga/update/(:segment)', 'KeluargaController::update/$1');
    $routes->post('keluarga/delete/(:segment)', 'KeluargaController::delete/$1');
    $routes->get('keluarga/kartu/(:segment)', 'KeluargaController::kartu/$1');

    $routes->get('riwayat', 'DashboardController::riwayat');
    $routes->get('iuran', 'DashboardController::iuranSaya');
    $routes->post('iuran/checkout', 'PaymentController::createSnap');
    $routes->post('iuran/cek-status', 'PaymentController::checkStatus');
    $routes->get('lacak-kartu', 'DashboardController::lacakKartu');
    $routes->get('rehab', 'DashboardController::simulasiRehab');
    $routes->get('simulasi-jht', 'DashboardController::simulasiJht');
    $routes->get('skrining', 'DashboardController::skrining');
    $routes->post('skrining', 'DashboardController::simpanSkrining');
    $routes->get('antrean', 'DashboardController::antrean');
    $routes->post('antrean', 'DashboardController::simpanAntrean');
    $routes->post('antrean/batal/(:num)', 'DashboardController::batalAntrean/$1');
});

// Route Fitur Layanan JKN & Publik (Langsung Bisa Diakses Tanpa Login)
$routes->get('faskes', 'Faskes::index');
$routes->get('faskes/search', 'Faskes::search');

$routes->get('berita', 'News::index');
$routes->get('berita/pengumuman', 'News::pengumuman');
$routes->get('berita/jamkesnews', 'PortalPages::jamkesnews');
$routes->get('berita/video-foto', 'PortalPages::videoFoto');
$routes->get('news-detail/(:num)', 'News::detail/$1');

$routes->get('pengaduan', 'Pengaduan::index');
$routes->post('pengaduan/store', 'Pengaduan::store');

$routes->get('tentang-kami', 'Informasi::tentangKami');
$routes->get('profil', 'Informasi::tentangKami');
$routes->get('informasi/regulasi', 'Informasi::regulasi');
$routes->get('informasi/faq', 'Informasi::faq');
$routes->get('kebijakan-privasi', 'Informasi::kebijakanPrivasi');
$routes->addRedirect('layanan/edabu', 'tautan/e-dabu');
$routes->get('layanan/karir', 'Informasi::karir');

// Route Sub-Menu Jaminan Kesehatan
$routes->get('jaminan-kesehatan/peserta', 'Program::peserta');
$routes->get('jaminan-kesehatan/manfaat', 'Program::manfaat');
$routes->get('jaminan-kesehatan/iuran', 'Program::iuran');
$routes->get('jaminan-kesehatan/prosedur-pendaftaran', 'Program::prosedurPendaftaran');
$routes->get('program/jkn-kis', 'Program::peserta');
$routes->get('program/manfaat', 'Program::manfaat');
$routes->get('program/iuran', 'Program::iuran');

// Route Sub-Menu Layanan (Sesuai Portal Resmi)
$routes->get('layanan/alamat-bpjs', 'PortalPages::alamatBpjs');
$routes->get('layanan/autodebit', 'PortalPages::autodebit');
$routes->get('layanan/program-rehab', 'PortalPages::programRehab');
$routes->get('layanan/program-pesiar', 'PortalPages::programPesiar');

// Route Sub-Menu Informasi Publik (PPID & Good Governance)
$routes->get('informasi-publik/berkala', 'PortalPages::infoBerkala');
$routes->get('informasi-publik/setiap-saat', 'PortalPages::infoSetiapSaat');
$routes->get('informasi-publik/serta-merta', 'PortalPages::infoSertaMerta');
$routes->get('informasi-publik/dikecualikan', 'PortalPages::infoDikecualikan');
$routes->get('informasi-publik/good-governance', 'PortalPages::goodGovernance');

// Route Sub-Menu Tautan
$routes->get('tautan/e-ppid', 'PortalPages::ePpid');
$routes->get('tautan/e-lhkpn', 'PortalPages::eLhkpn');
$routes->get('tautan/e-dabu', 'PortalPages::eDabuTautan');
$routes->get('tautan/pendaftaran-faskes', 'PortalPages::pendaftaranFaskes');
$routes->get('tautan/monitor-faskes', 'PortalPages::monitorFaskes');
$routes->get('tautan/manual-mobile-jkn', 'PortalPages::manualMobileJkn');
$routes->get('tautan/skrining-kesehatan-mental', 'PortalPages::skriningMental');

// Route Panel Petugas Administrasi (Monitoring Iuran Read-Only — Pelunasan Hanya Otomatis via Payment Gateway)
$routes->group('petugas', ['filter' => 'petugas'], static function ($routes) {
    $routes->get('dashboard', 'Petugas::dashboard');
    $routes->get('profil', 'Petugas::profil');
    $routes->post('profil/update', 'Petugas::updateProfil');
    $routes->get('verifikasi', 'Petugas::verifikasiIndex');
    $routes->post('verifikasi', 'Petugas::verifikasi');
    $routes->get('iuran', 'Petugas::iuranIndex');
    $routes->get('kartu', 'Petugas::kartuIndex');
    $routes->post('cetak-kartu', 'Petugas::cetakKartu');
    $routes->post('update-cetak/(:segment)', 'Petugas::updateCetak/$1');
    $routes->get('pengaduan', 'Petugas::pengaduanIndex');
    $routes->post('pengaduan/balas/(:num)', 'Petugas::balasPengaduan/$1');
    $routes->get('export', 'Petugas::exportReport');
});

// Route Panel Admin (Dilindungi AdminFilter — seluruh aksi ubah/hapus wajib POST + CSRF)
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin::index');
    $routes->get('profil', 'Admin::profil');
    $routes->post('profil/update', 'Admin::updateProfil');
    $routes->get('statistik', 'Admin::statistik');
    $routes->post('statistik/update', 'Admin::updateStatistik');
    $routes->get('aktivitas', 'Admin::aktivitas');
    $routes->get('audit-log', 'AdminAudit::index');
    $routes->get('roles', 'Admin::roles');
    $routes->post('user/store', 'Admin::storeUser');
    $routes->post('user/update-cabang/(:num)', 'Admin::updateUserCabang/$1');
    $routes->post('user/toggle-crud/(:num)/(:alpha)', 'Admin::toggleCrud/$1/$2');
    $routes->post('settings/update', 'Admin::updateSettings');

    // Kelola Banner Dinamis per Bagian
    $routes->get('banners', 'AdminBanner::index');
    $routes->post('banners/save', 'AdminBanner::save');
    $routes->post('banners/reset/(:num)', 'AdminBanner::resetImage/$1');
    $routes->post('banners/delete/(:num)', 'AdminBanner::delete/$1');

    // Peserta Routes
    $routes->get('peserta', 'AdminPeserta::index');
    $routes->post('peserta/store', 'AdminPeserta::store');
    $routes->post('peserta/update/(:num)', 'AdminPeserta::update/$1');
    $routes->post('peserta/delete/(:num)', 'AdminPeserta::delete/$1');

    // Verifikasi Pendaftaran & Cetak Kartu (Pelunasan Iuran Otomatis via Payment Gateway)
    $routes->get('verifikasi', 'AdminVerifikasi::index');
    $routes->post('verifikasi/proses', 'AdminVerifikasi::prosesVerifikasi');
    $routes->post('verifikasi/cetak', 'AdminVerifikasi::prosesCetak');
    $routes->post('verifikasi/update-cetak/(:segment)', 'AdminVerifikasi::updateStatusCetak/$1');

    // Route Admin Faskes
    $routes->get('faskes', 'AdminFaskes::index');
    $routes->post('faskes/store', 'AdminFaskes::store');
    $routes->post('faskes/update/(:num)', 'AdminFaskes::update/$1');
    $routes->post('faskes/delete/(:num)', 'AdminFaskes::delete/$1');

    // Berita & Pengumuman
    $routes->get('berita', 'AdminBerita::index');
    $routes->post('berita/store', 'AdminBerita::store');
    $routes->post('berita/update/(:num)', 'AdminBerita::update/$1');
    $routes->post('berita/delete/(:num)', 'AdminBerita::delete/$1');

    // Pengaduan Peserta
    $routes->get('pengaduan', 'AdminPengaduan::index');
    $routes->post('pengaduan/balas/(:num)', 'AdminPengaduan::balas/$1');
    $routes->post('pengaduan/delete/(:num)', 'AdminPengaduan::delete/$1');

    // Informasi Publik (Regulasi & FAQ)
    $routes->get('informasi', 'AdminInformasi::index');
    $routes->post('informasi/regulasi/store', 'AdminInformasi::storeRegulasi');
    $routes->post('informasi/regulasi/delete/(:num)', 'AdminInformasi::deleteRegulasi/$1');
    $routes->post('informasi/faq/store', 'AdminInformasi::storeFaq');
    $routes->post('informasi/faq/delete/(:num)', 'AdminInformasi::deleteFaq/$1');
});