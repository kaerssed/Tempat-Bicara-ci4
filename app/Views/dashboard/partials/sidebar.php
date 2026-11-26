<aside class="hidden md:flex md:w-64 lg:w-72 fixed top-0 left-0 bottom-0 bg-white border-r border-stone-200/80 flex-col justify-between p-4 lg:p-5 z-30 overflow-y-auto" aria-label="Menu Utama">
    <div>
        <!-- Brand Logo -->
        <div class="flex items-center gap-3 mb-6 px-1">
            <div class="w-10 h-10 rounded-2xl brand-logo-box flex items-center justify-center text-white shadow-sm flex-shrink-0" aria-hidden="true">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6l2.5-3.5A8.5 8.5 0 1120.5 12 8.5 8.5 0 016.5 16.5L4 20z"/>
                </svg>
            </div>
            <div class="leading-tight">
                <span class="block font-extrabold text-lg text-terracotta-500 tracking-tight">Tempat</span>
                <span class="block font-extrabold text-lg text-stone-800 tracking-tight -mt-1">Bicara</span>
            </div>
        </div>

        <!-- Kartu Tombol Teman Cerita AI -->
        <button onclick="switchTab('chat')" class="w-full bg-terracotta-500 hover:bg-terracotta-600 text-white rounded-[26px] p-3.5 text-left mb-6 transition shadow-sm flex items-center gap-3 relative overflow-hidden group cursor-pointer">
            <span class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                    <path stroke-linecap="round" d="M8 9h8M8 13h5"/>
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="font-extrabold text-sm truncate">Teman Cerita AI</span>
                    <span class="inline-flex items-center gap-1 text-[11px] border border-white/45 bg-white/10 px-2 py-0.5 rounded-full font-bold flex-shrink-0">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                        </svg>
                        <span id="sidebar-quota"><?= $user['chat_quota'] ?>/<?= $user['max_chat_quota'] ?></span>
                    </span>
                </div>
                <span class="block text-[11px] text-white/90 mt-1 truncate">Kuota chat gratis periode ini</span>
            </div>
        </button>

        <!-- Navigasi Utama -->
        <nav class="space-y-1">
            <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2">UTAMA</p>
            <button onclick="switchTab('beranda')" data-nav="beranda"
                    class="nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-bold text-sm bg-terracotta-500 text-white shadow-sm transition cursor-pointer">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                <span class="truncate">Beranda</span>
            </button>

            <button onclick="switchTab('skrining')" data-nav="skrining"
                    class="nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-medium text-sm text-stone-600 hover:bg-stone-100 transition cursor-pointer">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                    <rect x="9" y="3" width="6" height="4" rx="1"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l2 2 4-4"/>
                </svg>
                <span class="truncate">Cek Kondisi (PHQ-9)</span>
            </button>

            <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2">FOKUS INTI</p>
            <button onclick="switchTab('komunitas')" data-nav="komunitas"
                    class="nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-medium text-sm text-stone-600 hover:bg-stone-100 transition cursor-pointer">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
                <span class="truncate">Komunitas & Artikel</span>
            </button>

            <button onclick="switchTab('musik')" data-nav="musik"
                    class="nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-medium text-sm text-stone-600 hover:bg-stone-100 transition cursor-pointer">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13"/>
                    <circle cx="6" cy="18" r="3"/>
                    <circle cx="18" cy="16" r="3"/>
                </svg>
                <span class="truncate">Musik</span>
            </button>

            <button onclick="switchTab('jeda')" data-nav="jeda"
                    class="nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-medium text-sm text-stone-600 hover:bg-stone-100 transition cursor-pointer">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="8" y1="2" x2="8" y2="18"/>
                    <line x1="16" y1="6" x2="16" y2="22"/>
                </svg>
                <span class="truncate">Jeda & Grounding</span>
            </button>

            <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2">LAINNYA</p>
            <button onclick="switchTab('jurnal')" data-nav="jurnal"
                    class="nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-medium text-sm text-stone-600 hover:bg-stone-100 transition cursor-pointer">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/>
                </svg>
                <span class="truncate">Jurnal</span>
            </button>

            <button onclick="switchTab('minigame')" data-nav="minigame"
                    class="nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-medium text-sm text-stone-600 hover:bg-stone-100 transition cursor-pointer">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <rect x="2" y="6" width="20" height="12" rx="4"/>
                    <path stroke-linecap="round" d="M6 12h4M8 10v4"/>
                    <circle cx="15" cy="11" r="1" fill="currentColor"/>
                    <circle cx="17.5" cy="13" r="1" fill="currentColor"/>
                </svg>
                <span class="truncate">Mini Game</span>
            </button>
        </nav>
    </div>
</aside>