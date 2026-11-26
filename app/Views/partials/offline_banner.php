<!-- Banner Status Koneksi (Offline / Online) -->
<style>
    #tb-network-banner {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 10px 16px;
        background-color: #F59E0B;
        color: #FFFFFF;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14);
        transform: translateY(-110%);
        transition: transform 0.3s ease, background-color 0.3s ease;
        pointer-events: none;
    }

    #tb-network-banner.is-visible {
        transform: translateY(0);
        pointer-events: auto;
    }

    #tb-network-banner.is-online {
        background-color: #10B981;
    }

    #tb-network-banner svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }
</style>

<div id="tb-network-banner" role="status" aria-live="polite">
    <span id="tb-network-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="2" y1="2" x2="22" y2="22"></line>
            <path d="M8.5 16.5a5 5 0 0 1 7 0"></path>
            <path d="M2 8.82a15 15 0 0 1 4.17-2.65"></path>
            <path d="M10.66 5c4.01-.36 8.14.9 11.34 3.76"></path>
            <path d="M16.85 11.25a10 10 0 0 1 2.22 1.68"></path>
            <path d="M5 12.86a10 10 0 0 1 5.17-2.89"></path>
            <line x1="12" y1="20" x2="12.01" y2="20"></line>
        </svg>
    </span>
    <span id="tb-network-text">Anda sedang offline — data akan disinkronkan saat koneksi kembali</span>
</div>

<script>
(function () {
    const banner = document.getElementById('tb-network-banner');
    const iconBox = document.getElementById('tb-network-icon');
    const textBox = document.getElementById('tb-network-text');
    if (!banner) return;

    let wasOffline = false;
    let hideTimer = null;

    const offlineIcon = `
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="2" y1="2" x2="22" y2="22"></line>
            <path d="M8.5 16.5a5 5 0 0 1 7 0"></path>
            <path d="M2 8.82a15 15 0 0 1 4.17-2.65"></path>
            <path d="M10.66 5c4.01-.36 8.14.9 11.34 3.76"></path>
            <path d="M16.85 11.25a10 10 0 0 1 2.22 1.68"></path>
            <path d="M5 12.86a10 10 0 0 1 5.17-2.89"></path>
            <line x1="12" y1="20" x2="12.01" y2="20"></line>
        </svg>`;

    const onlineIcon = `
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12.55a11 11 0 0 1 14.08 0"></path>
            <path d="M1.42 9a16 16 0 0 1 21.16 0"></path>
            <path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path>
            <line x1="12" y1="20" x2="12.01" y2="20"></line>
        </svg>`;

    function showOfflineState() {
        clearTimeout(hideTimer);
        wasOffline = true;
        banner.classList.remove('is-online');
        iconBox.innerHTML = offlineIcon;
        textBox.textContent = 'Anda sedang offline — data akan disinkronkan saat koneksi kembali';
        banner.classList.add('is-visible');
        document.body.style.paddingTop = banner.offsetHeight + 'px';
    }

    function showOnlineRecovered() {
        if (!wasOffline) return;
        wasOffline = false;
        banner.classList.add('is-online', 'is-visible');
        iconBox.innerHTML = onlineIcon;
        textBox.textContent = 'Koneksi internet kembali terhubung — data telah disinkronkan';

        clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
            banner.classList.remove('is-visible', 'is-online');
            document.body.style.paddingTop = '';
        }, 3000);
    }

    window.addEventListener('offline', showOfflineState);
    window.addEventListener('online', showOnlineRecovered);

    if (!navigator.onLine) {
        showOfflineState();
    }
})();
</script>