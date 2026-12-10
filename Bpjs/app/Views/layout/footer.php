<!-- FOOTER BPJS RESMI (Warna Biru Dominan) -->
<footer class="text-white pt-5 pb-4" style="background-color: #1a4f85;">
    <div class="container py-3">
        <div class="row g-4">

            <!-- Kolom 1: Identitas, Alamat, ISO & Sosmed -->
            <div class="col-lg-4 pe-lg-5">
                <img src="<?= base_url('assets/images/BPJSW.png') ?>" alt="Logo BPJS Kesehatan" loading="lazy" style="height: 75px; width: auto; margin-bottom: 25px;">

                <h2 class="h6 fw-bold mb-3" style="font-size: 1.1rem;" data-lang-id="Kantor Pusat BPJS Kesehatan" data-lang-en="BPJS Health Head Office">Kantor Pusat BPJS Kesehatan</h2>
                <p class="mb-4" style="font-size: 0.95rem; line-height: 1.6; opacity: 0.9;">
                    Jl. Letjen Suprapto Kav. 20 No.14<br>
                    Jakarta Pusat 10510, Telp. 021 421 2938
                </p>

                <!-- Baris Logo Sertifikasi ISO TÜV SÜD -->
                <div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
                    <img src="<?= base_url('assets/images/iso-9001.png') ?>" alt="Sertifikasi ISO 9001" loading="lazy" style="height: 55px; width: auto; object-fit: contain;">
                    <img src="<?= base_url('assets/images/iso-20000.png') ?>" alt="Sertifikasi ISO 20000" loading="lazy" style="height: 55px; width: auto; object-fit: contain;">
                    <img src="<?= base_url('assets/images/iso-27001.png') ?>" alt="Sertifikasi ISO/IEC 27001" loading="lazy" style="height: 60px; width: auto; object-fit: contain;">
                    <img src="<?= base_url('assets/images/iso-27701.png') ?>" alt="Sertifikasi ISO 27701" loading="lazy" style="height: 55px; width: auto; object-fit: contain;">
                </div>

                <p class="mb-2" style="font-size: 0.95rem;" data-lang-id="Kunjungi Sosial Media Kami" data-lang-en="Visit Our Social Media">Kunjungi Sosial Media Kami</p>
                <div class="d-flex gap-3">
                    <a href="https://www.tiktok.com/@bpjskesehatan" target="_blank" rel="noopener noreferrer" class="text-white" aria-label="TikTok Resmi BPJS Kesehatan" title="TikTok"><i class="bi bi-tiktok fs-4" aria-hidden="true"></i></a>
                    <a href="https://www.facebook.com/BPJSKesehatanRI" target="_blank" rel="noopener noreferrer" class="text-white" aria-label="Facebook Resmi BPJS Kesehatan" title="Facebook"><i class="bi bi-facebook fs-4" aria-hidden="true"></i></a>
                    <a href="https://twitter.com/BPJSKesehatanRI" target="_blank" rel="noopener noreferrer" class="text-white" aria-label="Twitter atau X Resmi BPJS Kesehatan" title="Twitter / X"><i class="bi bi-twitter-x fs-4" aria-hidden="true"></i></a>
                    <a href="https://www.instagram.com/bpjskesehatan_ri/" target="_blank" rel="noopener noreferrer" class="text-white" aria-label="Instagram Resmi BPJS Kesehatan" title="Instagram"><i class="bi bi-instagram fs-4" aria-hidden="true"></i></a>
                    <a href="https://www.youtube.com/c/BPJSKesehatanRI" target="_blank" rel="noopener noreferrer" class="text-white" aria-label="YouTube Resmi BPJS Kesehatan" title="YouTube"><i class="bi bi-youtube fs-4" aria-hidden="true"></i></a>
                </div>
            </div>

            <!-- Kolom 2: Jaminan Kesehatan -->
            <div class="col-lg-2 col-md-6">
                <h2 class="h5 fw-semibold mb-4" data-lang-id="Jaminan Kesehatan" data-lang-en="Health Insurance">Jaminan<br>Kesehatan</h2>
                <ul class="list-unstyled lh-lg" style="font-size: 0.95rem;">
                    <li><a href="<?= base_url('program/jkn-kis') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Peserta" data-lang-en="Participants">Peserta</a></li>
                    <li><a href="<?= base_url('program/manfaat') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Manfaat" data-lang-en="Benefits">Manfaat</a></li>
                    <li><a href="<?= base_url('program/iuran') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Iuran" data-lang-en="Contributions">Iuran</a></li>
                    <li><a href="<?= base_url('dashboard/pendaftaran-jkn') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Prosedur Pendaftaran" data-lang-en="Registration Procedure">Prosedur Pendaftaran</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Layanan -->
            <div class="col-lg-2 col-md-6">
                <h2 class="h5 fw-semibold mb-4" data-lang-id="Layanan" data-lang-en="Services">Layanan</h2>
                <ul class="list-unstyled lh-lg" style="font-size: 0.95rem;">
                    <li><a href="<?= base_url('tentang-kami') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Alamat BPJS Kesehatan" data-lang-en="BPJS Health Addresses">Alamat BPJS<br>Kesehatan</a></li>
                    <li><a href="<?= base_url('dashboard/iuran') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Autodebit" data-lang-en="Autodebit">Autodebit</a></li>
                    <li><a href="<?= base_url('dashboard/rehab') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Program Rehab" data-lang-en="Rehab Program">Program Rehab</a></li>
                    <li><a href="<?= base_url('faskes') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Fasilitas Kesehatan" data-lang-en="Health Facilities">Fasilitas Kesehatan</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Informasi Publik -->
            <div class="col-lg-2 col-md-6">
                <h2 class="h5 fw-semibold mb-4" data-lang-id="Informasi Publik" data-lang-en="Public Information">Informasi Publik</h2>
                <ul class="list-unstyled lh-lg" style="font-size: 0.95rem;">
                    <li><a href="<?= base_url('berita') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Berita Terkini" data-lang-en="Latest News">Berita Terkini</a></li>
                    <li><a href="<?= base_url('berita/pengumuman') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Pengumuman Resmi" data-lang-en="Announcements">Pengumuman Resmi</a></li>
                    <li><a href="<?= base_url('informasi/regulasi') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Regulasi JKN" data-lang-en="JKN Regulations">Regulasi JKN</a></li>
                    <li><a href="<?= base_url('pengaduan') ?>" class="text-white text-decoration-none" style="opacity: 0.9;" data-lang-id="Pengaduan Peserta" data-lang-en="Complaints">Pengaduan Peserta</a></li>
                    <li><a href="<?= base_url('kebijakan-privasi') ?>" class="text-white text-decoration-none fw-semibold" style="opacity: 0.95;" data-lang-id="Kebijakan Privasi" data-lang-en="Privacy Policy">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <!-- Kolom 5: Tautan & Download Apps -->
            <div class="col-lg-2 col-md-6">
                <h2 class="h5 fw-semibold mb-4" data-lang-id="Tautan" data-lang-en="Links">Tautan</h2>
                <ul class="list-unstyled lh-lg mb-4" style="font-size: 0.95rem;">
                    <li><a href="<?= base_url('layanan/edabu') ?>" class="text-white text-decoration-none" style="opacity: 0.9;">e-DABU</a></li>
                    <li><a href="<?= base_url('informasi/faq') ?>" class="text-white text-decoration-none" style="opacity: 0.9;">FAQs</a></li>
                    <li><a href="<?= base_url('layanan/karir') ?>" class="text-white text-decoration-none" style="opacity: 0.9;">Karir</a></li>
                    <li><a href="<?= base_url('tentang-kami') ?>" class="text-white text-decoration-none" style="opacity: 0.9;">Tentang Kami</a></li>
                </ul>

                <div class="d-flex flex-column gap-2 mt-3">
                    <a href="https://apps.apple.com/id/app/mobile-jkn/id1237724132" target="_blank" rel="noopener noreferrer" class="d-inline-block">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="Unduh Mobile JKN di App Store" loading="lazy" style="height: 38px; width: auto;">
                    </a>
                    <a href="https://play.google.com/store/apps/details?id=app.bpjs.mobile" target="_blank" rel="noopener noreferrer" class="d-inline-block">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Unduh Mobile JKN di Google Play" loading="lazy" style="height: 38px; width: auto;">
                    </a>
                </div>
            </div>

        </div>

        <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.2);">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small" style="opacity: 0.9;">
            <div>&copy; <?= date('Y') ?> BPJS Kesehatan. Seluruh hak cipta dilindungi.</div>
            <div>
                <a href="<?= base_url('kebijakan-privasi') ?>" class="text-white text-decoration-none">Kebijakan Privasi</a>
                <span class="mx-2" aria-hidden="true">&middot;</span>
                <a href="<?= base_url('informasi/faq') ?>" class="text-white text-decoration-none">FAQ</a>
                <span class="mx-2" aria-hidden="true">&middot;</span>
                <a href="<?= base_url('pengaduan') ?>" class="text-white text-decoration-none">Care Center 165</a>
            </div>
        </div>
    </div>
</footer>