<!-- Pop-up Instalasi Aplikasi (PWA) -->
<style>
    #tb-pwa-install-card {
        position: fixed;
        bottom: 84px;
        left: 16px;
        right: 16px;
        z-index: 99990;
        max-width: 410px;
        margin: 0 auto;
        background-color: #FFFFFF;
        border: 1px solid #F5F5F4;
        border-radius: 24px;
        padding: 18px 20px;
        box-shadow: 0 14px 36px rgba(28, 25, 23, 0.14);
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        display: none;
        opacity: 0;
        transform: translateY(16px);
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    @media (min-width: 768px) {
        #tb-pwa-install-card {
            bottom: 24px;
            left: auto;
            right: 24px;
            margin: 0;
        }
    }

    #tb-pwa-install-card.is-visible {
        display: block;
        opacity: 1;
        transform: translateY(0);
    }

    #tb-pwa-install-close {
        position: absolute;
        top: 14px;
        right: 16px;
        width: 28px;
        height: 28px;
        min-height: 0 !important;
        border: none;
        background: transparent;
        color: #9CA3AF;
        font-size: 16px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        cursor: pointer;
        transition: color 0.2s ease, background-color 0.2s ease;
    }

    #tb-pwa-install-close:hover {
        color: #374151;
        background-color: #F3F4F6;
    }

    .tb-pwa-row {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .tb-pwa-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 9999px;
        background-color: #FDECE8;
        color: #E04F44;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .tb-pwa-icon-wrap svg {
        width: 22px;
        height: 22px;
    }

    .tb-pwa-body {
        flex: 1;
        padding-right: 18px;
    }

    .tb-pwa-title {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: #1F2937;
        line-height: 1.3;
    }

    .tb-pwa-desc {
        margin: 4px 0 0 0;
        font-size: 12.5px;
        font-weight: 400;
        color: #6B7280;
        line-height: 1.45;
    }

    .tb-pwa-actions {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-top: 14px;
    }

    #tb-pwa-btn-install {
        min-height: 0 !important;
        background-color: #E84A43;
        color: #FFFFFF;
        border: none;
        border-radius: 9999px;
        padding: 8px 22px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.2;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(232, 74, 67, 0.24);
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    #tb-pwa-btn-install:hover {
        background-color: #D43D36;
    }

    #tb-pwa-btn-install:active {
        transform: scale(0.97);
    }

    #tb-pwa-btn-later {
        min-height: 0 !important;
        background: transparent;
        border: none;
        padding: 6px 4px;
        font-size: 13px;
        font-weight: 600;
        color: #6B7280;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    #tb-pwa-btn-later:hover {
        color: #1F2937;
    }
</style>

<div id="tb-pwa-install-card" role="dialog" aria-labelledby="tb-pwa-title" aria-describedby="tb-pwa-desc">
    <button type="button" id="tb-pwa-install-close" aria-label="Tutup pop-up instalasi">✕</button>

    <div class="tb-pwa-row">
        <div class="tb-pwa-icon-wrap" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
        </div>

        <div class="tb-pwa-body">
            <h3 id="tb-pwa-title" class="tb-pwa-title">Pasang Tempat Bicara</h3>
            <p id="tb-pwa-desc" class="tb-pwa-desc">Akses lebih cepat langsung dari layar utama perangkatmu</p>

            <div class="tb-pwa-actions">
                <button type="button" id="tb-pwa-btn-install">Pasang</button>
                <button type="button" id="tb-pwa-btn-later">Nanti Saja</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    // Daftarkan manifest.json dan sw.js otomatis di halaman mana pun komponen ini dipasang
    if (!document.querySelector('link[rel="manifest"]')) {
        const link = document.createElement('link');
        link.rel = 'manifest';
        link.href = 'manifest.json';
        document.head.appendChild(link);
    }
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('sw.js').catch(() => {});
    }

    const card = document.getElementById('tb-pwa-install-card');
    const btnInstall = document.getElementById('tb-pwa-btn-install');
    const btnLater = document.getElementById('tb-pwa-btn-later');
    const btnClose = document.getElementById('tb-pwa-install-close');
    const descEl = document.getElementById('tb-pwa-desc');
    if (!card) return;

    const DISMISS_KEY = 'tb_pwa_install_dismissed_until';
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent);

    let deferredPrompt = null;

    function isDismissedRecently() {
        const until = Number(localStorage.getItem(DISMISS_KEY) || 0);
        return until > Date.now();
    }

    function showCard() {
        if (isStandalone || isDismissedRecently()) return;
        card.style.display = 'block';
        requestAnimationFrame(() => {
            card.classList.add('is-visible');
        });
    }

    function hideCard(rememberDays) {
        card.classList.remove('is-visible');
        setTimeout(() => {
            card.style.display = 'none';
        }, 280);
        if (rememberDays > 0) {
            localStorage.setItem(DISMISS_KEY, String(Date.now() + rememberDays * 86400000));
        }
    }

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        showCard();
    });

    // Tampilkan otomatis setelah 1.2 detik jika browser belum memicu beforeinstallprompt
    if (!isStandalone && !isDismissedRecently()) {
        setTimeout(showCard, 1200);
    }

    btnInstall.addEventListener('click', async () => {
        if (deferredPrompt) {
            deferredPrompt.prompt();
            const choice = await deferredPrompt.userChoice;
            deferredPrompt = null;
            if (choice && choice.outcome === 'accepted') {
                hideCard(30);
            }
            return;
        }

        if (isIos) {
            descEl.textContent = 'Ketuk ikon Bagikan (Share) di bawah Safari, lalu pilih "Tambah ke Layar Utama".';
        } else {
            descEl.textContent = 'Klik ikon menu (☰) di pojok kanan atas browser → pilih "Simpan dan bagikan" → "Pasang Tempat Bicara".';
        }
        btnInstall.textContent = 'Mengerti';
        btnInstall.onclick = () => hideCard(3);
    });

    btnLater.addEventListener('click', () => hideCard(3));
    btnClose.addEventListener('click', () => hideCard(3));

    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        hideCard(365);
    });
})();
</script>