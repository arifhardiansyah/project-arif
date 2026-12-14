<?= $this->extend('layout/auth_main') ?>

<?= $this->section('content') ?>
<?php
$hasLoginError = (bool) session()->getFlashdata('error');
?>
<style>
    .bpjs-login-panel-blue {
        background: linear-gradient(155deg, #0252ad 0%, #034596 62%, #023678 100%);
        position: relative;
        overflow: hidden;
    }

    /* Panggung 4 Karakter Interaktif */
    .bpjs-stage {
        position: relative;
        width: 100%;
        max-width: 340px;
        margin: 14px auto -14px;
        z-index: 1;
        user-select: none;
        pointer-events: none;
    }
    .bpjs-stage svg {
        width: 100%;
        height: auto;
        display: block;
        overflow: visible;
        filter: drop-shadow(0 10px 18px rgba(0, 18, 56, 0.28));
    }

    /* Gelembung reaksi mini di atas karakter */
    .bpjs-speech {
        position: absolute;
        top: -6px;
        left: 16px;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 11px;
        border-radius: 999px;
        box-shadow: 0 6px 16px rgba(0, 20, 60, 0.22);
        opacity: 0;
        transform: translateY(8px) scale(0.86);
        transition: opacity 0.22s ease, transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        z-index: 4;
        white-space: nowrap;
    }
    .bpjs-speech::after {
        content: "";
        position: absolute;
        bottom: -4px;
        left: 22px;
        width: 9px;
        height: 9px;
        background: #ffffff;
        transform: rotate(45deg);
    }
    .bpjs-speech.show {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .bpjs-speech.is-alert {
        background: #fee2e2;
        color: #b91c1c;
    }
    .bpjs-speech.is-alert::after {
        background: #fee2e2;
    }

    /* Animasi muncul memantul saat halaman dibuka */
    .mc-enter {
        transform-box: fill-box;
        transform-origin: center bottom;
        animation: mcPopIn 0.72s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    .mc-enter.d1 { animation-delay: 0.06s; }
    .mc-enter.d2 { animation-delay: 0.14s; }
    .mc-enter.d3 { animation-delay: 0.22s; }
    .mc-enter.d4 { animation-delay: 0.30s; }
    @keyframes mcPopIn {
        0%   { opacity: 0; transform: translateY(65px) scaleY(0.82); }
        65%  { opacity: 1; transform: translateY(-6px) scaleY(1.04); }
        100% { opacity: 1; transform: translateY(0) scaleY(1); }
    }

    /* Napas pelan tiap karakter */
    .mc-bob {
        transform-box: fill-box;
        transform-origin: center bottom;
        animation: mcBreath 3.4s ease-in-out infinite;
    }
    .mc-bob.b2 { animation-delay: -0.9s; animation-duration: 3.1s; }
    .mc-bob.b3 { animation-delay: -1.7s; animation-duration: 3.7s; }
    .mc-bob.b4 { animation-delay: -2.4s; animation-duration: 2.9s; }
    @keyframes mcBreath {
        0%, 100% { transform: translateY(0) scaleY(1); }
        50%      { transform: translateY(-5px) scaleY(1.022); }
    }

    /* State Happy (hover tombol Masuk) */
    .bpjs-stage.is-happy .mc-bob {
        animation: mcJump 0.62s cubic-bezier(0.34, 1.56, 0.64, 1) infinite;
    }
    .bpjs-stage.is-happy .mc-bob.b2 { animation-delay: 0.08s; }
    .bpjs-stage.is-happy .mc-bob.b3 { animation-delay: 0.16s; }
    .bpjs-stage.is-happy .mc-bob.b4 { animation-delay: 0.24s; }
    @keyframes mcJump {
        0%, 100% { transform: translateY(0) scaleY(1); }
        45%      { transform: translateY(-12px) scaleY(1.06); }
        75%      { transform: translateY(2px) scaleY(0.95); }
    }

    /* State Error (geleng-geleng cemas saat sandi salah) */
    .bpjs-stage.is-error .mc-enter {
        animation: mcShakeNo 0.55s ease-in-out 2;
    }
    @keyframes mcShakeNo {
        0%, 100% { transform: translateX(0) rotate(0deg); }
        20%      { transform: translateX(-8px) rotate(-4deg); }
        40%      { transform: translateX(8px) rotate(4deg); }
        60%      { transform: translateX(-6px) rotate(-3deg); }
        80%      { transform: translateX(6px) rotate(3deg); }
    }

    /* Kedip mata & tutup mata (shy) */
    .mc-eye-open {
        transform-box: fill-box;
        transform-origin: center;
        transition: transform 0.12s ease, opacity 0.12s ease;
    }
    .mc-eye-closed {
        opacity: 0;
        transition: opacity 0.14s ease;
    }
    .mc-char.is-blink .mc-eye-open,
    .mc-char.is-closed .mc-eye-open {
        transform: scaleY(0.06);
        opacity: 0;
    }
    .mc-char.is-closed .mc-eye-closed {
        opacity: 1;
    }

    /* Alis sedih saat error */
    .mc-brow-sad {
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    .bpjs-stage.is-error .mc-brow-sad {
        opacity: 1;
    }

    /* Variasi ekspresi mulut */
    .mc-mouth { transition: opacity 0.16s ease, transform 0.18s ease; }
    .mc-mouth-happy,
    .mc-mouth-o,
    .mc-mouth-sad { opacity: 0; }

    .bpjs-stage.is-happy .mc-mouth-idle { opacity: 0; }
    .bpjs-stage.is-happy .mc-mouth-happy { opacity: 1; }

    .bpjs-stage.is-error .mc-mouth-idle { opacity: 0; }
    .bpjs-stage.is-error .mc-mouth-sad { opacity: 1; }

    .bpjs-stage.is-peek .mc-char-cyan .mc-mouth-idle,
    .bpjs-stage.is-typing .mc-char-blue .mc-mouth-idle { opacity: 0; }
    .bpjs-stage.is-peek .mc-char-cyan .mc-mouth-o,
    .bpjs-stage.is-typing .mc-char-blue .mc-mouth-o { opacity: 1; }

    /* Teropong usil milik karakter Coral-Merah saat Show Password */
    .mc-telescope {
        transform-origin: 122px 86px;
        transform: scaleX(0) rotate(8deg);
        opacity: 0;
        transition: transform 0.36s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease;
    }
    .bpjs-stage.is-peek .mc-telescope {
        transform: scaleX(1) rotate(-3deg);
        opacity: 1;
    }
    .bpjs-stage.is-peek .mc-char-coral .mc-eye-open {
        opacity: 0;
    }

    .bpjs-help-box {
        position: relative;
        z-index: 2;
    }
    .bpjs-pass-wrap {
        position: relative;
    }
    .bpjs-pass-wrap input::-ms-reveal,
    .bpjs-pass-wrap input::-ms-clear {
        display: none;
    
    }
    .bpjs-pass-toggle {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #64748b;
        padding: 4px 6px;
        cursor: pointer;
        line-height: 1;
    }
    .bpjs-pass-toggle:hover {
        color: #0f172a;
    }

    @media (prefers-reduced-motion: reduce) {
        .mc-enter, .mc-bob, .bpjs-stage.is-happy .mc-bob, .bpjs-stage.is-error .mc-enter {
            animation: none !important;
        }
    }
</style>

<div class="container" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="bento-card p-0 overflow-hidden shadow-lg border-0" style="border-radius: 24px;">
                <div class="row g-0">

                    <!-- SISI KIRI: Form Login -->
                    <div class="col-lg-6 p-4 p-md-5 bg-white">
                        <div class="mb-4">
                            <h3 class="fw-bold text-dark mb-1">Masuk Akun</h3>
                            <p class="text-muted small">Silakan masukkan NIK, Email, atau Nama Akun terdaftar Anda.</p>
                        </div>

                        <?php if ($hasLoginError): ?>
                            <div class="alert alert-danger py-2 small" id="loginErrorAlert"><?= esc((string) session()->getFlashdata('error')) ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small"><?= esc((string) session()->getFlashdata('success')) ?></div>
                        <?php elseif (service('request')->getGet('logout') === '1'): ?>
                            <div class="alert alert-success py-2 small">Anda telah keluar dari sistem.</div>
                        <?php endif; ?>

                        <form id="bpjsLoginForm" action="<?= base_url('login') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="loginIdentitas" class="form-label fw-medium small text-secondary">NIK / Email</label>
                                <input id="loginIdentitas"
                                       type="text"
                                       name="identitas"
                                       class="form-control rounded-3"
                                       placeholder="Masukkan NIK atau Email terdaftar"
                                       value="<?= esc(old('identitas') ?: set_value('identitas')) ?>"
                                       autocomplete="username"
                                       required>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="loginPassword" class="form-label fw-medium small text-secondary mb-0">Kata Sandi</label>
                                    <a href="<?= base_url('lupa-password') ?>" class="text-decoration-none small fw-semibold text-primary">Lupa kata sandi?</a>
                                </div>
                                <div class="bpjs-pass-wrap">
                                    <input id="loginPassword"
                                           type="password"
                                           name="password"
                                           class="form-control rounded-3 pe-5"
                                           placeholder="Kata sandi akun"
                                           autocomplete="current-password"
                                           required>
                                    <button type="button"
                                            id="toggleLoginPass"
                                            class="bpjs-pass-toggle"
                                            aria-label="Tampilkan atau sembunyikan kata sandi"
                                            title="Tampilkan kata sandi">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" id="btnLoginSubmit" class="btn btn-primary-custom w-100 py-3 shadow-sm">Masuk</button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Belum punya akun?</span>
                            <a href="<?= base_url('register') ?>" class="text-decoration-none fw-semibold text-primary">Daftar Akun</a>
                        </div>
                    </div>

                    <!-- SISI KANAN: Panel Visual Biru + 4 Karakter Interaktif ala Video -->
                    <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-between text-white bpjs-login-panel-blue">
                        <div>
                            <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3" style="font-size: 0.75rem;">LAYANAN BPJS</span>
                            <h4 class="fw-bold mb-3">Selamat Datang Kembali</h4>
                            <p class="small opacity-90 mb-0" style="line-height: 1.6;">
                                Akses layanan kepesertaan jadi lebih mudah, cepat, dan tanpa antre melalui portal terintegrasi BPJS.
                            </p>
                        </div>

                        <!-- 4 Karakter Interaktif dengan Spring Physics & Teropong Ngintip -->
                        <div class="bpjs-stage" id="bpjsCharStage" data-has-error="<?= $hasLoginError ? '1' : '0' ?>">
                            <div class="bpjs-speech" id="bpjsSpeechBubble" aria-hidden="true">Ssst... tutup mata!</div>

                            <svg id="bpjsCharSvg" viewBox="0 18 370 218" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <defs>
                                    <linearGradient id="mcPinkGrad" x1="0" y1="0" x2="0.4" y2="1">
                                        <stop offset="0%" stop-color="#ffd0df"/>
                                        <stop offset="100%" stop-color="#ffadc7"/>
                                    </linearGradient>
                                    <linearGradient id="mcCoralGrad" x1="0" y1="0" x2="0.5" y2="1">
                                        <stop offset="0%" stop-color="#ff7a85"/>
                                        <stop offset="100%" stop-color="#f2495a"/>
                                    </linearGradient>
                                    <linearGradient id="mcCyanGrad" x1="0" y1="0" x2="0.4" y2="1">
                                        <stop offset="0%" stop-color="#7ef0f5"/>
                                        <stop offset="100%" stop-color="#33cdd9"/>
                                    </linearGradient>
                                    <linearGradient id="mcBlueGrad" x1="0" y1="0" x2="0.3" y2="1">
                                        <stop offset="0%" stop-color="#60b8ff"/>
                                        <stop offset="100%" stop-color="#2282f6"/>
                                    </linearGradient>
                                </defs>

                                <!-- 1. KARAKTER PINK TINGGI (KANAN BELAKANG) -->
                                <g class="mc-enter d1">
                                    <g class="mc-bob b1">
                                        <g class="mc-char mc-char-pink" data-char="pink" data-pivot-x="275" data-pivot-y="236" data-lean="1.15">
                                            <path d="M221 245 V102 A54 54 0 0 1 329 102 V245 Z" fill="url(#mcPinkGrad)"/>
                                            <g class="mc-face" data-max-x="11" data-max-y="7">
                                                <!-- Pipi merona -->
                                                <ellipse cx="250" cy="122" rx="7.5" ry="4.2" fill="#ff89ad" opacity="0.55"/>
                                                <ellipse cx="300" cy="122" rx="7.5" ry="4.2" fill="#ff89ad" opacity="0.55"/>
                                                <!-- Mata terbuka -->
                                                <g class="mc-eye-open">
                                                    <g class="mc-eye" data-cx="260" data-cy="110" data-max="3.6">
                                                        <circle cx="260" cy="110" r="6.5" fill="#1e1b2e"/>
                                                        <circle class="mc-pupil" cx="258.5" cy="108" r="2.2" fill="#ffffff"/>
                                                    </g>
                                                    <g class="mc-eye" data-cx="290" data-cy="110" data-max="3.6">
                                                        <circle cx="290" cy="110" r="6.5" fill="#1e1b2e"/>
                                                        <circle class="mc-pupil" cx="288.5" cy="108" r="2.2" fill="#ffffff"/>
                                                    </g>
                                                </g>
                                                <!-- Mata tertutup sopan -->
                                                <g class="mc-eye-closed" stroke="#1e1b2e" stroke-width="3.4" stroke-linecap="round" fill="none">
                                                    <path d="M253 111 Q260 117 267 111"/>
                                                    <path d="M283 111 Q290 117 297 111"/>
                                                </g>
                                                <!-- Alis cemas -->
                                                <g class="mc-brow-sad" stroke="#9d174d" stroke-width="3" stroke-linecap="round">
                                                    <path d="M252 101 L265 97"/>
                                                    <path d="M298 101 L285 97"/>
                                                </g>
                                                <!-- Mulut -->
                                                <path class="mc-mouth mc-mouth-idle" d="M269 124 Q275 130 281 124" stroke="#1e1b2e" stroke-width="3.2" stroke-linecap="round" fill="none"/>
                                                <path class="mc-mouth mc-mouth-happy" d="M266 122 Q275 136 284 122 Z" fill="#1e1b2e"/>
                                                <path class="mc-mouth mc-mouth-sad" d="M268 131 Q275 124 282 131" stroke="#1e1b2e" stroke-width="3.2" stroke-linecap="round" fill="none"/>
                                            </g>
                                        </g>
                                    </g>
                                </g>

                               <!-- 2. KARAKTER CORAL-MERAH USIL (ATAS KIRI + TEROPONG) -->
                                <g class="mc-enter d2">
                                    <g class="mc-bob b2">
                                        <g class="mc-char mc-char-coral" data-char="coral" data-pivot-x="130" data-pivot-y="236" data-lean="1.1">
                                            <!-- Jambul lucu -->
                                            <path d="M107 62 L114 46 L124 58 L133 43 L142 58 L151 48 L153 63 Z" fill="#ff5e6c"/>
                                            <!-- Badan coral memanjang menapak ke bawah (belakang Cyan & Biru) -->
                                            <path d="M82 245 V96 C82 68 100 56 130 56 C160 56 178 68 178 96 V245 Z" fill="url(#mcCoralGrad)"/>
                                            <g class="mc-face" data-max-x="10" data-max-y="6">
                                                <g class="mc-eye-open">
                                                    <g class="mc-eye" data-cx="114" data-cy="89" data-max="4.6">
                                                        <circle cx="114" cy="89" r="10.5" fill="#ffffff"/>
                                                        <circle class="mc-pupil" cx="114" cy="89" r="5" fill="#1e1b2e"/>
                                                    </g>
                                                    <g class="mc-eye" data-cx="146" data-cy="89" data-max="4.6">
                                                        <circle cx="146" cy="89" r="10.5" fill="#ffffff"/>
                                                        <circle class="mc-pupil" cx="146" cy="89" r="5" fill="#1e1b2e"/>
                                                    </g>
                                                </g>
                                                <g class="mc-eye-closed" stroke="#5c0d17" stroke-width="3.4" stroke-linecap="round" fill="none">
                                                    <path d="M105 90 Q114 96 123 90"/>
                                                    <path d="M137 90 Q146 96 155 90"/>
                                                </g>
                                                <g class="mc-brow-sad" stroke="#5c0d17" stroke-width="3" stroke-linecap="round">
                                                    <path d="M104 76 L121 72"/>
                                                    <path d="M156 76 L139 72"/>
                                                </g>
                                                <path class="mc-mouth mc-mouth-idle" d="M122 108 Q130 115 138 108" stroke="#5c0d17" stroke-width="3.2" stroke-linecap="round" fill="none"/>
                                                <path class="mc-mouth mc-mouth-happy" d="M119 106 Q130 120 141 106 Z" fill="#5c0d17"/>
                                                <path class="mc-mouth mc-mouth-sad" d="M122 115 Q130 107 138 115" stroke="#5c0d17" stroke-width="3.2" stroke-linecap="round" fill="none"/>
                                            </g>

                                            <!-- Teropong usil (muncul ke KIRI menuju input Kata Sandi saat Show Password) -->
                                            <g class="mc-telescope">
                                                <rect x="74" y="79" width="52" height="16" rx="6" fill="#d93849"/>
                                                <rect x="46" y="76" width="36" height="22" rx="7" fill="#ff5e6c"/>
                                                <rect x="26" y="72" width="24" height="30" rx="8" fill="#e11d48"/>
                                                <rect x="77" y="78" width="5" height="18" rx="2" fill="#ffd166"/>
                                                <rect x="47" y="75" width="5" height="24" rx="2" fill="#ffd166"/>
                                                <!-- Lensa kaca mengilap -->
                                                <ellipse cx="26" cy="87" rx="6" ry="13" fill="#bae6fd" stroke="#ffffff" stroke-width="2"/>
                                                <ellipse cx="24" cy="82" rx="2" ry="4" fill="#ffffff" opacity="0.9"/>
                                            </g>
                                        </g>
                                    </g>
                                </g>

                                <!-- 3. KARAKTER CYAN (KIRI DEPAN) -->
                                <g class="mc-enter d3">
                                    <g class="mc-bob b3">
                                        <g class="mc-char mc-char-cyan" data-char="cyan" data-pivot-x="114" data-pivot-y="236" data-lean="1.0">
                                            <path d="M58 245 V168 C58 132 83 116 114 116 C145 116 170 132 170 168 V245 Z" fill="url(#mcCyanGrad)"/>
                                            <g class="mc-face" data-max-x="11" data-max-y="6">
                                                <ellipse cx="83" cy="176" rx="7" ry="4" fill="#0891b2" opacity="0.25"/>
                                                <ellipse cx="145" cy="176" rx="7" ry="4" fill="#0891b2" opacity="0.25"/>
                                                <g class="mc-eye-open">
                                                    <g class="mc-eye" data-cx="97" data-cy="160" data-max="5.5">
                                                        <circle cx="97" cy="160" r="12.5" fill="#ffffff"/>
                                                        <circle class="mc-pupil" cx="97" cy="160" r="5.8" fill="#1e1b2e"/>
                                                    </g>
                                                    <g class="mc-eye" data-cx="131" data-cy="160" data-max="5.5">
                                                        <circle cx="131" cy="160" r="12.5" fill="#ffffff"/>
                                                        <circle class="mc-pupil" cx="131" cy="160" r="5.8" fill="#1e1b2e"/>
                                                    </g>
                                                </g>
                                                <g class="mc-eye-closed" stroke="#0e4f5c" stroke-width="3.6" stroke-linecap="round" fill="none">
                                                    <path d="M86 161 Q97 168 108 161"/>
                                                    <path d="M120 161 Q131 168 142 161"/>
                                                </g>
                                                <g class="mc-brow-sad" stroke="#0e4f5c" stroke-width="3.2" stroke-linecap="round">
                                                    <path d="M85 145 L104 140"/>
                                                    <path d="M143 145 L124 140"/>
                                                </g>
                                                <path class="mc-mouth mc-mouth-idle" d="M104 182 Q114 191 124 182" stroke="#0e4f5c" stroke-width="3.6" stroke-linecap="round" fill="none"/>
                                                <path class="mc-mouth mc-mouth-happy" d="M101 180 Q114 197 127 180 Z" fill="#0e4f5c"/>
                                                <ellipse class="mc-mouth mc-mouth-o" cx="114" cy="186" rx="6.5" ry="8" fill="#0e4f5c"/>
                                                <path class="mc-mouth mc-mouth-sad" d="M104 190 Q114 181 124 190" stroke="#0e4f5c" stroke-width="3.6" stroke-linecap="round" fill="none"/>
                                            </g>
                                        </g>
                                    </g>
                                </g>

                                <!-- 4. KARAKTER BIRU KECIL (TENGAH DEPAN) -->
                                <g class="mc-enter d4">
                                    <g class="mc-bob b4">
                                        <g class="mc-char mc-char-blue" data-char="blue" data-pivot-x="198" data-pivot-y="236" data-lean="0.9">
                                            <path d="M148 245 V204 A50 50 0 0 1 248 204 V245 Z" fill="url(#mcBlueGrad)" stroke="rgba(255,255,255,0.28)" stroke-width="1.5"/>
                                            <g class="mc-face" data-max-x="9" data-max-y="5">
                                                <g class="mc-eye-open">
                                                    <g class="mc-eye" data-cx="183" data-cy="192" data-max="4.6">
                                                        <circle cx="183" cy="192" r="10.5" fill="#ffffff"/>
                                                        <circle class="mc-pupil" cx="183" cy="192" r="5" fill="#1e1b2e"/>
                                                    </g>
                                                    <g class="mc-eye" data-cx="213" data-cy="192" data-max="4.6">
                                                        <circle cx="213" cy="192" r="10.5" fill="#ffffff"/>
                                                        <circle class="mc-pupil" cx="213" cy="192" r="5" fill="#1e1b2e"/>
                                                    </g>
                                                </g>
                                                <g class="mc-eye-closed" stroke="#0b2e66" stroke-width="3.4" stroke-linecap="round" fill="none">
                                                    <path d="M174 193 Q183 199 192 193"/>
                                                    <path d="M204 193 Q213 199 222 193"/>
                                                </g>
                                                <g class="mc-brow-sad" stroke="#0b2e66" stroke-width="3" stroke-linecap="round">
                                                    <path d="M173 179 L190 175"/>
                                                    <path d="M223 179 L206 175"/>
                                                </g>
                                                <path class="mc-mouth mc-mouth-idle" d="M190 209 Q198 216 206 209" stroke="#0b2e66" stroke-width="3.2" stroke-linecap="round" fill="none"/>
                                                <path class="mc-mouth mc-mouth-happy" d="M188 208 Q198 220 208 208 Z" fill="#0b2e66"/>
                                                <ellipse class="mc-mouth mc-mouth-o" cx="198" cy="212" rx="5.2" ry="6.2" fill="#0b2e66"/>
                                                <path class="mc-mouth mc-mouth-sad" d="M190 216 Q198 209 206 216" stroke="#0b2e66" stroke-width="3.2" stroke-linecap="round" fill="none"/>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>

                        <div class="bg-white text-dark p-3 rounded-4 shadow-sm bpjs-help-box">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-semibold small">Butuh Bantuan Cepat?</span>
                            </div>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Hubungi Care Center resmi kami di nomor <strong>165</strong> yang aktif 24 jam.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const stage     = document.getElementById('bpjsCharStage');
    const svg       = document.getElementById('bpjsCharSvg');
    const speech    = document.getElementById('bpjsSpeechBubble');
    const idInput   = document.getElementById('loginIdentitas');
    const passInput = document.getElementById('loginPassword');
    const toggleBtn = document.getElementById('toggleLoginPass');
    const submitBtn = document.getElementById('btnLoginSubmit');
    const loginForm = document.getElementById('bpjsLoginForm');

    if (!stage || !svg) return;

    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Kumpulkan struktur 4 karakter untuk spring physics
    const chars = Array.from(svg.querySelectorAll('.mc-char')).map(function (el) {
        const faceEl = el.querySelector('.mc-face');
        const eyes   = Array.from(el.querySelectorAll('.mc-eye')).map(function (eyeG) {
            return {
                cx: Number(eyeG.dataset.cx),
                cy: Number(eyeG.dataset.cy),
                max: Number(eyeG.dataset.max || 4.5),
                pupil: eyeG.querySelector('.mc-pupil'),
                curX: 0,
                curY: 0
            };
        });

        return {
            name: el.dataset.char || '',
            el: el,
            faceEl: faceEl,
            pivotX: Number(el.dataset.pivotX || 185),
            pivotY: Number(el.dataset.pivotY || 236),
            leanFactor: Number(el.dataset.lean || 1),
            maxFx: faceEl ? Number(faceEl.dataset.maxX || 10) : 10,
            maxFy: faceEl ? Number(faceEl.dataset.maxY || 6) : 6,
            eyes: eyes,
            // State pegas masing-masing karakter
            fx: 0, fy: 0, vfx: 0, vfy: 0,
            lean: 0, vLean: 0
        };
    });

    // Mode ekspresi: 'idle' | 'typing' | 'shy' | 'peek' | 'happy' | 'error'
    let mode = 'idle';
    let targetNormX = -0.35; // default sedikit melirik ke form di kiri
    let targetNormY = 0;
    let errorTimer  = null;
    let speechTimer = null;

    function showSpeech(text, isAlert, autoHideMs) {
        if (!speech) return;
        clearTimeout(speechTimer);
        if (!text) {
            speech.classList.remove('show', 'is-alert');
            return;
        }
        speech.textContent = text;
        speech.classList.toggle('is-alert', Boolean(isAlert));
        speech.classList.add('show');
        if (autoHideMs > 0) {
            speechTimer = setTimeout(function () {
                speech.classList.remove('show', 'is-alert');
            }, autoHideMs);
        }
    }

    function setMode(nextMode) {
        mode = nextMode;
        stage.classList.toggle('is-typing', nextMode === 'typing');
        stage.classList.toggle('is-shy', nextMode === 'shy');
        stage.classList.toggle('is-peek', nextMode === 'peek');
        stage.classList.toggle('is-happy', nextMode === 'happy');
        stage.classList.toggle('is-error', nextMode === 'error');

        chars.forEach(function (ch) {
            const shouldClose =
                nextMode === 'shy'
                || (nextMode === 'peek' && (ch.name === 'pink' || ch.name === 'blue'));
            ch.el.classList.toggle('is-closed', shouldClose);
        });

        if (nextMode === 'shy') {
            showSpeech('Ssst... tutup mata!', false, 0);
        } else if (nextMode === 'peek') {
            showSpeech('Eh, jangan ngintip!', false, 0);
        } else if (nextMode === 'error') {
            showSpeech('Ups, sandi atau akun keliru!', true, 3200);
        } else if (nextMode === 'happy') {
            showSpeech('Siap masuk!', false, 1400);
        } else {
            showSpeech('', false, 0);
        }
    }

    function lookAtScreenPoint(clientX, clientY) {
        const rect = svg.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        const cx = rect.left + rect.width * 0.5;
        const cy = rect.top + rect.height * 0.5;
        targetNormX = Math.max(-1, Math.min(1, (clientX - cx) / 260));
        targetNormY = Math.max(-1, Math.min(1, (clientY - cy) / 220));
    }

    // Event interaksi kursor
    window.addEventListener('pointermove', function (e) {
        if (mode === 'idle' || mode === 'happy') {
            lookAtScreenPoint(e.clientX, e.clientY);
        }
    });

    // Event ketikan kolom NIK / Email
    if (idInput) {
        const trackIdentitas = function () {
            const b = idInput.getBoundingClientRect();
            const caretX = b.left + Math.min(idInput.value.length * 7.5 + 16, b.width - 12);
            lookAtScreenPoint(caretX, b.top + b.height * 0.5);
        };
        idInput.addEventListener('focus', function () {
            setMode('typing');
            trackIdentitas();
        });
        idInput.addEventListener('input', function () {
            if (mode !== 'typing') setMode('typing');
            trackIdentitas();
        });
        idInput.addEventListener('blur', function () {
            if (mode === 'typing') setMode('idle');
        });
    }

    // Event kolom Kata Sandi (tutup mata saat tersembunyi, teropong usil saat terlihat)
    function syncPasswordMode() {
        if (!passInput) return;
        if (passInput.type === 'text') {
            setMode('peek');
            const b = passInput.getBoundingClientRect();
            lookAtScreenPoint(b.left + b.width * 0.6, b.top + b.height * 0.5);
        } else {
            setMode('shy');
        }
    }

    if (passInput) {
        passInput.addEventListener('focus', syncPasswordMode);
        passInput.addEventListener('input', syncPasswordMode);
        passInput.addEventListener('blur', function () {
            setTimeout(function () {
                if (document.activeElement !== toggleBtn && document.activeElement !== passInput) {
                    if (mode === 'shy' || mode === 'peek') setMode('idle');
                }
            }, 120);
        });
    }

    if (toggleBtn && passInput) {
        toggleBtn.addEventListener('click', function () {
            const willShow = passInput.type === 'password';
            passInput.type = willShow ? 'text' : 'password';
            toggleBtn.innerHTML = willShow ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            toggleBtn.title = willShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';

            if (willShow) {
                setMode('peek');
                const b = passInput.getBoundingClientRect();
                lookAtScreenPoint(b.left + b.width * 0.5, b.top + b.height * 0.5);
            } else {
                setMode(document.activeElement === passInput ? 'shy' : 'idle');
            }
        });
    }

    // Event hover tombol Masuk -> karakter melompat senang
    if (submitBtn) {
        submitBtn.addEventListener('mouseenter', function () {
            if (mode !== 'peek' && mode !== 'error') {
                setMode('happy');
                const b = submitBtn.getBoundingClientRect();
                lookAtScreenPoint(b.left + b.width * 0.5, b.top + b.height * 0.5);
            }
        });
        submitBtn.addEventListener('mouseleave', function () {
            if (mode === 'happy') {
                if (document.activeElement === passInput) {
                    syncPasswordMode();
                } else if (document.activeElement === idInput) {
                    setMode('typing');
                } else {
                    setMode('idle');
                }
            }
        });
    }

    // Trigger geleng sedih jika form kosong saat klik submit
    if (loginForm) {
        loginForm.addEventListener('invalid', function () {
            clearTimeout(errorTimer);
            setMode('error');
            errorTimer = setTimeout(function () {
                if (mode === 'error') setMode('idle');
            }, 2200);
        }, true);
    }

    // Trigger otomatis reaksi error jika server mengembalikan flashdata error (sandi salah)
    if (stage.dataset.hasError === '1') {
        setTimeout(function () {
            setMode('error');
            errorTimer = setTimeout(function () {
                if (mode === 'error') setMode('idle');
            }, 2600);
        }, 350);
    }

    // Kedip mata acak alami tiap karakter
    if (!prefersReduced) {
        chars.forEach(function (ch, idx) {
            function scheduleBlink() {
                const wait = 2400 + Math.random() * 3400 + idx * 350;
                setTimeout(function () {
                    if (!ch.el.classList.contains('is-closed') && mode !== 'peek') {
                        ch.el.classList.add('is-blink');
                        setTimeout(function () {
                            ch.el.classList.remove('is-blink');
                        }, 135);
                    }
                    scheduleBlink();
                }, wait);
            }
            scheduleBlink();
        });
    }

    // Loop animasi pegas (spring physics 60fps) untuk badan, wajah 2.5D, dan pupil mata
    function tick() {
        const stiffness = 0.14;
        const damping   = 0.72;

        chars.forEach(function (ch) {
            let nx = targetNormX;
            let ny = targetNormY;
            let desiredLean = nx * 5.2 * ch.leanFactor;

            if (mode === 'shy') {
                // Memalingkan wajah ke kanan (menjauhi form di kiri)
                nx = 0.92;
                ny = -0.15;
                desiredLean = 5.5 * ch.leanFactor;
            } else if (mode === 'peek') {
                if (ch.name === 'coral') {
                    // Si Coral condong ke kiri mengintip dengan teropong
                    nx = -1.0;
                    ny = 0.12;
                    desiredLean = -8.5;
                } else if (ch.name === 'cyan') {
                    // Si Cyan melirik ke kiri-atas dengan kaget
                    nx = -0.75;
                    ny = -0.55;
                    desiredLean = -2.5;
                } else {
                    // Pink & Biru tetap memalingkan wajah sopan ke kanan
                    nx = 0.9;
                    ny = 0.1;
                    desiredLean = 5.0 * ch.leanFactor;
                }
            } else if (mode === 'error') {
                nx = -0.3;
                ny = 0.35;
                desiredLean = 0;
            } else if (mode === 'happy') {
                nx = -0.6;
                ny = 0.15;
                desiredLean = -4.2 * ch.leanFactor;
            }

            const goalFx = nx * ch.maxFx;
            const goalFy = ny * ch.maxFy;

            ch.vfx   = (ch.vfx + (goalFx - ch.fx) * stiffness) * damping;
            ch.vfy   = (ch.vfy + (goalFy - ch.fy) * stiffness) * damping;
            ch.vLean = (ch.vLean + (desiredLean - ch.lean) * (stiffness * 0.75)) * damping;

            ch.fx   += ch.vfx;
            ch.fy   += ch.vfy;
            ch.lean += ch.vLean;

            if (!prefersReduced) {
                ch.el.setAttribute(
                    'transform',
                    'translate(' + ch.pivotX + ',' + ch.pivotY + ') rotate(' + ch.lean.toFixed(2) + ') translate(' + (-ch.pivotX) + ',' + (-ch.pivotY) + ')'
                );
                if (ch.faceEl) {
                    ch.faceEl.setAttribute('transform', 'translate(' + ch.fx.toFixed(2) + ',' + ch.fy.toFixed(2) + ')');
                }
            }

            ch.eyes.forEach(function (eye) {
                if (!eye.pupil) return;
                const gx = nx * eye.max;
                const gy = ny * eye.max;
                eye.curX += (gx - eye.curX) * 0.24;
                eye.curY += (gy - eye.curY) * 0.24;
                const offsetX = ch.name === 'pink' ? -1.5 : 0;
                const offsetY = ch.name === 'pink' ? -2.0 : 0;
                eye.pupil.setAttribute('cx', (eye.cx + offsetX + eye.curX).toFixed(2));
                eye.pupil.setAttribute('cy', (eye.cy + offsetY + eye.curY).toFixed(2));
            });
        });

        requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
});
</script>
<?= $this->endSection() ?>