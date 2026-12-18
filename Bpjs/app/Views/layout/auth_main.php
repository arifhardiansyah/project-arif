<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc((string) ($title ?? 'Portal BPJS Kesehatan')) ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Custom -->
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">

    <?= $this->renderSection('extra-css') ?>
    <?= $this->include('components/session_guard') ?>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- MODAL TRANSPARAN LOADING OVERLAY (Tampil otomatis hanya jika proses > 300ms) -->
    <div id="loading-overlay">
        <div class="pl">
            <div class="pl__dot"></div>
            <div class="pl__dot"></div>
            <div class="pl__dot pl__dot--red pl__dot--sm"></div>
            <div class="pl__dot"></div>
            <div class="pl__dot pl__dot--yellow pl__dot--lg"></div>
            <div class="pl__dot"></div>
            <div class="pl__dot pl__dot--blue pl__dot--sm"></div>
            <div class="pl__dot"></div>
            <div class="pl__dot pl__dot--green pl__dot--sm"></div>
        </div>
    </div>

    <!-- Area Konten Utama -->
    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <?= $this->include('layout/footer') ?>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <?= $this->renderSection('extra-js') ?>
    <?= $this->include('components/ui_ux_enhancer') ?>
</body>
</html>