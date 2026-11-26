<?php
$menuGroups = [
    'UTAMA' => [
        ['id' => 'beranda', 'label' => 'Beranda', 'icon' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>'],
    ],
    'FOKUS INTI' => [
        ['id' => 'skrining',  'label' => 'Skrining PHQ-9',  'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3L22 4"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>'],
        ['id' => 'musik',     'label' => 'Musik Relaksasi', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>'],
        ['id' => 'komunitas', 'label' => 'Komunitas',       'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 010 7.75"/>'],
        ['id' => 'jeda',      'label' => 'Jeda Napas',      'icon' => '<circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>'],
    ],
    'LAINNYA' => [
        ['id' => 'jurnal',   'label' => 'Jurnal Refleksi', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path stroke-linecap="round" stroke-linejoin="round" d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>'],
        ['id' => 'minigame', 'label' => 'Mini Game',       'icon' => '<rect x="2" y="6" width="20" height="12" rx="4"/><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><circle cx="15" cy="11" r="1"/><circle cx="17" cy="13" r="1"/>'],
    ],
];
?>

<style>
    #tb-main-header {
        position: fixed !important;
        top: 0 !important;
        left: 0;
        right: 0 !important;
        z-index: 50 !important;
    }
    @media (min-width: 768px) {
        #tb-main-header {
            left: 16rem !important; /* sejajar md:ml-64 */
        }
    }
    @media (min-width: 1024px) {
        #tb-main-header {
            left: 18rem !important; /* sejajar lg:ml-72 */
        }
    }
</style>

<header id="tb-main-header" class="fixed top-0 left-0 right-0 md:left-64 lg:left-72 z-50 bg-white/95 backdrop-blur-md border-b border-stone-200/80 px-4 sm:px-6 md:px-8 h-14 md:h-16 flex items-center justify-between gap-2 shadow-[0_2px_12px_rgba(28,25,23,0.03)]">

    <!-- MOBILE HEADER: KIRI HAMBURGER | TENGAH LOGO | KANAN AVATAR AKUN -->
    <div class="flex md:hidden items-center justify-between w-full">
        <!-- Kiri: Tombol Hamburger / Close -->
        <button type="button"
                id="tb-mobile-menu-btn"
                onclick="toggleMobileDrawer()"
                aria-label="Buka Menu"
                aria-expanded="false"
                class="w-9 h-9 rounded-xl hover:bg-stone-100 active:scale-95 text-stone-700 flex items-center justify-center transition min-h-0 cursor-pointer">
            <svg id="tb-icon-hamburger" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="4" y1="7" x2="20" y2="7"/>
                <line x1="4" y1="12" x2="20" y2="12"/>
                <line x1="4" y1="17" x2="20" y2="17"/>
            </svg>
            <svg id="tb-icon-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <!-- Tengah: Logo Brand Tempat Bicara -->
        <button type="button" onclick="handleMobileNavSelect('beranda')" aria-label="Beranda Tempat Bicara"
                class="inline-flex items-center gap-2 focus:outline-none min-h-0 cursor-pointer">
            <div class="w-8 h-8 rounded-xl brand-logo-box text-white flex items-center justify-center shadow-xs">
                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 4.5c-4.42 0-8 3.25-8 7.25 0 1.77.7 3.4 1.87 4.66L4.75 19.5l3.38-1.13A8.6 8.6 0 0 0 12 19c4.42 0 8-3.25 8-7.25S16.42 4.5 12 4.5z"/>
                    <line x1="9.2" y1="10.75" x2="14.8" y2="10.75"/>
                    <line x1="9.2" y1="13.5" x2="13" y2="13.5"/>
                </svg>
            </div>
            <span class="font-extrabold text-sm text-stone-800 tracking-tight">
                Tempat <span class="text-terracotta-500">Bicara</span>
            </span>
        </button>

        <!-- Kanan: Avatar Profil (Membuka Dropdown Akun) -->
        <button type="button" onclick="closeMobileDrawer(); toggleAccountMenu(event);" aria-label="Menu Akun"
                class="w-9 h-9 rounded-full bg-terracotta-50 border border-terracotta-200/80 p-0.5 flex items-center justify-center shadow-2xs min-h-0 cursor-pointer">
            <span class="w-full h-full rounded-full bg-terracotta-500 text-white font-extrabold text-xs flex items-center justify-center overflow-hidden">
                <?php if ($hasAvatar): ?>
                    <img src="<?= htmlspecialchars($user['avatar']) ?>?v=<?= time() ?>" alt="Foto Profil" class="w-full h-full object-cover">
                <?php else: ?>
                    <?= $userInitial ?>
                <?php endif; ?>
            </span>
        </button>
    </div>

    <!-- DESKTOP HEADER: SEARCH + KUOTA + LEVEL + TEMA + AKUN -->
    <div id="global-search-wrapper" class="relative hidden md:block flex-1 max-w-md">
        <div class="relative flex items-center">
            <svg id="global-search-icon" class="w-4 h-4 text-stone-400 absolute left-3.5 pointer-events-none transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="11" cy="11" r="7"/>
                <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
            </svg>
            <input type="text"
                   id="global-search-input"
                   autocomplete="off"
                   placeholder="Cari artikel, musik, atau menu..."
                   aria-label="Cari artikel, musik, atau menu"
                   class="w-full pl-10 pr-9 py-2 rounded-full bg-ivory-50/90 hover:bg-white focus:bg-white border border-stone-200/90 focus:border-terracotta-400 focus:ring-4 focus:ring-terracotta-500/10 text-xs sm:text-sm text-stone-800 placeholder:text-stone-400 outline-none transition min-h-0">
            <button type="button"
                    id="global-search-clear"
                    onclick="clearGlobalSearch()"
                    aria-label="Hapus pencarian"
                    class="hidden absolute right-2.5 w-5 h-5 rounded-full bg-stone-200/80 hover:bg-stone-300 text-stone-600 text-[10px] font-extrabold items-center justify-center transition min-h-0 cursor-pointer">
                ✕
            </button>
        </div>

        <div id="global-search-dropdown"
             class="hidden absolute left-0 mt-2.5 w-[420px] max-w-[calc(100vw-2rem)] max-h-[72vh] overflow-y-auto bg-white rounded-[26px] shadow-2xl border border-stone-200/90 py-2.5 z-50">
        </div>
    </div>

    <div class="flex items-center gap-2 ml-auto flex-shrink-0">
        <!-- Pill Kuota Chat Harian (Desktop) -->
        <div class="relative group hidden md:block" id="quota-info-wrapper">
            <button type="button"
                    onclick="toggleQuotaPopover(event)"
                    aria-label="Info Kuota Chat Harian"
                    title="Kuota chat di-reset otomatis setiap hari pukul 00:00 WIB"
                    class="flex items-center gap-1.5 bg-terracotta-50 hover:bg-terracotta-100/80 border border-terracotta-200/80 text-terracotta-600 px-3 py-1.5 rounded-full text-xs font-extrabold transition min-h-0 cursor-pointer">
                <svg class="w-3.5 h-3.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                </svg>
                <span id="header-quota" class="tabular-nums"><?= $user['chat_quota'] ?>/<?= $user['max_chat_quota'] ?></span>
                <span class="hidden lg:inline-flex items-center gap-1 text-[11px] font-semibold text-terracotta-600/85 pl-1 border-l border-terracotta-200">
                    Reset tiap hari
                </span>
            </button>

            <div id="quota-info-popover"
                 class="hidden group-hover:block absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-stone-200/90 p-3.5 z-50 text-left animate-modal">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-terracotta-600">
                        KUOTA TEMAN CERITA AI
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-terracotta-50 text-terracotta-600 text-[10px] font-extrabold">
                        Reset Harian
                    </span>
                </div>
                <p class="text-xs font-bold text-stone-800">
                    Sisa <span id="popover-quota-remaining"><?= (int)$user['chat_quota'] ?></span> dari <?= (int)$user['max_chat_quota'] ?> pesan hari ini
                </p>
                <p class="text-[11px] text-stone-500 leading-relaxed mt-1">
                    Kuota chat gratis otomatis di-<strong class="font-semibold text-stone-700">reset penuh setiap hari</strong> pukul <strong class="font-semibold text-stone-700">00:00 WIB</strong>.
                </p>
            </div>
        </div>

        <!-- Pill Level & EXP (Desktop) -->
        <button type="button"
                id="header-level-pill"
                onclick="openLevelProgressModal()"
                title="Lihat Detail Level & Riwayat EXP"
                aria-label="Lihat Detail Level dan EXP"
                class="hidden md:flex items-center gap-1.5 bg-amber-50/95 hover:bg-amber-100/90 border border-amber-200/90 text-amber-900 px-3.5 py-1.5 rounded-full text-xs font-extrabold shadow-2xs transition-all duration-300 min-h-0 cursor-pointer">
            <svg class="w-3.5 h-3.5 text-amber-500 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="12" cy="8" r="6"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"/>
            </svg>
            <span id="header-level" class="whitespace-nowrap">Lv.<?= $userLevel ?></span>
            <span class="text-amber-400">•</span>
            <span id="header-exp" class="whitespace-nowrap"><?= $userExp ?> EXP</span>
        </button>

        <!-- Dropdown Pemilih Tema Dashboard (Berbagi Mobile & Desktop) -->
        <div class="relative" id="theme-menu-wrapper">
            <button type="button" onclick="toggleThemeMenu(event)" id="theme-menu-btn"
                    title="Tema Dashboard" aria-label="Tema Dashboard" aria-expanded="false"
                    class="hidden md:flex items-center justify-center gap-1.5 bg-white hover:bg-stone-50 border border-stone-200/90 text-stone-600 px-3 py-1.5 rounded-full text-xs font-bold transition min-h-0 cursor-pointer shadow-2xs">
                <svg class="w-4 h-4 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 119-9c0 2.5-1.8 4-4 4h-1.5a1.5 1.5 0 00-1.5 1.5c0 .4.2.8.4 1.1.3.4.4.8.4 1.2 0 .7-.6 1.2-1.3 1.2H12z"/>
                    <circle cx="7.5" cy="10.5" r="1" fill="currentColor"/>
                    <circle cx="10.5" cy="7.5" r="1" fill="currentColor"/>
                    <circle cx="14.5" cy="7.5" r="1" fill="currentColor"/>
                    <circle cx="16.5" cy="11" r="1" fill="currentColor"/>
                </svg>
                <svg class="w-4 h-4 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.37 2.63L14 7l-1.59-1.59a2 2 0 00-2.82 0L8 7l9 9 1.59-1.59a2 2 0 000-2.82L17 10l4.37-4.37a2.12 2.12 0 10-3-3z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 8c-2 3-4 3.5-7 4l8 10c2-1 6-5 6-7"/>
                </svg>
            </button>

            <div id="theme-dropdown" class="hidden fixed md:absolute right-3 md:right-0 top-14 md:top-auto md:mt-2 w-72 max-w-[calc(100vw-1.5rem)] bg-white rounded-3xl shadow-2xl border border-stone-200/90 p-4 z-50 animate-modal">
                <div class="flex items-center justify-between px-1 pb-2.5">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-stone-400">TEMA DASHBOARD</span>
                    <span id="theme-unlocked-counter" class="text-[11px] font-bold text-stone-400"></span>
                </div>
                <div id="theme-options-list" class="space-y-1.5"></div>
                <button type="button" onclick="openMissionsFromTheme()"
                        class="mt-3 w-full text-left px-3.5 py-2.5 rounded-2xl bg-amber-50/90 hover:bg-amber-100/80 border border-amber-200/70 text-[11px] text-amber-900 transition min-h-0 cursor-pointer">
                    Buka tema baru dengan mengumpulkan EXP di <strong class="font-extrabold underline">Misi Harian</strong>
                </button>
            </div>
        </div>

        <!-- Dropdown Akun Saya (Berbagi Mobile & Desktop) -->
        <div class="relative" id="account-menu-wrapper">
            <button type="button" onclick="toggleAccountMenu(event)" aria-expanded="false" id="account-menu-btn"
                    class="hidden md:flex items-center gap-1 bg-terracotta-50 border border-terracotta-100 px-2.5 py-1.5 rounded-full min-h-0 cursor-pointer">
                <span id="header-avatar-wrap" class="w-7 h-7 rounded-full bg-terracotta-500 text-white font-extrabold text-xs flex items-center justify-center overflow-hidden">
                    <?php if ($hasAvatar): ?>
                        <img src="<?= htmlspecialchars($user['avatar']) ?>?v=<?= time() ?>" alt="Foto Profil" class="w-full h-full object-cover">
                    <?php else: ?>
                        <?= $userInitial ?>
                    <?php endif; ?>
                </span>
                <span class="text-xs text-stone-500 pr-1">▾</span>
            </button>

            <div id="account-dropdown" class="hidden fixed md:absolute right-3 md:right-0 top-14 md:top-auto md:mt-2 w-60 max-w-[calc(100vw-1.5rem)] bg-white rounded-2xl shadow-xl border border-stone-200/90 py-2 z-50 text-xs">
                <div class="px-4 py-2.5 border-b border-stone-100">
                    <p class="font-extrabold text-stone-800 truncate" id="dropdown-user-name"><?= htmlspecialchars($user['nama']) ?></p>
                    <p class="text-[11px] text-stone-500 truncate" id="dropdown-user-email"><?= htmlspecialchars($user['email']) ?></p>
                </div>
                <button type="button" onclick="openLevelProgressModal()" class="w-full text-left px-4 py-2.5 hover:bg-ivory-50 font-semibold text-stone-700 flex items-center gap-2.5 min-h-0">
                    <svg class="w-4 h-4 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="6"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"/>
                    </svg>
                    <span>Level <?= $userLevel ?> • <?= $userExp ?> EXP</span>
                </button>
                <button type="button" onclick="toggleMissionWidget(true)" class="w-full text-left px-4 py-2.5 hover:bg-ivory-50 font-semibold text-stone-700 flex items-center gap-2.5 min-h-0">
                    <svg class="w-4 h-4 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V4H7v8z"/>
                    </svg>
                    <span>Misi Harian</span>
                </button>
                <button type="button" onclick="toggleThemeMenu(event)" class="md:hidden w-full text-left px-4 py-2.5 hover:bg-ivory-50 font-semibold text-stone-700 flex items-center gap-2.5 min-h-0">
                    <svg class="w-4 h-4 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 119-9c0 2.5-1.8 4-4 4h-1.5a1.5 1.5 0 00-1.5 1.5c0 .4.2.8.4 1.1.3.4.4.8.4 1.2 0 .7-.6 1.2-1.3 1.2H12z"/>
                    </svg>
                    <span>Tema Dashboard</span>
                </button>
                <button type="button" onclick="openMoodModal()" class="w-full text-left px-4 py-2.5 hover:bg-ivory-50 font-semibold text-stone-700 flex items-center gap-2.5 min-h-0">
                    <svg class="w-4 h-4 text-terracotta-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                    </svg>
                    <span>Check-in Mood Hari Ini</span>
                </button>
                <button type="button" onclick="openAccountModal('modal-edit-profile')" class="w-full text-left px-4 py-2.5 hover:bg-ivory-50 font-semibold text-stone-700 flex items-center gap-2.5 min-h-0">
                    <svg class="w-4 h-4 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 20v-1a6 6 0 0112 0v1"/>
                    </svg>
                    <span>Edit Profil</span>
                </button>
                <button type="button" onclick="openAccountModal('modal-change-password')" class="w-full text-left px-4 py-2.5 hover:bg-ivory-50 font-semibold text-stone-700 flex items-center gap-2.5 min-h-0">
                    <svg class="w-4 h-4 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path stroke-linecap="round" d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                    <span>Ganti Password</span>
                </button>
                <div class="border-t border-stone-100 mt-1 pt-1">
                    <a href="logout.php" class="w-full px-4 py-2.5 hover:bg-red-50 font-bold text-red-600 flex items-center gap-2.5 min-h-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
                        </svg>
                        <span>Keluar</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- SPACER PENGGANTI TINGGI FIXED HEADER AGAR KONTEN UTAMA TIDAK TERTUTUP -->
<div class="h-14 md:h-16 w-full flex-shrink-0" aria-hidden="true"></div>

<!-- BACKDROP GELAP SAAT SIDE DRAWER TERBUKA -->
<div id="tb-drawer-backdrop"
     onclick="closeMobileDrawer()"
     class="hidden fixed inset-x-0 top-14 bottom-0 z-40 bg-stone-900/35 backdrop-blur-[1px] transition-opacity md:hidden"></div>

<!-- SIDE DRAWER KIRI MOBILE -->
<aside id="tb-mobile-drawer"
       aria-label="Navigasi Mobile"
       class="hidden fixed left-0 top-14 bottom-0 z-50 w-[268px] max-w-[82vw] bg-white border-r border-stone-200/80 shadow-2xl flex flex-col justify-between px-3.5 py-4 overflow-y-auto md:hidden">

    <div class="space-y-4">
        <!-- Kartu Pintas Utama: Teman Cerita AI + Kuota -->
        <button type="button"
                onclick="handleMobileNavSelect('chat')"
                class="w-full text-left rounded-2xl p-3.5 bg-gradient-to-r from-[#E05344] to-[#D95D39] text-white shadow-md shadow-[#D95D39]/25 active:scale-[0.99] transition min-h-0 cursor-pointer">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="font-extrabold text-[13px] leading-tight truncate">Teman Cerita AI</p>
                        <p class="text-[10px] text-white/85 mt-0.5 truncate">Kuota chat gratis hari ini</p>
                    </div>
                </div>
                <span id="mobile-drawer-quota" class="px-2 py-0.5 rounded-full bg-white/20 text-[10px] font-extrabold whitespace-nowrap flex-shrink-0">
                    💬 <?= $user['chat_quota'] ?>/<?= $user['max_chat_quota'] ?>
                </span>
            </div>
        </button>

        <!-- Kelompok Menu (UTAMA, FOKUS INTI, LAINNYA) -->
        <?php foreach ($menuGroups as $groupLabel => $items): ?>
            <div>
                <p class="px-2.5 mb-1.5 text-[10px] font-extrabold uppercase tracking-[0.12em] text-stone-400">
                    <?= htmlspecialchars($groupLabel) ?>
                </p>
                <div class="space-y-1">
                    <?php foreach ($items as $item): ?>
                        <?php $isDefaultActive = ($item['id'] === 'beranda'); ?>
                        <button type="button"
                                data-mobile-tab="<?= htmlspecialchars($item['id']) ?>"
                                onclick="handleMobileNavSelect('<?= htmlspecialchars($item['id']) ?>')"
                                class="tb-drawer-item w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-bold transition min-h-0 cursor-pointer <?= $isDefaultActive ? 'bg-[#E54D42] text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100/80' ?>">
                            <svg class="tb-drawer-icon w-4 h-4 flex-shrink-0 <?= $isDefaultActive ? 'text-white' : 'text-stone-400' ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <?= $item['icon'] ?>
                            </svg>
                            <span><?= htmlspecialchars($item['label']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Footer Status Level di Bawah Drawer -->
    <div class="pt-3 mt-4 border-t border-stone-100">
        <button type="button"
                onclick="closeMobileDrawer(); openLevelProgressModal();"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl bg-amber-50/90 hover:bg-amber-100/80 border border-amber-200/80 text-xs font-extrabold text-amber-900 transition min-h-0 cursor-pointer">
            <span class="flex items-center gap-1.5">
                <span>🏅</span>
                <span>Level <?= $userLevel ?> • <?= $userExp ?> EXP</span>
            </span>
            <span class="text-[11px] text-amber-700">Detail →</span>
        </button>
    </div>
</aside>

<script>
function toggleQuotaPopover(event) {
    if (event) event.stopPropagation();
    const pop = document.getElementById('quota-info-popover');
    if (pop) pop.classList.toggle('hidden');
}

document.addEventListener('click', function (e) {
    const wrapper = document.getElementById('quota-info-wrapper');
    const pop = document.getElementById('quota-info-popover');
    if (wrapper && pop && !wrapper.contains(e.target)) {
        pop.classList.add('hidden');
    }
});

function toggleMobileDrawer() {
    const drawer = document.getElementById('tb-mobile-drawer');
    if (!drawer) return;
    if (drawer.classList.contains('hidden')) {
        openMobileDrawer();
    } else {
        closeMobileDrawer();
    }
}

function openMobileDrawer() {
    const drawer   = document.getElementById('tb-mobile-drawer');
    const backdrop = document.getElementById('tb-drawer-backdrop');
    const btn      = document.getElementById('tb-mobile-menu-btn');
    const hIcon    = document.getElementById('tb-icon-hamburger');
    const cIcon    = document.getElementById('tb-icon-close');
    if (!drawer) return;

    drawer.classList.remove('hidden');
    if (backdrop) backdrop.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    if (btn) btn.setAttribute('aria-expanded', 'true');
    if (hIcon) hIcon.classList.add('hidden');
    if (cIcon) cIcon.classList.remove('hidden');
}

function closeMobileDrawer() {
    const drawer   = document.getElementById('tb-mobile-drawer');
    const backdrop = document.getElementById('tb-drawer-backdrop');
    const btn      = document.getElementById('tb-mobile-menu-btn');
    const hIcon    = document.getElementById('tb-icon-hamburger');
    const cIcon    = document.getElementById('tb-icon-close');
    if (!drawer) return;

    drawer.classList.add('hidden');
    if (backdrop) backdrop.classList.add('hidden');
    document.body.style.overflow = '';
    if (btn) btn.setAttribute('aria-expanded', 'false');
    if (hIcon) hIcon.classList.remove('hidden');
    if (cIcon) cIcon.classList.add('hidden');
}

function setActiveMobileDrawerItem(tabId) {
    document.querySelectorAll('.tb-drawer-item').forEach((el) => {
        const icon = el.querySelector('.tb-drawer-icon');
        const isActive = el.getAttribute('data-mobile-tab') === tabId;

        if (isActive) {
            el.classList.remove('text-stone-600', 'hover:bg-stone-100/80');
            el.classList.add('bg-[#E54D42]', 'text-white', 'shadow-sm');
            if (icon) {
                icon.classList.remove('text-stone-400');
                icon.classList.add('text-white');
            }
        } else {
            el.classList.remove('bg-[#E54D42]', 'text-white', 'shadow-sm');
            el.classList.add('text-stone-600', 'hover:bg-stone-100/80');
            if (icon) {
                icon.classList.remove('text-white');
                icon.classList.add('text-stone-400');
            }
        }
    });
}

function handleMobileNavSelect(tabId) {
    if (typeof switchTab === 'function') {
        switchTab(tabId);
    }
    setActiveMobileDrawerItem(tabId);
    closeMobileDrawer();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('[id^="tab-"]');
    const observer = new MutationObserver(() => {
        tabs.forEach((tabEl) => {
            if (!tabEl.classList.contains('hidden')) {
                const activeId = tabEl.id.replace('tab-', '');
                setActiveMobileDrawerItem(activeId);
            }
        });
    });
    tabs.forEach((tabEl) => observer.observe(tabEl, { attributes: true, attributeFilter: ['class'] }));

    // Sinkronisasi otomatis kuota chat mobile setiap kali #header-quota berubah
    const desktopQuota      = document.getElementById('header-quota');
    const mobileQuota       = document.getElementById('mobile-drawer-quota');
    const popoverRemaining  = document.getElementById('popover-quota-remaining');

    if (desktopQuota) {
        const syncQuota = () => {
            const val = desktopQuota.textContent.trim();
            if (!val) return;
            if (mobileQuota) {
                mobileQuota.textContent = '💬 ' + val;
            }
            if (popoverRemaining) {
                const remaining = val.split('/')[0];
                if (remaining !== undefined) {
                    popoverRemaining.textContent = remaining.trim();
                }
            }
        };
        syncQuota();
        const quotaObserver = new MutationObserver(syncQuota);
        quotaObserver.observe(desktopQuota, { childList: true, subtree: true, characterData: true });
    }
});
</script>