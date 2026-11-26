<!-- Modal Progress Level & Riwayat EXP -->
<div id="modal-level-progress"
     onclick="if (event.target === this) closeLevelProgressModal()"
     role="dialog"
     aria-modal="true"
     aria-labelledby="lvl-modal-rank"
     class="hidden fixed inset-0 z-50 bg-stone-900/50 backdrop-blur-xs items-center justify-center p-3 sm:p-4">

    <div class="w-full max-w-2xl rounded-3xl overflow-hidden shadow-2xl bg-white border border-stone-200/80 relative animate-modal flex flex-col max-h-[88dvh]">
        <!-- Header Oranye Progress Level -->
        <div class="bg-terracotta-500 text-white p-4 sm:p-7 relative flex-shrink-0">
            <button type="button"
                    onclick="closeLevelProgressModal()"
                    aria-label="Tutup modal level"
                    class="absolute top-3.5 right-3.5 sm:top-4 sm:right-4 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white text-xs font-extrabold flex items-center justify-center transition min-h-0 cursor-pointer">
                ✕
            </button>

            <div class="flex items-center justify-between gap-3 pr-9">
                <div class="flex items-center gap-3 sm:gap-3.5 min-w-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-white/20 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2L4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm0 10.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 id="lvl-modal-rank" class="text-lg sm:text-2xl font-extrabold leading-tight tracking-tight truncate">
                            Newcomer
                        </h3>
                        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mt-0.5">
                            <span id="lvl-modal-level" class="text-xs sm:text-sm font-bold text-white/95">Level 1</span>
                            <span class="text-white/60">•</span>
                            <span id="lvl-modal-total-badge" class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full bg-white/20 text-white">
                                Total: 0 EXP
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress Bar Level Aktif -->
            <div class="mt-4 sm:mt-5 space-y-1.5 sm:space-y-2">
                <div class="flex items-center justify-between text-xs font-extrabold">
                    <span id="lvl-modal-cur-exp">0 EXP</span>
                    <span id="lvl-modal-target-exp">100 EXP</span>
                </div>

                <div class="w-full h-2.5 rounded-full bg-black/20 overflow-hidden">
                    <div id="lvl-modal-bar"
                         class="h-full bg-white rounded-full transition-all duration-300"
                         style="width: 0%">
                    </div>
                </div>

                <p id="lvl-modal-next-hint" class="text-xs font-medium text-white/95 pt-0.5">
                    100 EXP lagi untuk mencapai Explorer
                </p>
            </div>
        </div>

        <!-- Filter & Daftar Riwayat EXP -->
        <div class="p-4 sm:p-6 bg-ivory-50/70 space-y-3.5 sm:space-y-4 overflow-y-auto flex-1">
            <!-- Bar Filter -->
            <div class="flex flex-wrap items-center gap-2">
                <select id="lvl-filter-category"
                        onchange="renderLevelProgressModal()"
                        aria-label="Filter kategori aktivitas"
                        class="w-full sm:w-auto sm:flex-1 sm:min-w-[155px] px-3.5 py-2 rounded-xl bg-white border border-stone-200 text-xs font-bold text-stone-700 focus:outline-none focus:border-terracotta-500 cursor-pointer">
                    <option value="all">Semua Aktivitas</option>
                    <option value="misi">Misi & Kehadiran</option>
                    <option value="mood">Check-in Mood</option>
                    <option value="jurnal">Menulis Jurnal</option>
                    <option value="chat">Teman Cerita AI</option>
                    <option value="skrining">Skrining Mandiri</option>
                </select>

                <div class="w-full sm:w-auto flex items-center gap-1.5">
                    <input type="date"
                           id="lvl-filter-start"
                           onchange="renderLevelProgressModal()"
                           aria-label="Tanggal mulai"
                           class="flex-1 min-w-0 px-2.5 sm:px-3 py-2 rounded-xl bg-white border border-stone-200 text-xs font-semibold text-stone-700 focus:outline-none focus:border-terracotta-500">
                    <span class="text-xs text-stone-400 font-bold flex-shrink-0">-</span>
                    <input type="date"
                           id="lvl-filter-end"
                           onchange="renderLevelProgressModal()"
                           aria-label="Tanggal selesai"
                           class="flex-1 min-w-0 px-2.5 sm:px-3 py-2 rounded-xl bg-white border border-stone-200 text-xs font-semibold text-stone-700 focus:outline-none focus:border-terracotta-500">
                </div>

                <button type="button"
                        id="lvl-filter-reset"
                        onclick="resetLevelFilters()"
                        class="hidden w-full sm:w-auto px-3.5 py-2 rounded-xl bg-white border border-stone-200 hover:bg-stone-100 text-xs font-bold text-stone-600 transition min-h-0 cursor-pointer">
                    Reset
                </button>
            </div>

            <!-- Daftar Riwayat -->
            <div id="lvl-activity-list" class="space-y-2.5"></div>
        </div>
    </div>
</div>