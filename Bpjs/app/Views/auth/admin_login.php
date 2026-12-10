<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc((string) ($title ?? 'Portal Internal Administrator - BPJS Kesehatan')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1a365d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid #0252ad !important;
            outline-offset: 2px;
        }
        .text-muted {
            color: #475569 !important;
        }
        .admin-login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 22px;
            padding: 36px 32px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.32);
        }
        .shield-badge {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: rgba(2, 82, 173, 0.1);
            color: #0252ad;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 14px;
        }
        .btn-admin-submit {
            background: #0252ad;
            border: 0;
            color: #ffffff;
            font-weight: 600;
            border-radius: 12px;
            padding: 12px;
            transition: background 0.2s ease;
        }
        .btn-admin-submit:hover {
            background: #003d82;
            color: #ffffff;
        }
    </style>
    <?= $this->include('components/session_guard') ?>
</head>
<body>
    <main class="admin-login-card">
        <div class="text-center mb-4">
            <div class="shield-badge" aria-hidden="true">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div class="mb-1">
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
                    AKSES INTERNAL ADMINISTRATOR
                </span>
            </div>
            <h1 class="h4 fw-bold text-dark mt-2 mb-1">Portal Admin BPJS</h1>
            <p class="text-muted small mb-0">Masuk menggunakan akun Administrator.</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
                <?= esc((string) session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('portal-admin/login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="adminIdentitas" class="form-label small fw-semibold text-dark">Identitas Administrator</label>
                <input id="adminIdentitas" type="text" name="identitas" class="form-control rounded-3" value="<?= esc((string) (old('identitas') ?? '')) ?>" autocomplete="username" placeholder="Email / NIK / Nama Admin" required autofocus>
            </div>

            <div class="mb-4">
                <label for="adminPassword" class="form-label small fw-semibold text-dark">Kata Sandi</label>
                <input id="adminPassword" type="password" name="password" class="form-control rounded-3" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn btn-admin-submit w-100">
                <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Masuk ke Panel Admin
            </button>
        </form>
    </main>
</body>
</html>