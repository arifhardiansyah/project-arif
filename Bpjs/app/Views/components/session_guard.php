<?php if (session()->get('isLoggedIn') === true): ?>
<script>
(function () {
    const TAB_KEY   = 'bpjs_tab_session_ok';
    const ALIVE_KEY = 'bpjs_tab_alive_at';
    const justLoggedIn = <?= session()->getFlashdata('just_logged_in') ? 'true' : 'false' ?>;

    if (justLoggedIn) {
        sessionStorage.setItem(TAB_KEY, '1');
        localStorage.setItem(ALIVE_KEY, String(Date.now()));
    }

    const hasTabToken = sessionStorage.getItem(TAB_KEY) === '1';
    const lastAlive   = Number(localStorage.getItem(ALIVE_KEY) || '0');
    const anotherTabIsAlive = lastAlive > 0 && (Date.now() - lastAlive) < 4000;

    // Jika ini jendela/tab baru setelah browser ditutup tanpa klik Keluar
    if (!hasTabToken && !anotherTabIsAlive) {
        localStorage.removeItem(ALIVE_KEY);
        window.location.replace('<?= base_url('auth/auto-logout') ?>');
        return;
    }

    // Tab sah (dari login, refresh F5, atau buka tab baru saat tab lain masih terbuka)
    sessionStorage.setItem(TAB_KEY, '1');
    localStorage.setItem(ALIVE_KEY, String(Date.now()));

    // Pertahankan tanda hidup selama tab terbuka
    setInterval(function () {
        if (sessionStorage.getItem(TAB_KEY) === '1') {
            localStorage.setItem(ALIVE_KEY, String(Date.now()));
        }
    }, 2000);

    // Jika tab lain ditutup dan menghapus ALIVE_KEY, tab yang masih terbuka langsung menulisnya kembali
    window.addEventListener('storage', function (e) {
        if (e.key === ALIVE_KEY && e.newValue === null && sessionStorage.getItem(TAB_KEY) === '1') {
            localStorage.setItem(ALIVE_KEY, String(Date.now()));
        }
    });

    // Hapus penanda hidup ketika tab/browser ditutup
    window.addEventListener('pagehide', function () {
        localStorage.removeItem(ALIVE_KEY);
    });

    // Bersihkan tanda saat klik tombol Keluar secara manual
    document.addEventListener('click', function (e) {
        const link = e.target.closest('a[href*="/logout"]');
        if (link) {
            sessionStorage.removeItem(TAB_KEY);
            localStorage.removeItem(ALIVE_KEY);
        }
    });
})();
</script>
<?php else: ?>
<script>
    sessionStorage.removeItem('bpjs_tab_session_ok');
    localStorage.removeItem('bpjs_tab_alive_at');
</script>
<?php endif; ?>