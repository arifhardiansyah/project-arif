<?php
/**
 * BPJS Kesehatan — Global UI/UX Enhancer
 * 1. Smart Loading Overlay (Natural tempo, 0ms jeda buatan, tampil halus hanya bila proses > 300ms)
 * 2. Custom Confirm Modal (Pengganti dialog hitam polos browser "localhost:8080 says")
 * 3. Anti Double-Submit Guard (Mencegah klik ganda & error CSRF #403)
 */
?>
<style>
    /* ============================================================
       1. SMART LOADING OVERLAY (TEMPO NATURAL & HALUS)
       ============================================================ */
    #loading-overlay {
        position: fixed;
        inset: 0;
        z-index: 10990;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.72);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        opacity: 0;
        transition: opacity 0.25s ease;
        pointer-events: all;
    }
    #loading-overlay.is-visible {
        display: flex;
        opacity: 1;
    }

    /* Spinner cadangan natural (hanya dipakai di Admin/Petugas/Publik yang tidak punya .pl) */
    .bpjs-smart-spinner {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        background: #ffffff;
        padding: 20px 28px;
        border-radius: 16px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
        border: 1px solid #e2e8f0;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    .bpjs-smart-ring {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 3px solid #dbeafe;
        border-top-color: #0252ad;
        border-right-color: #0c8f4a;
        animation: bpjsSpin 0.95s ease-in-out infinite;
    }
    .bpjs-smart-label {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        letter-spacing: -0.01em;
    }
    @keyframes bpjsSpin {
        to { transform: rotate(360deg); }
    }

    /* ============================================================
       2. CUSTOM CONFIRMATION MODAL (GAYA PORTAL BPJS, BUKAN HITAM POLOS)
       ============================================================ */
    .bpjs-confirm-backdrop {
        position: fixed;
        inset: 0;
        z-index: 11000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.42);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s ease;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    .bpjs-confirm-backdrop.is-open {
        opacity: 1;
        visibility: visible;
    }
    .bpjs-confirm-dialog {
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.2);
        border: 1px solid #e2e8f0;
        border-top: 4px solid #dc2626;
        overflow: hidden;
        transform: scale(0.96) translateY(8px);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .bpjs-confirm-dialog.is-primary {
        border-top: 4px solid #0252ad;
    }
    .bpjs-confirm-dialog.is-warning {
        border-top: 4px solid #d97706;
    }
    .bpjs-confirm-backdrop.is-open .bpjs-confirm-dialog {
        transform: scale(1) translateY(0);
    }
    .bpjs-confirm-body {
        padding: 22px 24px 18px;
        display: flex;
        gap: 16px;
        align-items: flex-start;
    }
    .bpjs-confirm-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fee2e2;
        color: #dc2626;
    }
    .bpjs-confirm-dialog.is-primary .bpjs-confirm-icon {
        background: #dbeafe;
        color: #0252ad;
    }
    .bpjs-confirm-dialog.is-warning .bpjs-confirm-icon {
        background: #fef3c7;
        color: #d97706;
    }
    .bpjs-confirm-brand {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #0c8f4a;
        margin-bottom: 3px;
    }
    .bpjs-confirm-title {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }
    .bpjs-confirm-msg {
        margin: 0;
        font-size: 13.5px;
        color: #475569;
        line-height: 1.55;
        word-break: break-word;
    }
    .bpjs-confirm-footer {
        padding: 14px 24px 18px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
    }
    .bpjs-confirm-btn {
        border: 0;
        border-radius: 10px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
    }
    .bpjs-confirm-btn:active {
        transform: scale(0.98);
    }
    .bpjs-confirm-btn-cancel {
        background: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    .bpjs-confirm-btn-cancel:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .bpjs-confirm-btn-ok {
        background: #dc2626;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.22);
    }
    .bpjs-confirm-btn-ok:hover {
        background: #b91c1c;
    }
    .bpjs-confirm-dialog.is-primary .bpjs-confirm-btn-ok {
        background: #0252ad;
        box-shadow: 0 4px 12px rgba(2, 82, 173, 0.22);
    }
    .bpjs-confirm-dialog.is-primary .bpjs-confirm-btn-ok:hover {
        background: #013d82;
    }
    .bpjs-confirm-dialog.is-warning .bpjs-confirm-btn-ok {
        background: #d97706;
        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.22);
    }
    .bpjs-confirm-dialog.is-warning .bpjs-confirm-btn-ok:hover {
        background: #b45309;
    }
</style>

<!-- Custom Confirm Modal Markup -->
<div id="bpjsConfirmBackdrop" class="bpjs-confirm-backdrop" role="dialog" aria-modal="true" aria-labelledby="bpjsConfirmTitle" aria-hidden="true">
    <div id="bpjsConfirmDialog" class="bpjs-confirm-dialog">
        <div class="bpjs-confirm-body">
            <div id="bpjsConfirmIcon" class="bpjs-confirm-icon" aria-hidden="true"></div>
            <div>
                <div class="bpjs-confirm-brand">Portal BPJS Kesehatan</div>
                <h5 id="bpjsConfirmTitle" class="bpjs-confirm-title">Konfirmasi Tindakan</h5>
                <p id="bpjsConfirmMsg" class="bpjs-confirm-msg">Apakah Anda yakin ingin melanjutkan?</p>
            </div>
        </div>
        <div class="bpjs-confirm-footer">
            <button type="button" id="bpjsConfirmCancel" class="bpjs-confirm-btn bpjs-confirm-btn-cancel">Batal</button>
            <button type="button" id="bpjsConfirmOk" class="bpjs-confirm-btn bpjs-confirm-btn-ok">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<script>
(function () {
    if (window.__bpjsUiEnhancerInit) return;
    window.__bpjsUiEnhancerInit = true;

    // =========================================================================
    // A. SMART LOADING CONTROLLER (Tempo Natural, Threshold 300ms, 0ms Delay)
    // =========================================================================
    const LOADER_DELAY_MS = 300;
    let loaderTimer = null;
    let loaderFailsafe = null;

    function ensureOverlay() {
        let el = document.getElementById('loading-overlay');
        if (!el) {
            el = document.createElement('div');
            el.id = 'loading-overlay';
            el.innerHTML =
                '<div class="bpjs-smart-spinner">' +
                    '<div class="bpjs-smart-ring"></div>' +
                    '<div class="bpjs-smart-label">Memproses...</div>' +
                '</div>';
            document.body.appendChild(el);
        }
        return el;
    }

    function showSmartLoader(immediate) {
        clearTimeout(loaderTimer);
        clearTimeout(loaderFailsafe);
        const overlay = ensureOverlay();

        const reveal = function () {
            overlay.style.display = 'flex';
            void overlay.offsetWidth;
            overlay.classList.add('is-visible');
            loaderFailsafe = setTimeout(hideSmartLoader, 12000);
        };

        if (immediate) {
            reveal();
        } else {
            loaderTimer = setTimeout(reveal, LOADER_DELAY_MS);
        }
    }

    function resetSubmitLocks() {
        document.querySelectorAll('form[data-submitting="1"]').forEach(function (f) {
            delete f.dataset.submitting;
        });
        document.querySelectorAll('[data-bpjs-disabled="1"]').forEach(function (btn) {
            btn.disabled = false;
            delete btn.dataset.bpjsDisabled;
        });
    }

    function hideSmartLoader() {
        clearTimeout(loaderTimer);
        clearTimeout(loaderFailsafe);
        resetSubmitLocks();
        const overlay = document.getElementById('loading-overlay');
        if (!overlay) return;
        overlay.classList.remove('is-visible');
        setTimeout(function () {
            if (!overlay.classList.contains('is-visible')) {
                overlay.style.display = 'none';
            }
        }, 260);
    }

    window.bpjsShowLoader = showSmartLoader;
    window.bpjsHideLoader = hideSmartLoader;

    window.addEventListener('pageshow', hideSmartLoader);
    document.addEventListener('DOMContentLoaded', hideSmartLoader);

    // =========================================================================
    // B. CUSTOM CONFIRM MODAL CONTROLLER
    // =========================================================================
    const backdrop  = document.getElementById('bpjsConfirmBackdrop');
    const dialog    = document.getElementById('bpjsConfirmDialog');
    const iconBox   = document.getElementById('bpjsConfirmIcon');
    const titleEl   = document.getElementById('bpjsConfirmTitle');
    const msgEl     = document.getElementById('bpjsConfirmMsg');
    const btnCancel = document.getElementById('bpjsConfirmCancel');
    const btnOk     = document.getElementById('bpjsConfirmOk');

    const ICONS = {
        danger:  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>',
        warning: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        primary: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
    };

    let activeResolver = null;

    function detectVariant(message, explicitVariant) {
        if (explicitVariant) return explicitVariant;
        const m = String(message || '').toLowerCase();
        if (/(hapus|delete|batalkan|batal|cabut|tolak)/.test(m)) return 'danger';
        if (/(reset|ulang|keluar|logout|nonaktif)/.test(m)) return 'warning';
        return 'primary';
    }

    function openConfirmModal(message, options) {
        options = options || {};
        const variant = detectVariant(message, options.variant);

        dialog.classList.remove('is-primary', 'is-warning');
        if (variant === 'primary') dialog.classList.add('is-primary');
        if (variant === 'warning') dialog.classList.add('is-warning');

        iconBox.innerHTML = ICONS[variant] || ICONS.primary;
        titleEl.textContent = options.title || (
            variant === 'danger' ? 'Konfirmasi Penghapusan' :
            variant === 'warning' ? 'Konfirmasi Tindakan' : 'Konfirmasi'
        );
        msgEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        btnCancel.textContent = options.cancelText || 'Batal';
        btnOk.textContent = options.confirmText || (
            variant === 'danger' ? 'Ya, Hapus' :
            variant === 'warning' ? 'Ya, Lanjutkan' : 'Ya, Konfirmasi'
        );

        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        setTimeout(function () { btnOk.focus(); }, 40);

        return new Promise(function (resolve) {
            activeResolver = resolve;
        });
    }

    function closeConfirmModal(result) {
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        if (activeResolver) {
            const fn = activeResolver;
            activeResolver = null;
            fn(Boolean(result));
        }
    }

    btnCancel.addEventListener('click', function () { closeConfirmModal(false); });
    btnOk.addEventListener('click', function () { closeConfirmModal(true); });
    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) closeConfirmModal(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && backdrop.classList.contains('is-open')) {
            closeConfirmModal(false);
        }
    });

    window.bpjsConfirm = openConfirmModal;

    // =========================================================================
    // C. OTOMATIS KONVERSI SEMUA onsubmit/onclick="return confirm('...')"
    // =========================================================================
    const CONFIRM_REGEX = /confirm\s*\(\s*(['"])((?:\\.|(?!\1)[\s\S])*)\1\s*\)/i;

    function upgradeNativeConfirms(root) {
        if (!root || !root.querySelectorAll) return;

        root.querySelectorAll('form[onsubmit]').forEach(function (form) {
            const attr = form.getAttribute('onsubmit') || '';
            const match = attr.match(CONFIRM_REGEX);
            if (match) {
                form.dataset.confirmMsg = match[2].replace(/\\(['"\\])/g, '$1');
                form.removeAttribute('onsubmit');
            }
        });

        root.querySelectorAll('a[onclick], button[onclick]').forEach(function (el) {
            const attr = el.getAttribute('onclick') || '';
            const match = attr.match(CONFIRM_REGEX);
            if (match) {
                el.dataset.confirmMsg = match[2].replace(/\\(['"\\])/g, '$1');
                el.removeAttribute('onclick');
            }
        });
    }

    function submitFormCleanly(form, submitter) {
        form.dataset.bpjsConfirmed = '1';
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit(submitter || undefined);
        } else {
            if (submitter && submitter.name) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = submitter.name;
                hidden.value = submitter.value || '';
                form.appendChild(hidden);
            }
            showSmartLoader(false);
            HTMLFormElement.prototype.submit.call(form);
        }
    }

    function initConfirmObserver() {
        upgradeNativeConfirms(document);
        const obs = new MutationObserver(function (mutations) {
            mutations.forEach(function (m) {
                m.addedNodes.forEach(function (node) {
                    if (node.nodeType === 1) upgradeNativeConfirms(node);
                });
            });
        });
        obs.observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initConfirmObserver);
    } else {
        initConfirmObserver();
    }

    // 1. Intersep klik pada <a data-confirm-msg> atau <button data-confirm-msg>
    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('a[data-confirm-msg], button[data-confirm-msg]');
        if (!trigger) return;

        if (trigger.dataset.bpjsConfirmed === '1') {
            delete trigger.dataset.bpjsConfirmed;
            return;
        }

        e.preventDefault();
        e.stopPropagation();

        openConfirmModal(trigger.dataset.confirmMsg, {
            variant: trigger.dataset.confirmVariant || ''
        }).then(function (ok) {
            if (!ok) return;

            if (trigger.tagName === 'A' && trigger.href) {
                showSmartLoader(false);
                window.location.href = trigger.href;
                return;
            }

            if (trigger.form && (trigger.type === 'submit' || !trigger.getAttribute('type'))) {
                submitFormCleanly(trigger.form, trigger);
            } else {
                trigger.dataset.bpjsConfirmed = '1';
                trigger.click();
            }
        });
    }, true);

    // 2. Intersep konfirmasi form di CAPTURE phase
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form || form.tagName !== 'FORM') return;

        if (form.dataset.confirmMsg && form.dataset.bpjsConfirmed !== '1') {
            e.preventDefault();
            e.stopPropagation();

            const submitter = e.submitter || null;
            openConfirmModal(form.dataset.confirmMsg, {
                variant: form.dataset.confirmVariant || ''
            }).then(function (ok) {
                if (ok) submitFormCleanly(form, submitter);
            });
        }
    }, true);

    // 3. Smart Loader & Anti Double-Submit di BUBBLE phase (khusus submit non-AJAX)
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form || form.tagName !== 'FORM') return;

        delete form.dataset.bpjsConfirmed;

        if (e.defaultPrevented || form.dataset.noLoader === '1' || form.target === '_blank') {
            return;
        }

        if ((form.method || 'get').toLowerCase() === 'post') {
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }
            form.dataset.submitting = '1';

            const submitBtn = e.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                setTimeout(function () {
                    submitBtn.disabled = true;
                    submitBtn.dataset.bpjsDisabled = '1';
                }, 0);
            }
        }

        showSmartLoader(false);
    }, false);
})();
</script>