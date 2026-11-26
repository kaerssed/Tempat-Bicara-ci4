<audio id="audio-player" preload="metadata" class="hidden"></audio>

<div id="bottom-music-bar" role="region" aria-label="Pemutar Musik"
     class="hidden fixed bottom-[calc(3.5rem+env(safe-area-inset-bottom,0px))] md:bottom-0 left-0 md:left-64 lg:left-72 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-stone-200/90 shadow-[0_-4px_20px_-6px_rgba(15,23,42,0.08)] px-3 sm:px-5 md:px-7 py-2 md:py-2.5">
    <div class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-2 lg:gap-3">
        <!-- Info Lagu -->
        <div class="flex items-center gap-2.5 sm:gap-3.5 w-full lg:w-[32%] min-w-0">
            <img id="player-cover-img" src="" alt="Sampul Musik"
                 class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl object-cover flex-shrink-0 shadow-sm border border-stone-100">
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5 min-w-0">
                    <h4 id="player-track-title" class="font-extrabold text-xs sm:text-sm text-stone-800 truncate leading-tight">
                        Ascending the Vale
                    </h4>
                    <span class="sm:hidden text-stone-300">•</span>
                    <p id="player-track-category" class="text-[11px] sm:text-xs font-medium text-stone-500 truncate sm:mt-0.5">
                        Alam
                    </p>
                </div>
                <p class="text-[10px] sm:text-[11px] text-stone-400 truncate mt-0.5">
                    <span id="player-track-artist">Kevin MacLeod (incompetech.com)</span>
                    <span> · </span>
                    <a id="player-source-link" href="#" target="_blank" rel="noopener noreferrer"
                       class="underline hover:text-stone-600 min-h-0">sumber</a>
                    <span> · </span>
                    <button type="button" onclick="showLicenseNotice()"
                            class="underline hover:text-stone-600 min-h-0 inline p-0 bg-transparent border-0 text-[10px] sm:text-[11px] text-stone-400 cursor-pointer">
                        lisensi
                    </button>
                </p>
            </div>
            <button type="button" onclick="closeBottomPlayer()" aria-label="Tutup Pemutar Musik"
                    class="lg:hidden text-stone-400 hover:text-stone-600 p-1.5 rounded-lg hover:bg-stone-100 min-h-0 cursor-pointer flex-shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Kontrol Putar & Seekbar -->
        <div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-4 w-full lg:w-[46%]">
            <div class="flex items-center gap-2.5 sm:gap-3.5 flex-shrink-0">
                <button type="button" id="btn-player-shuffle" onclick="toggleShuffle()" title="Acak Lagu"
                        class="text-stone-500 hover:text-stone-800 p-1 sm:p-1.5 rounded-lg transition min-h-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 3h5v5M4 20L21 3M21 16v5h-5M15 15l6 6M4 4l5 5"/>
                    </svg>
                </button>

                <button type="button" onclick="playPrevTrack()" title="Sebelumnya"
                        class="text-stone-700 hover:text-stone-900 p-1 sm:p-1.5 rounded-lg transition min-h-0 cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20L9 12l10-8v16zM5 19V5"/>
                    </svg>
                </button>

                <button type="button" id="btn-player-toggle" onclick="togglePlayPause()" title="Putar / Jeda"
                        class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-terracotta-500 hover:bg-terracotta-600 text-white flex items-center justify-center shadow-sm active:scale-95 transition min-h-0 cursor-pointer">
                    <svg id="icon-player-pause" class="w-4 h-4 sm:w-5 sm:h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <rect x="6" y="5" width="4" height="14" rx="1"/>
                        <rect x="14" y="5" width="4" height="14" rx="1"/>
                    </svg>
                    <svg id="icon-player-play" class="w-4 h-4 sm:w-5 sm:h-5 ml-0.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M8 5.14v14l11-7-11-7z"/>
                    </svg>
                </button>

                <button type="button" onclick="playNextTrack()" title="Berikutnya"
                        class="text-stone-700 hover:text-stone-900 p-1 sm:p-1.5 rounded-lg transition min-h-0 cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 4l10 8-10 8V4zM19 5v14"/>
                    </svg>
                </button>

                <button type="button" id="btn-player-repeat" onclick="toggleRepeat()" title="Ulangi Lagu"
                        class="text-stone-500 hover:text-stone-800 p-1 sm:p-1.5 rounded-lg transition min-h-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 1l4 4-4 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 11V9a4 4 0 014-4h14"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 23l-4-4 4-4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13v2a4 4 0 01-4 4H3"/>
                    </svg>
                </button>
            </div>

            <div class="flex items-center gap-2 sm:gap-2.5 w-full">
                <span id="player-current-time" class="text-[11px] sm:text-xs font-medium text-stone-500 tabular-nums w-8 sm:w-9 text-right">0:00</span>
                <input type="range" id="player-seek-slider" min="0" max="100" value="0" step="0.1"
                       aria-label="Progres Lagu"
                       class="player-slider flex-1">
                <span id="player-total-time" class="text-[11px] sm:text-xs font-medium text-stone-500 tabular-nums w-8 sm:w-9">0:00</span>
            </div>
        </div>

        <!-- Volume & Tutup (Desktop) -->
        <div class="hidden lg:flex items-center justify-end gap-3 w-[22%]">
            <button type="button" id="btn-player-mute" onclick="toggleMute()" title="Bisukan / Suarakan"
                    class="text-stone-500 hover:text-stone-800 p-1.5 rounded-lg transition min-h-0 cursor-pointer">
                <svg id="icon-vol-on" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.54 8.46a5 5 0 010 7.07"/>
                </svg>
                <svg id="icon-vol-off" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6"/>
                </svg>
            </button>

            <input type="range" id="player-volume-slider" min="0" max="100" value="75"
                   aria-label="Volume"
                   class="player-slider w-24">

            <button type="button" onclick="closeBottomPlayer()" title="Tutup Pemutar"
                    class="text-stone-400 hover:text-stone-700 p-1.5 rounded-lg transition min-h-0 cursor-pointer ml-1">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
</div>