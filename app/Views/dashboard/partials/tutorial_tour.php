<!-- OVERLAY TUTORIAL PENGGUNA BARU (ONBOARDING TOUR) -->
<div id="tutorial-overlay"
     style="z-index: 9990;"
     class="hidden fixed inset-0 pointer-events-auto"
     aria-live="polite">

    <!-- Kotak Sorotan (Spotlight) -->
    <div id="tutorial-spotlight"
         style="z-index: 9991; box-shadow: 0 0 0 9999px rgba(24, 20, 18, 0.66);"
         class="fixed pointer-events-none rounded-3xl border-2 border-white/95 ring-4 ring-terracotta-500/40 transition-all duration-300 ease-out">
    </div>

    <!-- Kartu Panduan Sora (Rapi & Tidak Menutupi Kartu Target) -->
    <div id="tutorial-container"
         style="z-index: 9992;"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tutorial-title"
         class="fixed pointer-events-auto w-[calc(100vw-1.5rem)] max-w-[390px] bg-white rounded-[24px] shadow-[0_20px_44px_-10px_rgba(28,25,23,0.34)] border border-stone-200/95 p-4 sm:p-5 space-y-3 transition-all duration-300 ease-out">

        <!-- Header Kartu: Kicker + Judul di Kiri, Mini Sora 3D Utuh di Kanan -->
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1 pt-0.5">
                <span class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-terracotta-500 block">
                    SORA • PANDUAN RUANG
                </span>
                <h4 id="tutorial-title" class="text-[15px] sm:text-[17px] font-extrabold text-stone-900 leading-snug mt-0.5">
                    Selamat Datang!
                </h4>
            </div>

            <!-- Avatar Sora 3D Utuh tanpa Terpotong Lingkaran -->
            <div class="relative w-12 h-12 sm:w-14 sm:h-14 flex-shrink-0 flex items-center justify-center pointer-events-none select-none">
                <div aria-hidden="true"
                     class="absolute inset-1 rounded-full bg-gradient-to-br from-terracotta-100 via-amber-50 to-white border border-terracotta-200/70 shadow-inner"></div>
                <img src="assets/sora_3d_nyapa.png"
                     onerror="this.onerror=null;this.src='assets/sora_3d_remove.png';"
                     alt="Sora Pemandu"
                     class="relative z-10 w-full h-full object-contain scale-110 drop-shadow-[0_4px_8px_rgba(217,93,57,0.24)]">
            </div>
        </div>

        <!-- Deskripsi Langkah -->
        <p id="tutorial-desc" class="text-xs sm:text-[13px] text-stone-600 leading-relaxed">
            Mari kenali fitur-fitur utama di Tempat Bicara agar perjalananmu terasa lebih nyaman.
        </p>

        <!-- Progress Bar Langkah -->
        <div class="space-y-1.5 pt-0.5">
            <div class="w-full h-1.5 bg-stone-100 rounded-full overflow-hidden">
                <div id="tutorial-progress-bar"
                     class="h-full bg-terracotta-500 rounded-full transition-all duration-300"
                     style="width: 16.6%;">
                </div>
            </div>
            <div class="flex items-center justify-between text-[11px] font-semibold text-stone-400">
                <span id="tutorial-step-text">Langkah 1 dari 6</span>
                <span id="tutorial-percent-text" class="font-extrabold text-terracotta-500">17%</span>
            </div>
        </div>

        <!-- Tombol Navigasi -->
        <div class="pt-2.5 border-t border-stone-100 flex items-center justify-between gap-2">
            <button type="button" onclick="finishOnboardingTutorial()"
                    class="text-xs font-bold text-stone-400 hover:text-stone-700 px-2 py-1.5 rounded-lg hover:bg-stone-100 transition min-h-0 cursor-pointer">
                Lewati
            </button>

            <div class="flex items-center gap-1.5 sm:gap-2">
                <button type="button" id="tutorial-prev-btn" onclick="prevTutorialStep()"
                        class="hidden px-3 sm:px-3.5 py-2 rounded-full border border-stone-200 hover:bg-stone-50 active:scale-95 text-xs font-extrabold text-stone-700 transition min-h-0 cursor-pointer">
                    ‹ Kembali
                </button>
                <button type="button" id="tutorial-next-btn" onclick="nextTutorialStep()"
                        class="px-4 py-2 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white text-xs font-extrabold shadow-sm transition min-h-0 cursor-pointer">
                    Lanjut ›
                </button>
            </div>
        </div>
    </div>
</div>