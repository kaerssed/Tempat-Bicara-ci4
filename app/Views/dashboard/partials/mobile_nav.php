<!-- Drawer Menu Tambahan Mobile (Komunitas, Jeda, Jurnal, Mini Game) -->
<div id="mobile-more-sheet"
     onclick="if (event.target === this) toggleMobileMoreSheet(false)"
     class="hidden md:hidden fixed inset-0 z-40 bg-stone-900/40 backdrop-blur-xs flex items-end transition-opacity">
    <div class="w-full bg-white rounded-t-3xl border-t border-stone-200/90 shadow-2xl px-4 pt-3 pb-[calc(5rem+env(safe-area-inset-bottom,0px))] space-y-3.5 animate-modal">
        <!-- Handle Bar -->
        <div class="w-10 h-1 rounded-full bg-stone-300 mx-auto"></div>

        <div class="flex items-center justify-between px-1">
            <div>
                <span class="block text-[10px] font-extrabold uppercase tracking-wider text-terracotta-600">EKSPLORASI FITUR</span>
                <h3 class="text-sm font-extrabold text-stone-800">Menu Lainnya</h3>
            </div>
            <button type="button"
                    onclick="toggleMobileMoreSheet(false)"
                    aria-label="Tutup menu lainnya"
                    class="w-7 h-7 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs font-extrabold flex items-center justify-center cursor-pointer">
                ✕
            </button>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <button type="button"
                    onclick="selectMobileMoreTab('komunitas')"
                    data-more-nav="komunitas"
                    class="mobile-more-item flex items-center gap-3 p-3 rounded-2xl bg-ivory-50/90 hover:bg-terracotta-50 border border-stone-200/80 text-left transition active:scale-[0.98] cursor-pointer">
                <span class="w-9 h-9 rounded-xl bg-white border border-stone-200/80 text-terracotta-500 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <span class="block text-xs font-extrabold text-stone-800 truncate">Komunitas</span>
                    <span class="block text-[10px] text-stone-500 truncate">Cerita & Artikel</span>
                </div>
            </button>

            <button type="button"
                    onclick="selectMobileMoreTab('jeda')"
                    data-more-nav="jeda"
                    class="mobile-more-item flex items-center gap-3 p-3 rounded-2xl bg-ivory-50/90 hover:bg-terracotta-50 border border-stone-200/80 text-left transition active:scale-[0.98] cursor-pointer">
                <span class="w-9 h-9 rounded-xl bg-white border border-stone-200/80 text-sage-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="8" y1="2" x2="8" y2="18"/>
                        <line x1="16" y1="6" x2="16" y2="22"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <span class="block text-xs font-extrabold text-stone-800 truncate">Jeda & Napas</span>
                    <span class="block text-[10px] text-stone-500 truncate">Grounding 5-4-3-2-1</span>
                </div>
            </button>

            <button type="button"
                    onclick="selectMobileMoreTab('jurnal')"
                    data-more-nav="jurnal"
                    class="mobile-more-item flex items-center gap-3 p-3 rounded-2xl bg-ivory-50/90 hover:bg-terracotta-50 border border-stone-200/80 text-left transition active:scale-[0.98] cursor-pointer">
                <span class="w-9 h-9 rounded-xl bg-white border border-stone-200/80 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <span class="block text-xs font-extrabold text-stone-800 truncate">Jurnal</span>
                    <span class="block text-[10px] text-stone-500 truncate">Catatan Refleksi</span>
                </div>
            </button>

            <button type="button"
                    onclick="selectMobileMoreTab('minigame')"
                    data-more-nav="minigame"
                    class="mobile-more-item flex items-center gap-3 p-3 rounded-2xl bg-ivory-50/90 hover:bg-terracotta-50 border border-stone-200/80 text-left transition active:scale-[0.98] cursor-pointer">
                <span class="w-9 h-9 rounded-xl bg-white border border-stone-200/80 text-terracotta-500 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="6" width="20" height="12" rx="4"/>
                        <path stroke-linecap="round" d="M6 12h4M8 10v4"/>
                        <circle cx="15" cy="11" r="1" fill="currentColor"/>
                        <circle cx="17.5" cy="13" r="1" fill="currentColor"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <span class="block text-xs font-extrabold text-stone-800 truncate">Mini Game</span>
                    <span class="block text-[10px] text-stone-500 truncate">Permainan Santai</span>
                </div>
            </button>
        </div>
    </div>
</div>

<!-- Bilah Navigasi Bawah Mobile (5 Kolom Simetris + Safe Area) -->
<nav id="mobile-bottom-nav"
     class="md:hidden fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-stone-200/90 z-40 px-1 pt-1.5 pb-[calc(0.375rem+env(safe-area-inset-bottom,0px))] grid grid-cols-5 items-center shadow-[0_-4px_18px_rgba(0,0,0,0.04)]"
     aria-label="Navigasi Bawah Mobile">
    <button type="button"
            onclick="selectMobilePrimaryTab('beranda')"
            data-nav="beranda"
            class="nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-1 text-terracotta-500 font-extrabold text-[10px] min-w-0 cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
        </svg>
        <span class="truncate max-w-full">Beranda</span>
    </button>

    <button type="button"
            onclick="selectMobilePrimaryTab('chat')"
            data-nav="chat"
            class="nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-1 text-stone-500 font-medium text-[10px] min-w-0 cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
        </svg>
        <span class="truncate max-w-full">Cerita</span>
    </button>

    <button type="button"
            onclick="selectMobilePrimaryTab('skrining')"
            data-nav="skrining"
            class="nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-1 text-stone-500 font-medium text-[10px] min-w-0 cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
            <rect x="9" y="3" width="6" height="4" rx="1"/>
        </svg>
        <span class="truncate max-w-full">Cek Diri</span>
    </button>

    <button type="button"
            onclick="selectMobilePrimaryTab('musik')"
            data-nav="musik"
            class="nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-1 text-stone-500 font-medium text-[10px] min-w-0 cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13"/>
            <circle cx="6" cy="18" r="3"/>
            <circle cx="18" cy="16" r="3"/>
        </svg>
        <span class="truncate max-w-full">Musik</span>
    </button>

    <button type="button"
            id="btn-mobile-more"
            onclick="toggleMobileMoreSheet()"
            aria-expanded="false"
            class="flex flex-col items-center justify-center gap-0.5 py-1 px-1 text-stone-500 font-medium text-[10px] min-w-0 cursor-pointer">
        <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <circle cx="5" cy="12" r="1.5" fill="currentColor"/>
            <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
            <circle cx="19" cy="12" r="1.5" fill="currentColor"/>
        </svg>
        <span class="truncate max-w-full">Lainnya</span>
    </button>
</nav>

<script>
(function () {
    const MORE_TABS = ['komunitas', 'jeda', 'jurnal', 'minigame'];

    window.toggleMobileMoreSheet = function (forceState) {
        const sheet = document.getElementById('mobile-more-sheet');
        const btn   = document.getElementById('btn-mobile-more');
        if (!sheet) return;

        const shouldOpen = typeof forceState === 'boolean'
            ? forceState
            : sheet.classList.contains('hidden');

        sheet.classList.toggle('hidden', !shouldOpen);
        if (btn) btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
    };

    window.selectMobilePrimaryTab = function (tabName) {
        window.toggleMobileMoreSheet(false);
        if (typeof window.switchTab === 'function') {
            window.switchTab(tabName);
        }
    };

    window.selectMobileMoreTab = function (tabName) {
        window.toggleMobileMoreSheet(false);
        if (typeof window.switchTab === 'function') {
            window.switchTab(tabName);
        }
    };

    function syncMobileMoreHighlight(activeTab) {
        const isMoreActive = MORE_TABS.includes(activeTab);
        const moreBtn = document.getElementById('btn-mobile-more');

        if (moreBtn) {
            moreBtn.classList.toggle('text-terracotta-500', isMoreActive);
            moreBtn.classList.toggle('font-extrabold', isMoreActive);
            moreBtn.classList.toggle('text-stone-500', !isMoreActive);
            moreBtn.classList.toggle('font-medium', !isMoreActive);
        }

        document.querySelectorAll('.mobile-more-item').forEach(item => {
            const isItemActive = item.dataset.moreNav === activeTab;
            item.classList.toggle('bg-terracotta-50', isItemActive);
            item.classList.toggle('border-terracotta-300', isItemActive);
            item.classList.toggle('bg-ivory-50/90', !isItemActive);
            item.classList.toggle('border-stone-200/80', !isItemActive);
        });
    }

    // Kaitkan otomatis ke window.switchTab setelah semua script selesai dimuat
    window.addEventListener('DOMContentLoaded', function () {
        if (typeof window.switchTab === 'function' && !window.switchTab.__mobileWrapped) {
            const origSwitchTab = window.switchTab;
            window.switchTab = function (tabName) {
                const res = origSwitchTab.apply(this, arguments);
                syncMobileMoreHighlight(tabName);
                window.toggleMobileMoreSheet(false);
                return res;
            };
            window.switchTab.__mobileWrapped = true;
        }
    });
})();
</script>