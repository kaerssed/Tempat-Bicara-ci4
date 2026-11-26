<!-- MODAL BACA ARTIKEL PSIKOEDUKASI -->
<div id="modal-article-reader" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white w-full max-w-lg max-h-[88dvh] flex flex-col rounded-3xl p-4 sm:p-6 gap-3.5 sm:gap-4 shadow-2xl border border-stone-100 animate-modal">
        <div class="flex items-start justify-between gap-3 flex-shrink-0">
            <div class="min-w-0">
                <span id="reader-article-meta" class="text-[10px] font-extrabold uppercase tracking-wider text-sage-600 block"></span>
                <h3 id="reader-article-title" class="font-extrabold text-base sm:text-lg text-stone-800 mt-1 leading-snug"></h3>
            </div>
            <button type="button" onclick="closeArticleReader()" aria-label="Tutup artikel" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 hover:text-stone-700 font-bold flex items-center justify-center flex-shrink-0 min-h-0 cursor-pointer">✕</button>
        </div>
        <p id="reader-article-content" class="text-xs sm:text-sm text-stone-700 leading-relaxed whitespace-pre-line overflow-y-auto flex-1 pr-1"></p>
        <div class="pt-1 flex justify-end flex-shrink-0">
            <button type="button" onclick="closeArticleReader()" class="w-full sm:w-auto bg-terracotta-500 hover:bg-terracotta-600 text-white font-bold px-5 py-2.5 rounded-full text-xs cursor-pointer">
                Selesai Membaca
            </button>
        </div>
    </div>
</div>

<!-- MODAL CHECK-IN HARIAN -->
<div id="mood-checkin-modal" role="dialog" aria-modal="true" aria-labelledby="mood-modal-title"
     class="<?= $todayMood ? 'hidden' : 'flex' ?> fixed inset-0 z-50 bg-stone-900/40 backdrop-blur-md items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-xl max-h-[92dvh] overflow-y-auto rounded-[26px] sm:rounded-[28px] p-4 sm:p-6 shadow-2xl border border-stone-100 space-y-4 sm:space-y-5 animate-modal my-auto">
        <div class="modal-hero-banner rounded-2xl p-4 sm:p-6 flex items-center justify-between gap-3 sm:gap-4 relative">
            <div class="min-w-0 flex-1 max-w-xs sm:max-w-sm z-10">
                <p class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-terracotta-500 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>CHECK-IN HARIAN</span>
                </p>
                <h2 id="mood-modal-title" class="text-xl sm:text-3xl font-extrabold text-stone-800 mt-1 tracking-tight leading-tight">
                    Halo, Apa Kabar?
                </h2>
                <p class="text-xs sm:text-sm text-stone-600 mt-1 sm:mt-1.5 leading-relaxed">
                    Pelan-pelan, pilih perasaan yang paling dekat denganmu hari ini.
                </p>
            </div>

            <!-- Foto Karakter Rubah Sora (Di Luar Lingkaran) -->
            <div class="relative w-14 h-14 sm:w-[76px] sm:h-[76px] flex-shrink-0 flex items-center justify-center mr-1 sm:mr-2">
                <!-- Lingkaran Latar -->
                <div class="w-full h-full rounded-full bg-gradient-to-br from-amber-100 via-orange-100 to-terracotta-100 border-2 border-white shadow-md"></div>
                <!-- Karakter Rubah Menjorok Keluar Lingkaran -->
                <img src="assets/sora_3d_nyapa.png"
                     onerror="this.onerror=null;this.src='assets/sora_3d_remove.png';"
                     alt="Sora Rubah"
                     class="pointer-events-none select-none absolute -bottom-1.5 sm:-bottom-2 left-1/2 -translate-x-1/2 w-20 h-20 sm:w-28 sm:h-28 max-w-none object-contain object-bottom drop-shadow-md z-10">
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-1 px-1">
            <span class="text-xs sm:text-sm font-extrabold text-stone-800">Apa yang kamu rasakan?</span>
            <span class="text-[11px] text-stone-400">Semua perasaan punya ruang di sini.</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3">
            <button type="button" onclick="selectDailyMood('bahagia', this)" class="mood-choice-btn group p-3.5 sm:p-5 rounded-2xl border border-stone-200/80 hover:border-terracotta-500 hover:bg-terracotta-50/60 active:scale-95 transition flex flex-col items-center justify-center gap-2 sm:gap-2.5 bg-white cursor-pointer">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-terracotta-500 group-hover:scale-110 transition-transform pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="M8.5 10c.5-.8 1.5-.8 2 0M13.5 10c.5-.8 1.5-.8 2 0"/>
                    <path stroke-linecap="round" d="M8.5 14c1 1.8 6 1.8 7 0"/>
                </svg>
                <span class="mood-label-text text-xs sm:text-sm font-bold text-stone-700 pointer-events-none">Bahagia</span>
            </button>

            <button type="button" onclick="selectDailyMood('netral', this)" class="mood-choice-btn group p-3.5 sm:p-5 rounded-2xl border border-stone-200/80 hover:border-terracotta-500 hover:bg-terracotta-50/60 active:scale-95 transition flex flex-col items-center justify-center gap-2 sm:gap-2.5 bg-white cursor-pointer">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-terracotta-500 group-hover:scale-110 transition-transform pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <circle cx="9" cy="10" r="1" fill="currentColor"/>
                    <circle cx="15" cy="10" r="1" fill="currentColor"/>
                    <line x1="9" y1="15" x2="15" y2="15" stroke-linecap="round"/>
                </svg>
                <span class="mood-label-text text-xs sm:text-sm font-bold text-stone-700 pointer-events-none">Netral</span>
            </button>

            <button type="button" onclick="selectDailyMood('sedih', this)" class="mood-choice-btn group p-3.5 sm:p-5 rounded-2xl border border-stone-200/80 hover:border-terracotta-500 hover:bg-terracotta-50/60 active:scale-95 transition flex flex-col items-center justify-center gap-2 sm:gap-2.5 bg-white cursor-pointer">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-terracotta-500 group-hover:scale-110 transition-transform pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <circle cx="9" cy="10" r="1" fill="currentColor"/>
                    <circle cx="15" cy="10" r="1" fill="currentColor"/>
                    <path stroke-linecap="round" d="M8.5 16c1-1.6 6-1.6 7 0"/>
                </svg>
                <span class="mood-label-text text-xs sm:text-sm font-bold text-stone-700 pointer-events-none">Sedih</span>
            </button>

            <button type="button" onclick="selectDailyMood('kecewa', this)" class="mood-choice-btn group p-3.5 sm:p-5 rounded-2xl border border-stone-200/80 hover:border-terracotta-500 hover:bg-terracotta-50/60 active:scale-95 transition flex flex-col items-center justify-center gap-2 sm:gap-2.5 bg-white cursor-pointer">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-terracotta-500 group-hover:scale-110 transition-transform pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="M8 9.5l2.5 1M16 9.5l-2.5 1"/>
                    <path stroke-linecap="round" d="M9 16c1.2-1.2 4.8-1.2 6 0"/>
                </svg>
                <span class="mood-label-text text-xs sm:text-sm font-bold text-stone-700 pointer-events-none">Kecewa</span>
            </button>

            <button type="button" onclick="selectDailyMood('marah', this)" class="mood-choice-btn group p-3.5 sm:p-5 rounded-2xl border border-stone-200/80 hover:border-terracotta-500 hover:bg-terracotta-50/60 active:scale-95 transition flex flex-col items-center justify-center gap-2 sm:gap-2.5 bg-white cursor-pointer">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-terracotta-500 group-hover:scale-110 transition-transform pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="M8 8.5l2.8 1.5M16 8.5l-2.8 1.5"/>
                    <circle cx="9.2" cy="11" r="0.8" fill="currentColor"/>
                    <circle cx="14.8" cy="11" r="0.8" fill="currentColor"/>
                    <path stroke-linecap="round" d="M9 16c1-1.3 5-1.3 6 0"/>
                </svg>
                <span class="mood-label-text text-xs sm:text-sm font-bold text-stone-700 pointer-events-none">Marah</span>
            </button>

            <button type="button" onclick="selectDailyMood('menangis', this)" class="mood-choice-btn group p-3.5 sm:p-5 rounded-2xl border border-stone-200/80 hover:border-terracotta-500 hover:bg-terracotta-50/60 active:scale-95 transition flex flex-col items-center justify-center gap-2 sm:gap-2.5 bg-white cursor-pointer">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-terracotta-500 group-hover:scale-110 transition-transform pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="M8.5 9.5c.5-.6 1.5-.6 2 0M13.5 9.5c.5-.6 1.5-.6 2 0"/>
                    <path stroke-linecap="round" d="M9 11.5v3M15 11.5v3"/>
                    <path stroke-linecap="round" d="M9.5 16.5c1-1.2 4-1.2 5 0"/>
                </svg>
                <span class="mood-label-text text-xs sm:text-sm font-bold text-stone-700 pointer-events-none">Menangis</span>
            </button>
        </div>

        <p class="text-center text-[11px] text-stone-400 pt-0.5">
            Rekomendasi untukmu akan mengikuti perasaan yang kamu catat.
        </p>
    </div>
</div>

<!-- MODAL DARURAT SOS -->
<div id="sos-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-end sm:items-center justify-center p-3 sm:p-4">
    <div class="bg-white w-full max-w-md rounded-3xl p-5 pb-[calc(1.25rem+env(safe-area-inset-bottom,0px))] sm:p-6 space-y-4 shadow-2xl animate-modal">
        <div class="flex items-center justify-between">
            <span class="text-xs font-extrabold uppercase text-red-600 bg-red-50 px-3 py-1 rounded-full">Bantuan Darurat</span>
            <button type="button" onclick="closeSosModal()" aria-label="Tutup bantuan darurat" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 font-bold flex items-center justify-center min-h-0 cursor-pointer">✕</button>
        </div>
        <h3 class="text-lg sm:text-xl font-extrabold text-stone-800">Kamu Tidak Sendirian.</h3>
        <p class="text-xs text-stone-600 leading-relaxed">
            Jika perasaan terasa terlalu berat atau muncul dorongan menyakiti diri sendiri, segera hubungi layanan konseling profesional gratis 24 jam:
        </p>
        <div class="space-y-2.5">
            <a href="tel:119" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold rounded-full py-3.5 px-4 text-xs sm:text-sm text-center flex items-center justify-center gap-2">
                Hubungi Layanan SEJIWA / Kemenkes 119 (ext. 8)
            </a>
            <button type="button" onclick="closeSosModal(); switchTab('jeda');" class="w-full bg-sage-50 hover:bg-sage-100 text-sage-700 font-bold rounded-full py-3.5 px-4 text-xs cursor-pointer">
                Lakukan Latihan Grounding 5-4-3-2-1 Sekarang
            </button>
        </div>
    </div>
</div>

<!-- MODAL EDIT PROFIL -->
<div id="modal-edit-profile" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-3xl p-5 sm:p-7 space-y-5 shadow-2xl border border-stone-100 animate-modal my-auto">
        <div class="flex items-start justify-between gap-2">
            <div>
                <h3 class="font-extrabold text-lg sm:text-xl text-stone-800">Edit Profil</h3>
                <p class="text-xs text-stone-500 mt-1">Perbarui informasi profil Anda di sini.</p>
            </div>
            <button type="button" onclick="closeAccountModals()" aria-label="Tutup modal edit profil" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 hover:text-stone-700 font-bold flex items-center justify-center flex-shrink-0 min-h-0 cursor-pointer">✕</button>
        </div>

        <form id="form-edit-profile" enctype="multipart/form-data" class="space-y-4">
            <div class="flex flex-col items-center pt-1 pb-1">
                <button type="button" onclick="document.getElementById('profile-photo-input').click()"
                        class="group relative w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-stone-100 border-2 border-stone-200 hover:border-terracotta-500 flex items-center justify-center overflow-hidden transition shadow-sm cursor-pointer min-h-0">
                    <img id="edit-avatar-preview"
                         src="<?= $hasAvatar ? htmlspecialchars($user['avatar']) . '?v=' . time() : '' ?>"
                         alt="Foto Profil"
                         class="<?= $hasAvatar ? '' : 'hidden' ?> w-full h-full object-cover">
                    <span id="edit-avatar-initial"
                          class="<?= $hasAvatar ? 'hidden' : '' ?> text-2xl sm:text-3xl font-extrabold text-stone-500">
                        <?= $userInitial ?>
                    </span>
                    <span class="absolute inset-0 bg-black/40 text-white text-[11px] font-bold opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                        Ganti Foto
                    </span>
                </button>

                <input type="file" id="profile-photo-input" name="avatar"
                       accept="image/jpeg,image/png,image/webp,image/gif"
                       class="hidden" onchange="previewProfilePhoto(this)">

                <button type="button" onclick="document.getElementById('profile-photo-input').click()"
                        class="mt-2.5 text-xs font-semibold text-stone-600 hover:text-terracotta-500 transition min-h-0 cursor-pointer">
                    Klik untuk mengganti foto
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama" id="edit-profile-nama" value="<?= htmlspecialchars($user['nama']) ?>" required
                       class="w-full rounded-xl border border-stone-300 focus:border-terracotta-500 focus:ring-2 focus:ring-terracotta-500/15 px-3.5 py-2.5 text-base sm:text-sm text-stone-800 outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1.5">Email</label>
                <input type="email" name="email" id="edit-profile-email" value="<?= htmlspecialchars($user['email']) ?>" required
                       class="w-full rounded-xl border border-stone-300 focus:border-terracotta-500 focus:ring-2 focus:ring-terracotta-500/15 px-3.5 py-2.5 text-base sm:text-sm text-stone-800 outline-none">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeAccountModals()"
                        class="px-4 sm:px-5 py-2.5 rounded-xl border border-stone-200 hover:bg-stone-50 text-xs font-bold text-stone-700 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-save-profile"
                        class="px-4 sm:px-5 py-2.5 rounded-xl bg-terracotta-500 hover:bg-terracotta-600 text-xs font-bold text-white shadow-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL GANTI PASSWORD -->
<div id="modal-change-password" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-3xl p-5 sm:p-6 space-y-4 shadow-2xl border border-stone-100 animate-modal my-auto">
        <div class="flex items-center justify-between">
            <h3 class="font-extrabold text-base sm:text-lg text-stone-800">Ganti Password</h3>
            <button type="button" onclick="closeAccountModals()" aria-label="Tutup modal ganti password" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 font-bold flex items-center justify-center min-h-0 cursor-pointer">✕</button>
        </div>
        <form id="form-change-password" class="space-y-3.5">
            <input type="password" name="old_password" required placeholder="Password saat ini..."
                   class="w-full rounded-xl border border-stone-300 focus:border-terracotta-500 focus:ring-2 focus:ring-terracotta-500/15 px-3.5 py-2.5 text-base sm:text-sm text-stone-800 outline-none">
            <input type="password" name="new_password" minlength="6" required placeholder="Password baru (min. 6 karakter)..."
                   class="w-full rounded-xl border border-stone-300 focus:border-terracotta-500 focus:ring-2 focus:ring-terracotta-500/15 px-3.5 py-2.5 text-base sm:text-sm text-stone-800 outline-none">
            <button type="submit" class="w-full bg-terracotta-500 hover:bg-terracotta-600 text-white font-bold py-3 rounded-full text-xs sm:text-sm shadow-sm transition cursor-pointer">
                Perbarui Password
            </button>
        </form>
    </div>
</div>