<?php
$downloadScopeId = session()->get('isLoggedIn') === true
    ? ('u' . (int) session()->get('id'))
    : 'guest';
?>
<div id="bpjs_google_translate_el" style="display:none !important;"></div>

<style>
/* Sembunyikan toolbar & tooltip bawaan Google Translate agar layout tetap bersih */
.goog-te-banner-frame.skiptranslate,
iframe.goog-te-banner-frame,
.VIpgJd-ZVi9od-ORHb-OEVmcd,
#goog-gt-tt,
.goog-te-balloon-frame,
.goog-tooltip,
.goog-tooltip:hover {
    display: none !important;
    visibility: hidden !important;
}
body {
    top: 0 !important;
    position: static !important;
}
.goog-text-highlight {
    background: transparent !important;
    box-shadow: none !important;
}
</style>

<script>
(function () {
    const LANG_KEY      = 'bpjs_site_lang';
    const DOWNLOAD_KEY  = 'bpjs_downloads_<?= esc($downloadScopeId, 'js') ?>';
    const SUPPORTED     = ['id', 'en'];

    function normalizeLang(raw) {
        const l = String(raw || 'id').trim().toLowerCase();
        return SUPPORTED.includes(l) ? l : 'id';
    }

    function setGoogleTranslateCookie(lang) {
        const host = window.location.hostname;
        if (lang === 'id') {
            document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
            if (host && host !== 'localhost') {
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=' + host;
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=.' + host;
            }
        } else {
            const val = '/id/' + lang;
            document.cookie = 'googtrans=' + val + '; path=/';
            if (host && host !== 'localhost') {
                document.cookie = 'googtrans=' + val + '; path=/; domain=' + host;
            }
        }
    }

    function applyManualAttributes(lang) {
        const isEn = (lang === 'en');

        // Sinkronkan label tombol bahasa di Header
        const headerBadge = document.getElementById('currentLang');
        if (headerBadge) {
            headerBadge.classList.add('notranslate');
            headerBadge.textContent = lang.toUpperCase();
        }

        // Sinkronkan dropdown bahasa di Profil (jika sedang di halaman profil)
        const selectLang = document.getElementById('selectLang');
        if (selectLang && selectLang.value !== lang) {
            selectLang.value = lang;
        }

        // Terjemahkan elemen dengan atribut data-lang-id/en atau data-up-id/en
        document.querySelectorAll('[data-lang-id][data-lang-en]').forEach(function (el) {
            el.innerHTML = isEn ? el.getAttribute('data-lang-en') : el.getAttribute('data-lang-id');
        });
        document.querySelectorAll('[data-up-id][data-up-en]').forEach(function (el) {
            el.textContent = isEn ? el.getAttribute('data-up-en') : el.getAttribute('data-up-id');
        });
        document.querySelectorAll('[data-lang-id-placeholder][data-lang-en-placeholder]').forEach(function (input) {
            input.setAttribute(
                'placeholder',
                isEn ? input.getAttribute('data-lang-en-placeholder') : input.getAttribute('data-lang-id-placeholder')
            );
        });

        // Tandai elemen tertentu agar tidak diubah sembarangan oleh auto-translator
        document.querySelectorAll('#langDropdown, #langDropdown + .dropdown-menu, code, .notranslate').forEach(function (el) {
            el.classList.add('notranslate');
        });

        document.dispatchEvent(new CustomEvent('bpjs:langchange', { detail: { lang: lang } }));
    }

    function triggerGoogleCombo(lang, retries) {
        const combo = document.querySelector('.goog-te-combo');
        if (combo) {
            if (combo.value !== lang) {
                combo.value = lang;
                combo.dispatchEvent(new Event('change'));
            }
            return;
        }
        if (retries > 0) {
            setTimeout(function () {
                triggerGoogleCombo(lang, retries - 1);
            }, 250);
        }
    }

    let gtLoaded = false;
    window.bpjsInitGoogleTranslate = function () {
        if (window.google && window.google.translate && window.google.translate.TranslateElement) {
            new window.google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en',
                autoDisplay: false
            }, 'bpjs_google_translate_el');

            const current = normalizeLang(localStorage.getItem(LANG_KEY) || 'id');
            if (current !== 'id') {
                triggerGoogleCombo(current, 20);
            }
        }
    };

    function ensureGoogleTranslateLoaded() {
        if (gtLoaded) return;
        gtLoaded = true;
        const script = document.createElement('script');
        script.src = 'https://translate.google.com/translate_a/element.js?cb=bpjsInitGoogleTranslate';
        script.async = true;
        document.body.appendChild(script);
    }

    // Override fungsi switchLanguage global agar tombol di Header & Profil langsung bekerja otomatis
    window.switchLanguage = function (rawLang) {
        const prev = normalizeLang(localStorage.getItem(LANG_KEY) || 'id');
        const next = normalizeLang(rawLang);

        localStorage.setItem(LANG_KEY, next);
        setGoogleTranslateCookie(next);
        applyManualAttributes(next);

        if (next === 'id') {
            // Jika sebelumnya sedang diterjemahkan oleh Google, reload bersih agar kembali ke Bahasa Indonesia asli
            if (prev !== 'id' || document.documentElement.classList.contains('translated-ltr') || document.querySelector('.goog-te-combo')) {
                window.location.reload();
            }
            return false;
        }

        ensureGoogleTranslateLoaded();
        triggerGoogleCombo(next, 24);
        return false;
    };

    // ==================== PENCATAT OTOMATIS RIWAYAT UNDUHAN ====================

    function loadDownloads() {
        try {
            const raw = localStorage.getItem(DOWNLOAD_KEY);
            const arr = raw ? JSON.parse(raw) : [];
            return Array.isArray(arr) ? arr : [];
        } catch (e) {
            return [];
        }
    }

    window.bpjsRecordDownload = function (name, category, url) {
        try {
            const list = loadDownloads();
            const now  = new Date();
            const pad  = function (n) { return String(n).padStart(2, '0'); };
            const timeLabel = pad(now.getDate()) + '/' + pad(now.getMonth() + 1) + '/' + now.getFullYear()
                + ' ' + pad(now.getHours()) + ':' + pad(now.getMinutes());

            const safeUrl = (url && !String(url).startsWith('data:') && !String(url).startsWith('blob:'))
                ? String(url)
                : '';

            list.unshift({
                id: 'dl_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
                name: String(name || 'Dokumen BPJS Kesehatan'),
                category: String(category || 'Dokumen'),
                url: safeUrl,
                time: timeLabel
            });

            localStorage.setItem(DOWNLOAD_KEY, JSON.stringify(list.slice(0, 40)));
            document.dispatchEvent(new CustomEvent('bpjs:downloads-updated'));
        } catch (e) {
            // Abaikan bila storage penuh
        }
    };

    window.bpjsGetDownloads = loadDownloads;
    window.bpjsClearDownloads = function () {
        localStorage.removeItem(DOWNLOAD_KEY);
        document.dispatchEvent(new CustomEvent('bpjs:downloads-updated'));
    };

    // Tangkap unduhan programatik (contoh: unduh PNG Kartu KIS 3D yang membuat <a download>.click())
    const origAnchorClick = HTMLAnchorElement.prototype.click;
    HTMLAnchorElement.prototype.click = function () {
        try {
            if (this.hasAttribute('download')) {
                const fname = this.getAttribute('download') || 'file-unduhan.png';
                const cat   = fname.toLowerCase().includes('kartu') || fname.toLowerCase().includes('kis')
                    ? 'Kartu KIS Digital'
                    : 'File Unduhan';
                window.bpjsRecordDownload(fname, cat, this.getAttribute('href') || '');
            }
        } catch (e) {}
        return origAnchorClick.apply(this, arguments);
    };

    // Tangkap klik tautan unduhan / cetak resi / ekspor laporan
    document.addEventListener('click', function (e) {
        const langItem = e.target.closest('#langDropdown + .dropdown-menu a');
        if (langItem) {
            e.preventDefault();
            const txt = (langItem.textContent || '').trim();
            if (txt) {
                window.switchLanguage(txt);
            }
            return;
        }

        const link = e.target.closest('a[download], a[href*="/iuran/resi/"], a[href*="/export"]');
        if (!link) return;

        const href = link.getAttribute('href') || '';
        const dl   = link.getAttribute('download') || '';

        if (dl) {
            window.bpjsRecordDownload(dl, 'File Unduhan', href);
        } else if (href.includes('/iuran/resi/')) {
            window.bpjsRecordDownload('Bukti Pembayaran Elektronik (Resi Iuran)', 'Resi Iuran', href);
        } else if (href.includes('/export')) {
            window.bpjsRecordDownload('Laporan Operasional BPJS', 'Laporan', href);
        }
    });

    // Terapkan bahasa tersimpan saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function () {
        const saved = normalizeLang(localStorage.getItem(LANG_KEY) || 'id');
        applyManualAttributes(saved);

        if (saved !== 'id') {
            setGoogleTranslateCookie(saved);
            ensureGoogleTranslateLoaded();
        } else {
            setGoogleTranslateCookie('id');
        }
    });
})();
</script>