<style>
    /* Tata letak Full-Screen untuk Tab Chat (Mobile & Desktop) */
    #tab-chat:not(.hidden) {
        position: fixed;
        top: 3.5rem; /* tinggi header mobile h-14 */
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 30;
        background-color: #ffffff;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    @media (min-width: 768px) {
        #tab-chat:not(.hidden) {
            top: 4rem; /* tinggi header desktop md:h-16 */
            left: 16rem; /* sejajar sidebar md:w-64 */
        }
    }

    @media (min-width: 1024px) {
        #tab-chat:not(.hidden) {
            left: 18rem; /* sejajar sidebar lg:w-72 */
            flex-direction: row;
        }
    }

    /* Pusatkan lebar konten pesan & welcome agar proporsional */
    #chat-box > * {
        width: 100%;
        max-width: 44rem;
        margin-left: auto;
        margin-right: auto;
    }

    /* Khusus Mobile: Saat Riwayat dibuka, naikkan stacking context #tab-chat agar menimpa Navbar Utama */
    @media (max-width: 1023px) {
        body.tb-history-drawer-open #tab-chat:not(.hidden) {
            z-index: 60 !important;
        }
        #chat-history-backdrop {
            z-index: 61 !important;
        }
        #chat-history-drawer {
            top: 0 !important;
            z-index: 62 !important;
        }
    }

    /* Panel Riwayat: Docked Sidebar Kanan di Desktop */
    @media (min-width: 1024px) {
        #chat-history-drawer {
            display: flex !important;
            position: static !important;
            width: 315px;
            max-width: none;
            height: 100%;
            box-shadow: none !important;
            z-index: 10;
        }
        #chat-history-backdrop {
            display: none !important;
        }
    }

    @media (min-width: 1280px) {
        #chat-history-drawer {
            width: 340px;
        }
    }

    /* Penyeragaman tampilan kartu sesi */
    #chat-session-list .chat-session-card {
        background-color: #ffffff;
        border: 1px solid rgba(231, 229, 228, 0.9);
        border-radius: 1rem;
        padding: 0.75rem 0.85rem;
        transition: all 0.18s ease;
    }
    #chat-session-list .chat-session-card:hover {
        border-color: rgba(217, 93, 57, 0.45);
        background-color: #FFFDFB;
    }
    #chat-session-list .chat-session-card.tb-session-active {
        background-color: #FDF3EF;
        border-color: rgba(217, 93, 57, 0.45);
        box-shadow: 0 2px 10px rgba(217, 93, 57, 0.08);
    }

    /* Sembunyikan widget melayang Misi Harian saat layar penuh Chat terbuka */
    body.tb-chat-fullscreen #daily-mission-wrapper {
        display: none !important;
    }
</style>

<section id="tab-chat" class="tab-content hidden">
    <!-- KOLOM UTAMA: RUANG OBROLAN -->
    <div class="flex-1 min-w-0 flex flex-col h-full bg-white">
        <!-- 1. SUB-HEADER CHAT -->
        <div class="flex-shrink-0 bg-white/95 backdrop-blur-md border-b border-stone-200/80 px-3.5 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-2 z-10">
            <div class="flex items-center gap-2 min-w-0">
                <img src="assets/sora_3d.jpg"
                     alt="Sora"
                     class="w-8 h-8 rounded-full object-cover border border-pink-200/80 bg-pink-50 flex-shrink-0">
                <div class="min-w-0">
                    <h2 class="font-extrabold text-[13px] sm:text-base text-stone-800 tracking-tight truncate">
                        Obrolan dengan Sora
                    </h2>
                </div>
            </div>

            <div class="flex items-center gap-1.5 flex-shrink-0">
                <span class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-terracotta-50/80 border border-terracotta-100 text-[11px] font-bold text-terracotta-600">
                    <span class="w-1.5 h-1.5 rounded-full bg-terracotta-500 animate-pulse"></span>
                    <span>Ruang Cerita Empatik</span>
                </span>

                <!-- Tombol + Chat Baru (Mobile / Tablet) -->
                <button type="button"
                        onclick="startNewChat()"
                        title="Mulai Chat Baru"
                        aria-label="Chat Baru"
                        class="lg:hidden inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white text-[11px] sm:text-xs font-extrabold shadow-2xs transition min-h-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Chat Baru</span>
                </button>

                <!-- Tombol Riwayat Percakapan (Mobile / Tablet) -->
                <button type="button"
                        onclick="openChatHistoryDrawer()"
                        title="Riwayat Percakapan"
                        aria-label="Riwayat Percakapan"
                        class="lg:hidden relative w-9 h-9 rounded-xl bg-stone-100/80 hover:bg-stone-200/70 active:scale-95 text-stone-600 flex items-center justify-center transition min-h-0 cursor-pointer">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                        <path d="M3 3v5h5"/>
                        <path d="M12 7v5l4 2"/>
                    </svg>
                    <span id="chat-history-dot"
                          class="<?= !empty($chatSessions) ? '' : 'hidden' ?> absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-terracotta-500 ring-2 ring-white"></span>
                </button>
            </div>
        </div>

        <!-- 2. AREA PERCAKAPAN -->
        <div id="chat-box" class="flex-1 overflow-y-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4 bg-gradient-to-b from-[#FFFDFB] via-white to-white">
            <div id="chat-welcome" class="flex flex-col items-center text-center pt-2 pb-4 space-y-4">
                <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-full p-1.5 bg-gradient-to-b from-pink-100/80 via-terracotta-50 to-white border border-pink-200/60 shadow-sm">
                    <img src="assets/sora_3d.jpg"
                         alt="Sora"
                         class="w-full h-full rounded-full object-cover">
                </div>

                <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-stone-200/90 shadow-2xs text-terracotta-500 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                    </svg>
                    <span>SORA SIAP MENDENGARKAN</span>
                </div>

                <div class="space-y-2 max-w-md mx-auto px-1">
                    <h3 class="text-2xl sm:text-[28px] font-extrabold text-stone-900 tracking-tight leading-tight">
                        Cerita saja, mulai dari mana pun.
                    </h3>
                    <p class="text-[13px] sm:text-sm text-stone-500 leading-relaxed">
                        Tak perlu merangkai kata yang sempurna. Tulis apa yang sedang kamu rasakan atau pilih satu titik awal di bawah.
                    </p>
                </div>

                <div class="w-full pt-2 space-y-2.5 text-left">
                    <p class="text-center text-[10px] sm:text-[11px] font-extrabold uppercase tracking-[0.14em] text-stone-400 pb-1">
                        MULAI DENGAN SATU LANGKAH KECIL
                    </p>

                    <button type="button"
                            onclick="fillChatPrompt('Pagi ini aku ingin mulai dengan lebih tenang. Bantu aku bikin rencana 3 langkah kecil untuk hari ini.')"
                            class="w-full p-4 rounded-2xl bg-white hover:bg-terracotta-50/40 active:scale-[0.99] border border-stone-200/80 hover:border-terracotta-300 text-[13px] sm:text-sm font-medium text-stone-700 leading-relaxed shadow-2xs transition cursor-pointer">
                        Pagi ini aku ingin mulai dengan lebih tenang. Bantu aku bikin rencana 3 langkah kecil untuk hari ini.
                    </button>

                    <button type="button"
                            onclick="fillChatPrompt('Aku lagi blank banget buat mulai tugas dan pikiran rasanya penuh. Temani aku ngobrol pelan-pelan.')"
                            class="w-full p-4 rounded-2xl bg-white hover:bg-terracotta-50/40 active:scale-[0.99] border border-stone-200/80 hover:border-terracotta-300 text-[13px] sm:text-sm font-medium text-stone-700 leading-relaxed shadow-2xs transition cursor-pointer">
                        Aku lagi blank banget buat mulai tugas dan pikiran rasanya penuh. Temani aku ngobrol pelan-pelan.
                    </button>

                    <button type="button"
                            onclick="fillChatPrompt('Hari ini rasanya capek banget secara emosional dan aku cuma butuh ruang untuk didengarkan.')"
                            class="w-full p-4 rounded-2xl bg-white hover:bg-terracotta-50/40 active:scale-[0.99] border border-stone-200/80 hover:border-terracotta-300 text-[13px] sm:text-sm font-medium text-stone-700 leading-relaxed shadow-2xs transition cursor-pointer">
                        Hari ini rasanya capek banget secara emosional dan aku cuma butuh ruang untuk didengarkan.
                    </button>
                </div>
            </div>
        </div>

        <!-- 3. KOLOM INPUT PESAN BAWAH -->
        <div class="flex-shrink-0 bg-white/95 backdrop-blur-md border-t border-stone-100 px-3.5 sm:px-6 lg:px-8 pt-2.5"
             style="padding-bottom: calc(0.85rem + env(safe-area-inset-bottom, 0px));">
            <form id="chat-form"
                  class="max-w-2xl mx-auto flex items-center gap-2 bg-stone-50 focus-within:bg-white border border-stone-200/90 focus-within:border-terracotta-400 focus-within:ring-4 focus-within:ring-terracotta-500/10 rounded-[26px] pl-4 pr-2 py-2 shadow-xs transition">
                <input type="hidden" id="chat-session-id" value="0">
                <input type="text"
                       id="chat-input"
                       placeholder="Ceritakan yang sedang kamu rasakan..."
                       class="flex-1 min-w-0 bg-transparent border-none focus:outline-none focus:ring-0 text-sm text-stone-800 placeholder:text-stone-400"
                       required
                       autocomplete="off">

                <button type="submit"
                        id="btn-send"
                        aria-label="Kirim pesan"
                        class="w-9 h-9 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white flex items-center justify-center shadow-sm transition min-h-0 flex-shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"/>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- BACKDROP KHUSUS MOBILE SAAT DRAWER RIWAYAT DIBUKA -->
    <div id="chat-history-backdrop"
         onclick="closeChatHistoryDrawer()"
         class="hidden fixed inset-0 bg-stone-900/45 backdrop-blur-[1px] transition-opacity lg:hidden"></div>

    <!-- 4. SIDEBAR RIWAYAT PERCAKAPAN (DOCKED KANAN DI DESKTOP, OVERLAY DRAWER DI MOBILE) -->
    <aside id="chat-history-drawer"
           aria-label="Riwayat Percakapan"
           class="hidden fixed top-0 right-0 bottom-0 w-[86vw] max-w-sm bg-[#FCFBF9] border-l border-stone-200/90 shadow-2xl flex-col flex-shrink-0">

        <!-- Header Panel Percakapan + Tombol Kembali / Silang -->
        <div class="px-4 h-14 border-b border-stone-200/80 bg-white flex items-center justify-between gap-2 flex-shrink-0">
            <div class="flex items-center gap-2 min-w-0">
                <button type="button"
                        onclick="closeChatHistoryDrawer()"
                        aria-label="Kembali ke Obrolan"
                        class="lg:hidden w-8 h-8 rounded-xl bg-stone-100 hover:bg-stone-200/80 active:scale-95 text-stone-700 flex items-center justify-center transition min-h-0 flex-shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                </button>
                <h3 class="font-extrabold text-[15px] text-stone-800 tracking-tight truncate">Percakapan</h3>
                <span id="session-count-badge" class="px-2 py-0.5 rounded-full bg-stone-100 text-[11px] font-extrabold text-stone-600 flex-shrink-0">
                    <?= count($chatSessions) ?> sesi
                </span>
            </div>

            <button type="button"
                    onclick="closeChatHistoryDrawer()"
                    aria-label="Tutup Riwayat"
                    class="lg:hidden w-8 h-8 rounded-full bg-stone-100 hover:bg-red-50 hover:text-red-600 active:scale-95 text-stone-600 flex items-center justify-center text-sm font-extrabold transition min-h-0 flex-shrink-0 cursor-pointer">
                ✕
            </button>
        </div>

        <!-- Tombol Utama + Chat Baru -->
        <div class="px-4 pt-3.5 pb-3">
            <button type="button"
                    onclick="startNewChat(); closeChatHistoryDrawer();"
                    class="w-full py-2.5 px-4 rounded-xl bg-terracotta-500 hover:bg-terracotta-600 active:scale-[0.99] text-white text-xs sm:text-[13px] font-extrabold flex items-center justify-center gap-2 shadow-sm shadow-terracotta-500/20 transition cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>Chat Baru</span>
            </button>
        </div>

        <!-- Filter Navigasi Riwayat & Favorit -->
        <div class="px-3 pb-3 border-b border-stone-200/80 space-y-1">
            <button type="button"
                    id="btn-filter-all"
                    onclick="setChatHistoryFilter('all')"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl bg-terracotta-50 text-terracotta-600 text-xs font-extrabold transition min-h-0 cursor-pointer">
                <span class="flex items-center gap-2.5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                        <path d="M3 3v5h5"/>
                        <path d="M12 7v5l4 2"/>
                    </svg>
                    <span>Riwayat</span>
                </span>
            </button>

            <button type="button"
                    id="btn-filter-fav"
                    onclick="setChatHistoryFilter('favorite')"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-stone-600 hover:bg-stone-100 text-xs font-bold transition min-h-0 cursor-pointer">
                <span class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                    <span>Favorit</span>
                </span>
            </button>
        </div>

        <!-- Daftar Sesi Percakapan -->
        <div id="chat-session-list" class="flex-1 overflow-y-auto p-3.5 space-y-2.5">
            <?php if (empty($chatSessions)): ?>
                <p id="chat-empty-state" class="text-xs text-stone-500 py-8 text-center">Belum ada riwayat percakapan tersimpan.</p>
            <?php else: ?>
                <?php foreach ($chatSessions as $sess): ?>
                    <div data-session-id="<?= (int)$sess['id'] ?>"
                         class="chat-session-card flex items-center justify-between gap-2.5">
                        <button type="button"
                                onclick="loadChatSession(<?= (int)$sess['id'] ?>); closeChatHistoryDrawer();"
                                class="flex items-center gap-2.5 text-left flex-1 min-w-0 min-h-0 cursor-pointer">
                            <span class="w-8 h-8 rounded-xl bg-stone-100 text-stone-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-xs text-stone-800 truncate">
                                    <?= $sess['is_favorite'] ? '⭐ ' : '' ?><?= htmlspecialchars($sess['title']) ?>
                                </p>
                                <span class="text-[10.5px] text-stone-400 mt-0.5 block truncate">
                                    <?= date('d M, H:i', strtotime($sess['created_at'])) ?> WIB
                                </span>
                            </div>
                        </button>
                        <div class="flex items-center gap-0.5 flex-shrink-0">
                            <button type="button"
                                    onclick="toggleFavoriteSession(<?= (int)$sess['id'] ?>, this)"
                                    title="Favorit"
                                    class="w-7 h-7 flex items-center justify-center text-xs rounded-lg hover:bg-stone-100 min-h-0 cursor-pointer">
                                <?= $sess['is_favorite'] ? '💛' : '🤍' ?>
                            </button>
                            <button type="button"
                                    onclick="deleteChatSession(<?= (int)$sess['id'] ?>, this)"
                                    title="Hapus"
                                    class="w-7 h-7 flex items-center justify-center text-xs rounded-lg hover:bg-red-50 text-red-500 min-h-0 cursor-pointer">
                                🗑️
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </aside>
</section>

<script>
let tbCurrentHistoryFilter = 'all';

function fillChatPrompt(text) {
    const input = document.getElementById('chat-input');
    if (!input) return;
    input.value = text;
    input.focus();
}

function openChatHistoryDrawer() {
    if (window.innerWidth >= 1024) return;
    const drawer   = document.getElementById('chat-history-drawer');
    const backdrop = document.getElementById('chat-history-backdrop');
    document.body.classList.add('tb-history-drawer-open');
    if (drawer) {
        drawer.classList.remove('hidden');
        drawer.classList.add('flex');
    }
    if (backdrop) backdrop.classList.remove('hidden');
}

function closeChatHistoryDrawer() {
    const drawer   = document.getElementById('chat-history-drawer');
    const backdrop = document.getElementById('chat-history-backdrop');
    document.body.classList.remove('tb-history-drawer-open');
    if (drawer) {
        drawer.classList.add('hidden');
        drawer.classList.remove('flex');
    }
    if (backdrop) backdrop.classList.add('hidden');
}

function setChatHistoryFilter(mode) {
    tbCurrentHistoryFilter = mode;
    const btnAll = document.getElementById('btn-filter-all');
    const btnFav = document.getElementById('btn-filter-fav');

    if (btnAll && btnFav) {
        if (mode === 'all') {
            btnAll.className = 'w-full flex items-center justify-between px-3 py-2 rounded-xl bg-terracotta-50 text-terracotta-600 text-xs font-extrabold transition min-h-0 cursor-pointer';
            btnFav.className = 'w-full flex items-center justify-between px-3 py-2 rounded-xl text-stone-600 hover:bg-stone-100 text-xs font-bold transition min-h-0 cursor-pointer';
        } else {
            btnFav.className = 'w-full flex items-center justify-between px-3 py-2 rounded-xl bg-terracotta-50 text-terracotta-600 text-xs font-extrabold transition min-h-0 cursor-pointer';
            btnAll.className = 'w-full flex items-center justify-between px-3 py-2 rounded-xl text-stone-600 hover:bg-stone-100 text-xs font-bold transition min-h-0 cursor-pointer';
        }
    }

    applyChatHistoryFilter();
}

function applyChatHistoryFilter() {
    const sessionList = document.getElementById('chat-session-list');
    if (!sessionList) return;

    const cards = sessionList.querySelectorAll('.chat-session-card');
    let visibleCount = 0;

    cards.forEach((card) => {
        const text = card.textContent || '';
        const isFav = text.includes('💛') || text.includes('⭐');
        const shouldShow = (tbCurrentHistoryFilter === 'all') || isFav;
        card.style.display = shouldShow ? '' : 'none';
        if (shouldShow) visibleCount++;
    });

    const favEmpty = document.getElementById('chat-fav-empty-state');
    if (tbCurrentHistoryFilter === 'favorite' && cards.length > 0 && visibleCount === 0) {
        if (!favEmpty) {
            const p = document.createElement('p');
            p.id = 'chat-fav-empty-state';
            p.className = 'text-xs text-stone-500 py-8 text-center';
            p.textContent = 'Belum ada percakapan favorit.';
            sessionList.appendChild(p);
        }
    } else if (favEmpty) {
        favEmpty.remove();
    }
}

function highlightActiveChatSession() {
    const activeId = String(document.getElementById('chat-session-id')?.value || '0');
    document.querySelectorAll('#chat-session-list .chat-session-card').forEach((card) => {
        const attrId = card.getAttribute('data-session-id');
        const loadBtn = card.querySelector('button[onclick*="loadChatSession"]');
        const onclickStr = loadBtn ? (loadBtn.getAttribute('onclick') || '') : '';
        const match = onclickStr.match(/loadChatSession\((\d+)\)/);
        const cardId = attrId || (match ? match[1] : '');

        if (activeId !== '0' && cardId === activeId) {
            card.classList.add('tb-session-active');
        } else {
            card.classList.remove('tb-session-active');
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const sessionList = document.getElementById('chat-session-list');
    const sessionInput = document.getElementById('chat-session-id');

    if (sessionList) {
        sessionList.addEventListener('click', (e) => {
            const btn = e.target.closest('button');
            if (!btn) return;
            const onclickAttr = btn.getAttribute('onclick') || '';
            if (onclickAttr.includes('loadChatSession')) {
                closeChatHistoryDrawer();
                setTimeout(highlightActiveChatSession, 80);
            } else if (onclickAttr.includes('toggleFavoriteSession')) {
                setTimeout(applyChatHistoryFilter, 120);
            }
        });

        let isSyncingList = false;
        const syncSessionListState = () => {
            if (isSyncingList) return;
            isSyncingList = true;

            const cards      = sessionList.querySelectorAll('.chat-session-card');
            const historyDot = document.getElementById('chat-history-dot');

            if (cards.length > 0) {
                Array.from(sessionList.children).forEach((child) => {
                    if (!child.classList.contains('chat-session-card') && child.id !== 'chat-fav-empty-state') {
                        child.remove();
                    }
                });
                if (historyDot) historyDot.classList.remove('hidden');
            } else {
                const favEmpty = document.getElementById('chat-fav-empty-state');
                if (favEmpty) favEmpty.remove();
                if (sessionList.children.length === 0) {
                    const p = document.createElement('p');
                    p.id = 'chat-empty-state';
                    p.className = 'text-xs text-stone-500 py-8 text-center';
                    p.textContent = 'Belum ada riwayat percakapan tersimpan.';
                    sessionList.appendChild(p);
                }
                if (historyDot) historyDot.classList.add('hidden');
            }

            applyChatHistoryFilter();
            highlightActiveChatSession();
            isSyncingList = false;
        };

        syncSessionListState();
        const listObserver = new MutationObserver(syncSessionListState);
        listObserver.observe(sessionList, { childList: true, subtree: true, characterData: true });
    }

    if (sessionInput) {
        const idObserver = new MutationObserver(highlightActiveChatSession);
        idObserver.observe(sessionInput, { attributes: true, attributeFilter: ['value'] });
    }

    const chatTab = document.getElementById('tab-chat');
    if (chatTab) {
        const syncChatFullscreenState = () => {
            const isOpen = !chatTab.classList.contains('hidden');
            document.body.classList.toggle('tb-chat-fullscreen', isOpen);
            if (!isOpen) {
                closeChatHistoryDrawer();
            } else {
                highlightActiveChatSession();
            }
        };
        syncChatFullscreenState();
        const mo = new MutationObserver(syncChatFullscreenState);
        mo.observe(chatTab, { attributes: true, attributeFilter: ['class'] });
    }

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            document.body.classList.remove('tb-history-drawer-open');
        }
    });
});
</script>