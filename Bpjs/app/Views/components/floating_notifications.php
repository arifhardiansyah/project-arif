<?php
$notifIsLoggedIn = session()->get('isLoggedIn') === true && (int) session()->get('id') > 0;
if (!$notifIsLoggedIn) {
    return;
}
$notifRole = strtolower((string) (session()->get('role') ?? 'user'));
$notifRoleLabel = match ($notifRole) {
    'admin'   => 'Aktivitas Admin & Sistem',
    'petugas' => 'Aktivitas Cabang & Antrean',
    default   => 'Notifikasi Kepesertaan JKN',
};
$notifAccent = match ($notifRole) {
    'admin'   => '#1e293b',
    'petugas' => '#1d4ed8',
    default   => '#0252ad',
};
?>
<style>
.jkn-float-dock {
    position: fixed;
    right: 18px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 1080;
    font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
    perspective: 700px;
}

/* Tombol Notifikasi Melayang Putih 3D + Lonceng Hitam + Bayangan (Seragam di Semua Halaman) */
.jkn-float-btn {
    width: 54px;
    height: 54px;
    border-radius: 18px;
    border: 1px solid rgba(255, 255, 255, 0.95);
    background: linear-gradient(155deg, #ffffff 0%, #f8fafc 58%, #e6edf5 100%);
    color: #0f172a;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    cursor: pointer;
    transform-style: preserve-3d;
    transform: rotateX(10deg) rotateY(-8deg);
    box-shadow:
        0 5px 0 #cbd5e1,
        0 6px 0 #94a3b8,
        0 14px 28px rgba(15, 23, 42, 0.24),
        0 5px 12px rgba(15, 23, 42, 0.14),
        inset 0 2px 3px rgba(255, 255, 255, 1),
        inset 0 -3px 6px rgba(148, 163, 184, 0.28);
    transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease;
}
.jkn-float-btn::before {
    content: "";
    position: absolute;
    inset: 2px 3px auto 3px;
    height: 44%;
    border-radius: 14px 14px 10px 10px;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0) 100%);
    pointer-events: none;
}
.jkn-float-btn svg {
    position: relative;
    z-index: 1;
    color: #111827;
    filter: drop-shadow(0 2px 2px rgba(15, 23, 42, 0.24));
    transition: transform 0.25s ease;
}
.jkn-float-btn:hover {
    transform: translateY(-3px) rotateX(4deg) rotateY(-2deg) scale(1.04);
    box-shadow:
        0 7px 0 #cbd5e1,
        0 8px 0 #94a3b8,
        0 20px 36px rgba(15, 23, 42, 0.28),
        0 8px 16px rgba(15, 23, 42, 0.16),
        inset 0 2px 4px rgba(255, 255, 255, 1),
        inset 0 -3px 6px rgba(148, 163, 184, 0.26);
}
.jkn-float-btn:hover svg {
    transform: rotate(-10deg) scale(1.06);
}
.jkn-float-btn:active {
    transform: translateY(3px) rotateX(0deg) rotateY(0deg) scale(0.98);
    box-shadow:
        0 2px 0 #cbd5e1,
        0 3px 0 #94a3b8,
        0 8px 16px rgba(15, 23, 42, 0.2),
        inset 0 2px 4px rgba(148, 163, 184, 0.25);
}

.jkn-float-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 22px;
    height: 22px;
    padding: 0 6px;
    border-radius: 999px;
    background: #ef4444;
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
    display: none;
    align-items: center;
    justify-content: center;
    border: 2px solid #ffffff;
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.45);
    z-index: 2;
}
.jkn-float-badge.has-unread {
    display: inline-flex;
    animation: jknNotifPulse 2s infinite;
}
@keyframes jknNotifPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.12); }
}

.jkn-float-panel {
    position: fixed;
    right: 84px;
    top: 50%;
    transform: translateY(-50%) translateX(16px);
    width: 365px;
    max-width: calc(100vw - 32px);
    max-height: 76vh;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    box-shadow: 0 22px 54px rgba(15, 23, 42, 0.22);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.22s ease, transform 0.22s ease;
    z-index: 1081;
}
.jkn-float-panel.open {
    opacity: 1;
    pointer-events: auto;
    transform: translateY(-50%) translateX(0);
}
.jkn-float-header {
    padding: 15px 18px;
    background: linear-gradient(135deg, <?= $notifAccent ?> 0%, #0c8f4a 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.jkn-float-title {
    font-size: 14px;
    font-weight: 700;
    margin: 0;
    line-height: 1.25;
}
.jkn-float-sub {
    font-size: 11px;
    opacity: 0.88;
    margin-top: 2px;
}
.jkn-float-actions {
    padding: 8px 16px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11.5px;
}
.jkn-float-list {
    overflow-y: auto;
    padding: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    max-height: 55vh;
}
.jkn-notif-item {
    display: flex;
    gap: 10px;
    padding: 11px 12px;
    border-radius: 13px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    text-decoration: none;
    color: #0f172a;
    transition: background 0.16s ease, border-color 0.16s ease;
}
.jkn-notif-item:hover {
    background: #f8fafc;
    border-color: #93c5fd;
    color: #0f172a;
}
.jkn-notif-item.unread {
    background: #eff6ff;
    border-color: #bfdbfe;
}
.jkn-notif-dot {
    width: 34px;
    height: 34px;
    border-radius: 11px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 800;
}
.jkn-cat-kyc     { background: #fef3c7; color: #b45309; }
.jkn-cat-iuran   { background: #dcfce7; color: #15803d; }
.jkn-cat-kartu   { background: #e0e7ff; color: #3730a3; }
.jkn-cat-aduan   { background: #fee2e2; color: #b91c1c; }
.jkn-cat-rujukan { background: #cffafe; color: #0e7490; }
.jkn-cat-sistem  { background: #f1f5f9; color: #334155; }
.jkn-notif-body {
    min-width: 0;
    flex: 1;
}
.jkn-notif-head {
    font-size: 12.5px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
    margin-bottom: 3px;
}
.jkn-notif-msg {
    font-size: 11.5px;
    color: #475569;
    line-height: 1.42;
    word-break: break-word;
}
.jkn-notif-time {
    font-size: 10.5px;
    color: #64748b;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.jkn-unread-pip {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #2563eb;
    display: inline-block;
}
.jkn-toast-stack {
    position: fixed;
    right: 84px;
    bottom: 22px;
    z-index: 1085;
    display: flex;
    flex-direction: column;
    gap: 8px;
    max-width: 330px;
    pointer-events: none;
}
.jkn-toast-card {
    pointer-events: auto;
    background: #0f172a;
    color: #f8fafc;
    border-left: 4px solid #22c55e;
    border-radius: 13px;
    padding: 12px 14px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.3);
    font-size: 12px;
    line-height: 1.4;
    animation: jknToastIn 0.25s ease;
}
@keyframes jknToastIn {
    from { opacity: 0; transform: translateX(20px); }
    to { opacity: 1; transform: translateX(0); }
}
@media (max-width: 640px) {
    .jkn-float-dock {
        top: auto;
        bottom: 20px;
        right: 16px;
        transform: none;
    }
    .jkn-float-panel {
        top: auto;
        bottom: 84px;
        right: 16px;
        transform: translateY(16px);
    }
    .jkn-float-panel.open {
        transform: translateY(0);
    }
    .jkn-toast-stack {
        right: 16px;
        bottom: 86px;
    }
}
@media (prefers-reduced-motion: reduce) {
    .jkn-float-btn,
    .jkn-float-btn svg {
        transition: none;
        transform: none;
    }
}
</style>

<div class="jkn-float-dock bpjs-notif-wrap" id="jknFloatDock">
    <button type="button" class="jkn-float-btn" id="jknNotifToggle" title="Aktivitas &amp; Notifikasi Terbaru" aria-label="Buka notifikasi aktivitas terbaru" aria-expanded="false">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        <span class="jkn-float-badge bpjs-notif-badge" id="jknNotifBadge">0</span>
    </button>
</div>

<aside class="jkn-float-panel" id="jknNotifPanel" aria-label="Panel Notifikasi Aktivitas Terbaru">
    <div class="jkn-float-header">
        <div>
            <h2 class="jkn-float-title"><?= esc($notifRoleLabel) ?></h2>
            <div class="jkn-float-sub">Pemberitahuan Terbaru Muncul Di Sini</div>
        </div>
        <button type="button" id="jknNotifClose" aria-label="Tutup panel" style="background:rgba(255,255,255,0.18); border:0; color:#fff; width:30px; height:30px; border-radius:9px; cursor:pointer; font-weight:700;">&times;</button>
    </div>

    <div class="jkn-float-actions">
        <span id="jknNotifStatusText" style="color:#475569; font-weight:600;">Memuat aktivitas...</span>
        <div style="display:flex; gap:10px; align-items:center;">
            <button type="button" id="jknNotifRefresh" style="border:0; background:transparent; color:#0252ad; font-weight:700; cursor:pointer; padding:0;">Muat Ulang</button>
            <button type="button" id="jknNotifReadAll" style="border:0; background:transparent; color:#0c8f4a; font-weight:700; cursor:pointer; padding:0;">Tandai Dibaca</button>
        </div>
    </div>

    <div class="jkn-float-list" id="jknNotifList">
        <div style="text-align:center; color:#64748b; font-size:12px; padding:24px 12px;">
            Belum ada aktivitas terbaru...
        </div>
    </div>
</aside>

<div class="jkn-toast-stack" id="jknToastStack" aria-live="polite"></div>

<script>
(function () {
    const feedUrl    = <?= json_encode(base_url('api/notifications/feed')) ?>;
    const readAllUrl = <?= json_encode(base_url('api/notifications/read-all')) ?>;
    let csrfToken    = <?= json_encode(csrf_token()) ?>;
    let csrfHash     = <?= json_encode(csrf_hash()) ?>;

    const dockEl     = document.getElementById('jknFloatDock');
    const btnToggle  = document.getElementById('jknNotifToggle');
    const btnClose   = document.getElementById('jknNotifClose');
    const btnReadAll = document.getElementById('jknNotifReadAll');
    const btnRefresh = document.getElementById('jknNotifRefresh');
    const panel      = document.getElementById('jknNotifPanel');
    const badge      = document.getElementById('jknNotifBadge');
    const listEl     = document.getElementById('jknNotifList');
    const statusEl   = document.getElementById('jknNotifStatusText');
    const toastStack = document.getElementById('jknToastStack');

    function syncMuteVisibility() {
        const isMuted = localStorage.getItem('bpjs_notif_muted') === '1';
        if (dockEl) dockEl.style.display = isMuted ? 'none' : '';
        if (isMuted && panel) {
            panel.classList.remove('open');
            if (btnToggle) btnToggle.setAttribute('aria-expanded', 'false');
        }
    }
    syncMuteVisibility();
    window.addEventListener('storage', function (e) {
        if (e.key === 'bpjs_notif_muted') syncMuteVisibility();
    });

    const seenKey = 'jkn_seen_notif_uids_' + <?= json_encode($notifRole . '_' . (int) session()->get('id')) ?>;
    let firstLoad = true;

    function getSeenSet() {
        try {
            const raw = sessionStorage.getItem(seenKey);
            return new Set(raw ? JSON.parse(raw) : []);
        } catch (e) {
            return new Set();
        }
    }

    function saveSeenSet(setObj) {
        try {
            const arr = Array.from(setObj).slice(-60);
            sessionStorage.setItem(seenKey, JSON.stringify(arr));
        } catch (e) {}
    }

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function catBadge(cat) {
        const map = {
            kyc:     ['KYC', 'jkn-cat-kyc'],
            iuran:   ['RP',  'jkn-cat-iuran'],
            kartu:   ['KIS', 'jkn-cat-kartu'],
            aduan:   ['165', 'jkn-cat-aduan'],
            rujukan: ['RJK', 'jkn-cat-rujukan'],
            sistem:  ['SYS', 'jkn-cat-sistem'],
        };
        return map[cat] || ['INF', 'jkn-cat-sistem'];
    }

    function showFloatingToast(item) {
        if (localStorage.getItem('bpjs_notif_muted') === '1') return;
        const card = document.createElement('div');
        card.className = 'jkn-toast-card';
        card.innerHTML =
            '<div style="display:flex; justify-content:space-between; gap:8px; align-items:start;">' +
                '<div>' +
                    '<div style="font-weight:700; color:#86efac; margin-bottom:2px;">' + escHtml(item.judul) + '</div>' +
                    '<div style="color:#e2e8f0;">' + escHtml(item.pesan) + '</div>' +
                '</div>' +
                '<button type="button" style="border:0; background:transparent; color:#94a3b8; cursor:pointer; font-size:15px; line-height:1;">&times;</button>' +
            '</div>';
        card.querySelector('button').addEventListener('click', () => card.remove());
        if (item.url) {
            card.style.cursor = 'pointer';
            card.addEventListener('click', (e) => {
                if (e.target.tagName !== 'BUTTON') window.location.href = item.url;
            });
        }
        toastStack.appendChild(card);
        setTimeout(() => { if (card.parentNode) card.remove(); }, 6500);
    }

    function renderItems(items, unreadCount) {
        if (unreadCount > 0) {
            badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
            badge.classList.add('has-unread');
            badge.style.display = '';
            statusEl.textContent = unreadCount + ' belum dibaca';
        } else {
            badge.textContent = '0';
            badge.classList.remove('has-unread');
            statusEl.textContent = 'Semua sudah dibaca';
        }

        if (!items || items.length === 0) {
            listEl.innerHTML = '<div style="text-align:center; color:#64748b; font-size:12px; padding:26px 12px;">Belum ada aktivitas terbaru.</div>';
            return;
        }

        listEl.innerHTML = items.map((it) => {
            const [lbl, cls] = catBadge(it.kategori);
            const tag = it.url ? 'a' : 'div';
            const hrefAttr = it.url ? ' href="' + escHtml(it.url) + '"' : '';
            const unreadCls = it.is_read ? '' : ' unread';
            const pip = it.is_read ? '' : '<span class="jkn-unread-pip"></span>';
            return '<' + tag + hrefAttr + ' class="jkn-notif-item' + unreadCls + '">' +
                '<div class="jkn-notif-dot ' + cls + '">' + lbl + '</div>' +
                '<div class="jkn-notif-body">' +
                    '<div class="jkn-notif-head">' + escHtml(it.judul) + '</div>' +
                    '<div class="jkn-notif-msg">' + escHtml(it.pesan) + '</div>' +
                    '<div class="jkn-notif-time">' + pip + '<span>' + escHtml(it.time_human || '') + '</span></div>' +
                '</div>' +
            '</' + tag + '>';
        }).join('');
    }

    async function fetchFeed() {
        try {
            const res = await fetch(feedUrl, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            if (!res.ok) return;
            const data = await res.json();
            if (!data.ok) return;

            if (data.csrf_token && data.csrf_hash) {
                csrfToken = data.csrf_token;
                csrfHash  = data.csrf_hash;
            }

            const items = Array.isArray(data.items) ? data.items : [];
            const seen  = getSeenSet();

            if (firstLoad) {
                const firstUnread = items.find((it) => !it.is_read && !seen.has(it.uid));
                if (firstUnread && !panel.classList.contains('open')) {
                    showFloatingToast(firstUnread);
                }
                items.forEach((it) => seen.add(it.uid));
                saveSeenSet(seen);
                firstLoad = false;
            } else {
                const newlyArrived = items.filter((it) => !it.is_read && !seen.has(it.uid));
                newlyArrived.slice(0, 2).forEach(showFloatingToast);
                if (newlyArrived.length > 0) {
                    newlyArrived.forEach((it) => seen.add(it.uid));
                    saveSeenSet(seen);
                }
            }

            renderItems(items, Number(data.unread_count || 0));
        } catch (err) {
            // Abaikan error jaringan sementara saat polling
        }
    }

    btnToggle.addEventListener('click', () => {
        const willOpen = !panel.classList.contains('open');
        panel.classList.toggle('open', willOpen);
        btnToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (willOpen) fetchFeed();
    });

    btnClose.addEventListener('click', () => {
        panel.classList.remove('open');
        btnToggle.setAttribute('aria-expanded', 'false');
    });

    btnRefresh.addEventListener('click', () => fetchFeed());

    btnReadAll.addEventListener('click', async () => {
        try {
            const form = new FormData();
            form.append(csrfToken, csrfHash);
            const res = await fetch(readAllUrl, {
                method: 'POST',
                body: form,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const data = await res.json();
            if (data.csrf_token && data.csrf_hash) {
                csrfToken = data.csrf_token;
                csrfHash  = data.csrf_hash;
            }
            fetchFeed();
        } catch (e) {}
    });

    document.addEventListener('click', (e) => {
        if (!panel.classList.contains('open')) return;
        if (!panel.contains(e.target) && !btnToggle.contains(e.target)) {
            panel.classList.remove('open');
            btnToggle.setAttribute('aria-expanded', 'false');
        }
    });

    fetchFeed();
    setInterval(fetchFeed, 20000);
})();
</script>