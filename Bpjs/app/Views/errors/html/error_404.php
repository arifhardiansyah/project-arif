<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>404 Halaman Tidak Ditemukan - BPJS Kesehatan</title>
    <!-- Load Lottie-web dari CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            text-align: center;
            background-color: #f8fafc;
            margin: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        #animasi-404 {
            width: 300px;
            max-width: 100%;
            height: 300px;
            margin: 0 auto;
        }
        h1 { 
            color: #1e293b; 
            margin-top: 15px;
            font-size: 24px;
            font-weight: 700;
        }
        p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 25px;
        }
        
        /* Gaya Tombol Bento Grid Card */
        .bento-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 12px 24px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .bento-button:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
            color: #0284c7;
        }

        .bento-button svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
            transition: transform 0.3s;
        }

        .bento-button:hover svg {
            transform: translateX(-3px);
        }
    </style>
</head>
<body>

    <!-- Kontainer Animasi Lottie -->
    <div id="animasi-404"></div>
    
    <h1>Oops! Halaman Tidak Ditemukan.</h1>
    <p>Maaf, halaman yang Anda cari tidak ada atau URL yang dimasukkan salah.</p>
    
    <!-- Tombol Kembali ke Halaman Sebelumnya -->
    <a href="javascript:history.back();" class="bento-button text-decoration-none">
        <svg viewBox="0 0 24 24" width="20" height="20" class="me-1" fill="currentColor">
            <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
        </svg>
        Kembali ke halaman sebelumnya
    </a>

    <script>
        // Inisialisasi Animasi Lottie
        lottie.loadAnimation({
            container: document.getElementById('animasi-404'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: '<?= base_url("icons.animate/Error404.json"); ?>'
        });
    </script>

</body>
</html>