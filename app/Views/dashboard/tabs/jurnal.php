<?php
$journalList = $journals ?? ($journalEntries ?? ($entries ?? []));
if (!is_array($journalList)) {
    $journalList = [];
}

$moodOptions = [
    'Bahagia' => 'bg-terracotta-50 text-terracotta-600 border-terracotta-200/80',
    'Tenang'  => 'bg-sage-50 text-sage-700 border-sage-200/80',
    'Syukur'  => 'bg-amber-50 text-amber-700 border-amber-200/80',
    'Lelah'   => 'bg-stone-100 text-stone-600 border-stone-200/80',
    'Cemas'   => 'bg-orange-50 text-orange-700 border-orange-200/80',
    'Sedih'   => 'bg-sky-50 text-sky-700 border-sky-200/80',
];
?>

<section id="tab-jurnal" class="tab-content hidden space-y-5 sm:space-y-6">
    <!-- HERO BANNER SERAGAM DENGAN MASKOT SORA DI KANAN -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-terracotta-50/90 via-ivory-50/95 to-white border border-terracotta-200/70 px-5 py-6 sm:px-9 sm:py-8 shadow-[0_2px_14px_rgba(0,0,0,0.02)]">
        <div class="pointer-events-none absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-terracotta-500/[0.07] blur-2xl"></div>
        <div class="pointer-events-none absolute -left-12 -top-12 w-64 h-64 rounded-full bg-sage-500/[0.05] blur-2xl"></div>

        <div class="relative z-10 flex flex-col-reverse md:flex-row items-center justify-between gap-5 md:gap-8">
            <div class="flex-1 min-w-0 space-y-2 text-center md:text-left">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">
                    RUANG REFLEKSI PRIBADI
                </span>
                <h1 class="page-title text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                    Jurnal Refleksi Harian
                </h1>
                <p class="page-subtitle text-xs sm:text-sm text-stone-600 max-w-2xl leading-relaxed">
                    Tuangkan isi pikiran, hal yang disyukuri, atau perasaanmu hari ini secara pribadi untuk mengenali pola emosimu.
                </p>
            </div>

            <div class="flex-shrink-0 flex items-center justify-center relative py-1">
                <div class="relative w-32 h-32 sm:w-44 sm:h-44 flex items-center justify-center">
                    <div aria-hidden="true"
                        class="absolute inset-2 sm:inset-2.5 rounded-full bg-gradient-to-br from-terracotta-100/85 via-amber-50/90 to-white border border-white/90 shadow-inner"></div>
                    <img src="assets/sora_3d_baca_remove.png"
                        onerror="this.onerror=null;this.src='assets/sora_3d_baca_remove.jpg';"
                        alt="Sora Jurnal Refleksi"
                        class="relative z-10 w-full h-full object-contain scale-105 animate-float drop-shadow-[0_12px_18px_rgba(217,93,57,0.22)] select-none">
                </div>
            </div>
    </div>

    <!-- KARTU FORM TULIS JURNAL REFLEKSI -->
    <div class="surface-card bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-8 space-y-4 sm:space-y-5">
        <div class="space-y-1">
            <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">CATATAN BARU</span>
            <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Tulis Jurnal Refleksi</h2>
            <p class="section-subtitle text-xs text-stone-500">
                Tuangkan isi pikiranmu dengan bebas tanpa penilaian.
            </p>
        </div>

        <form id="journal-form" class="space-y-3.5 sm:space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-8">
                    <label for="journal-title" class="sr-only">Judul jurnal</label>
                    <input type="text"
                           id="journal-title"
                           name="title"
                           required
                           maxlength="120"
                           placeholder="Judul jurnal..."
                           class="w-full h-11 px-4 rounded-2xl bg-ivory-50/80 border border-stone-200/90 text-base sm:text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-terracotta-500 transition">
                </div>

                <div class="sm:col-span-4">
                    <label for="journal-mood" class="sr-only">Suasana hati</label>
                    <select id="journal-mood"
                            name="mood"
                            class="w-full h-11 px-4 rounded-2xl bg-ivory-50/80 border border-stone-200/90 text-base sm:text-[13px] font-bold text-stone-700 focus:outline-none focus:bg-white focus:border-terracotta-500 cursor-pointer transition">
                        <?php foreach (array_keys($moodOptions) as $moodLabel): ?>
                            <option value="<?= htmlspecialchars($moodLabel) ?>"><?= htmlspecialchars($moodLabel) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label for="journal-content" class="sr-only">Isi jurnal</label>
                <textarea id="journal-content"
                          name="content"
                          rows="4"
                          required
                          placeholder="Apa yang ingin kamu syukuri atau lepaskan hari ini?"
                          class="w-full p-4 rounded-2xl bg-ivory-50/80 border border-stone-200/90 text-base sm:text-[13px] text-stone-800 placeholder:text-stone-400 leading-relaxed focus:outline-none focus:bg-white focus:border-terracotta-500 transition resize-y"></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <span class="text-[11px] text-stone-400 text-center sm:text-left">
                    Catatan ini bersifat pribadi dan hanya dapat dilihat olehmu.
                </span>
                <button type="submit"
                        class="w-full sm:w-auto justify-center px-6 py-3 sm:py-2.5 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white text-xs sm:text-[13px] font-extrabold shadow-xs transition cursor-pointer">
                    Simpan Jurnal (+15 EXP)
                </button>
            </div>
        </form>
    </div>

    <!-- KARTU RIWAYAT CATATAN JURNAL SEBELUMNYA -->
    <div class="surface-card bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-8 space-y-4 sm:space-y-5">
        <div class="flex items-start sm:items-center justify-between gap-3">
            <div class="space-y-1">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">ARSIP REFLEKSI</span>
                <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Catatan Jurnal Sebelumnya</h2>
                <p class="section-subtitle text-xs text-stone-500">
                    Lihat kembali perjalanan emosi dan hal-hal bermakna yang sudah kamu catat.
                </p>
            </div>

            <span id="journal-total-badge" class="px-3 py-1.5 rounded-full bg-ivory-50 border border-stone-200/80 text-xs font-extrabold text-stone-700 flex-shrink-0">
                <?= count($journalList) ?> Catatan
            </span>
        </div>

        <?php if (empty($journalList)): ?>
            <div id="journal-entries-list" class="rounded-2xl bg-ivory-50/75 border border-stone-200/70 p-6 text-center">
                <p id="journal-empty-msg" class="section-subtitle text-xs text-stone-500">
                    Belum ada catatan jurnal. Mulai tulis refleksi pertamamu di atas!
                </p>
            </div>
        <?php else: ?>
            <div id="journal-entries-list" class="space-y-3">
                <?php foreach ($journalList as $item): ?>
                    <?php
                    $jId      = (int) ($item['id'] ?? ($item['journal_id'] ?? 0));
                    $jTitle   = (string) ($item['title'] ?? 'Catatan Refleksi');
                    $jMood    = (string) ($item['mood'] ?? 'Tenang');
                    $jContent = (string) ($item['content'] ?? ($item['body'] ?? ''));
                    $rawDate  = (string) ($item['created_at'] ?? ($item['date'] ?? ''));
                    $jDate    = $rawDate !== '' ? date('d M Y, H:i', strtotime($rawDate)) : '';
                    $badgeCls = $moodOptions[$jMood] ?? 'bg-terracotta-50 text-terracotta-600 border-terracotta-200/80';
                    ?>
                    <article data-journal-id="<?= $jId ?>"
                             data-journal-title="<?= htmlspecialchars($jTitle) ?>"
                             data-journal-mood="<?= htmlspecialchars($jMood) ?>"
                             data-journal-content="<?= htmlspecialchars($jContent) ?>"
                             data-journal-raw-date="<?= htmlspecialchars($rawDate) ?>"
                             class="journal-entry-card relative rounded-2xl bg-ivory-50/75 hover:bg-ivory-50 border border-stone-200/75 hover:border-terracotta-200 p-4 sm:p-5 space-y-2 transition">
                        <div class="flex items-start justify-between gap-2.5">
                            <h3 class="journal-card-title text-sm sm:text-[15px] font-extrabold text-stone-800 leading-snug pt-0.5">
                                <?= htmlspecialchars($jTitle) ?>
                            </h3>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                <span class="journal-card-mood px-2.5 py-0.5 rounded-full border text-[11px] font-extrabold <?= $badgeCls ?>">
                                    <?= htmlspecialchars($jMood) ?>
                                </span>

                                <!-- BUTTON TITIK 3 -->
                                <div class="relative journal-menu-wrap">
                                    <button type="button"
                                            onclick="toggleJournalActionMenu(event, this)"
                                            aria-label="Opsi jurnal"
                                            title="Opsi jurnal"
                                            class="w-8 h-8 rounded-full bg-white hover:bg-stone-100 active:scale-95 border border-stone-200/90 shadow-2xs text-stone-500 hover:text-stone-800 flex items-center justify-center transition min-h-0 cursor-pointer">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                            <circle cx="12" cy="5" r="1.8"/>
                                            <circle cx="12" cy="12" r="1.8"/>
                                            <circle cx="12" cy="19" r="1.8"/>
                                        </svg>
                                    </button>

                                    <div class="journal-action-dropdown hidden absolute right-0 top-9 z-30 w-40 rounded-2xl bg-white border border-stone-200/90 shadow-lg py-1.5 text-xs font-bold text-stone-700">
                                        <button type="button"
                                                onclick="openEditJournalModal(this)"
                                                class="w-full px-3.5 py-2 text-left hover:bg-ivory-50 hover:text-terracotta-600 flex items-center gap-2 transition min-h-0 cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                                            </svg>
                                            <span>Edit Jurnal</span>
                                        </button>
                                        <button type="button"
                                                onclick="deleteJournalEntry(this)"
                                                class="w-full px-3.5 py-2 text-left hover:bg-red-50 text-red-600 flex items-center gap-2 transition min-h-0 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                <path d="M10 11v6"/>
                                                <path d="M14 11v6"/>
                                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                            </svg>
                                            <span>Hapus Jurnal</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="journal-card-content section-subtitle text-xs sm:text-sm text-stone-600 leading-relaxed whitespace-pre-line">
                            <?= htmlspecialchars($jContent) ?>
                        </p>

                        <?php if ($jDate !== ''): ?>
                            <p class="journal-card-date text-[11px] font-medium text-stone-400 pt-0.5">
                                <?= htmlspecialchars($jDate) ?>
                            </p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- MODAL EDIT JURNAL -->
<div id="journal-edit-modal"
     class="hidden fixed inset-0 z-50 bg-stone-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="w-full max-w-lg rounded-3xl bg-white border border-stone-200/90 shadow-2xl p-5 sm:p-7 space-y-4">
        <div class="flex items-center justify-between gap-3 pb-3 border-b border-stone-200/80">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-terracotta-600">PERBARUI REFLEKSI</span>
                <h3 class="text-base sm:text-lg font-extrabold text-stone-900">Edit Catatan Jurnal</h3>
            </div>
            <button type="button"
                    onclick="closeEditJournalModal()"
                    aria-label="Tutup modal"
                    class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200/80 text-stone-600 flex items-center justify-center text-sm font-extrabold transition min-h-0 cursor-pointer">
                ✕
            </button>
        </div>

        <form id="journal-edit-form" onsubmit="submitEditJournal(event)" class="space-y-3.5">
            <input type="hidden" id="edit-journal-id" value="0">
            <input type="hidden" id="edit-journal-orig-title" value="">
            <input type="hidden" id="edit-journal-orig-date" value="">

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-8">
                    <label for="edit-journal-title" class="block text-[11px] font-bold text-stone-600 mb-1">Judul Jurnal</label>
                    <input type="text"
                           id="edit-journal-title"
                           required
                           maxlength="120"
                           class="w-full h-11 px-4 rounded-2xl bg-ivory-50/80 border border-stone-200/90 text-sm text-stone-800 focus:outline-none focus:bg-white focus:border-terracotta-500 transition">
                </div>

                <div class="sm:col-span-4">
                    <label for="edit-journal-mood" class="block text-[11px] font-bold text-stone-600 mb-1">Suasana Hati</label>
                    <select id="edit-journal-mood"
                            class="w-full h-11 px-3.5 rounded-2xl bg-ivory-50/80 border border-stone-200/90 text-sm font-bold text-stone-700 focus:outline-none focus:bg-white focus:border-terracotta-500 cursor-pointer transition">
                        <?php foreach (array_keys($moodOptions) as $moodLabel): ?>
                            <option value="<?= htmlspecialchars($moodLabel) ?>"><?= htmlspecialchars($moodLabel) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label for="edit-journal-content" class="block text-[11px] font-bold text-stone-600 mb-1">Isi Jurnal</label>
                <textarea id="edit-journal-content"
                          rows="5"
                          required
                          class="w-full p-4 rounded-2xl bg-ivory-50/80 border border-stone-200/90 text-sm text-stone-800 leading-relaxed focus:outline-none focus:bg-white focus:border-terracotta-500 transition resize-y"></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2 pt-1">
                <button type="button"
                        onclick="closeEditJournalModal()"
                        class="px-5 py-2.5 rounded-full border border-stone-200 hover:bg-stone-50 text-xs font-extrabold text-stone-600 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        id="btn-save-edit-journal"
                        class="px-6 py-2.5 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white text-xs font-extrabold shadow-xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const MOOD_BADGE_CLASSES = {
        'Bahagia': 'bg-terracotta-50 text-terracotta-600 border-terracotta-200/80',
        'Tenang':  'bg-sage-50 text-sage-700 border-sage-200/80',
        'Syukur':  'bg-amber-50 text-amber-700 border-amber-200/80',
        'Lelah':   'bg-stone-100 text-stone-600 border-stone-200/80',
        'Cemas':   'bg-orange-50 text-orange-700 border-orange-200/80',
        'Sedih':   'bg-sky-50 text-sky-700 border-sky-200/80'
    };

    let activeEditingCard = null;

    function closeAllJournalDropdowns() {
        document.querySelectorAll('#journal-entries-list .journal-action-dropdown').forEach((menu) => {
            menu.classList.add('hidden');
        });
    }

    window.toggleJournalActionMenu = function (event, btn) {
        if (event) event.stopPropagation();
        const wrap = btn.closest('.journal-menu-wrap');
        const dropdown = wrap ? wrap.querySelector('.journal-action-dropdown') : null;
        if (!dropdown) return;

        const isHidden = dropdown.classList.contains('hidden');
        closeAllJournalDropdowns();
        if (isHidden) {
            dropdown.classList.remove('hidden');
        }
    };

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.journal-menu-wrap')) {
            closeAllJournalDropdowns();
        }
    });

    function updateJournalCounter() {
        const list = document.getElementById('journal-entries-list');
        const badge = document.getElementById('journal-total-badge');
        if (!list || !badge) return;

        const cards = list.querySelectorAll('.journal-entry-card, article');
        badge.textContent = `${cards.length} Catatan`;

        if (cards.length === 0) {
            list.className = 'rounded-2xl bg-ivory-50/75 border border-stone-200/70 p-6 text-center';
            if (!document.getElementById('journal-empty-msg')) {
                list.innerHTML = '<p id="journal-empty-msg" class="section-subtitle text-xs text-stone-500">Belum ada catatan jurnal. Mulai tulis refleksi pertamamu di atas!</p>';
            }
        } else {
            const emptyMsg = document.getElementById('journal-empty-msg');
            if (emptyMsg) emptyMsg.remove();
            list.className = 'space-y-3';
        }
    }

    function createThreeDotMenuNode() {
        const wrap = document.createElement('div');
        wrap.className = 'relative journal-menu-wrap';
        wrap.innerHTML = `
            <button type="button"
                    onclick="toggleJournalActionMenu(event, this)"
                    aria-label="Opsi jurnal"
                    title="Opsi jurnal"
                    class="w-8 h-8 rounded-full bg-white hover:bg-stone-100 active:scale-95 border border-stone-200/90 shadow-2xs text-stone-500 hover:text-stone-800 flex items-center justify-center transition min-h-0 cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="12" cy="5" r="1.8"/>
                    <circle cx="12" cy="12" r="1.8"/>
                    <circle cx="12" cy="19" r="1.8"/>
                </svg>
            </button>
            <div class="journal-action-dropdown hidden absolute right-0 top-9 z-30 w-40 rounded-2xl bg-white border border-stone-200/90 shadow-lg py-1.5 text-xs font-bold text-stone-700">
                <button type="button"
                        onclick="openEditJournalModal(this)"
                        class="w-full px-3.5 py-2 text-left hover:bg-ivory-50 hover:text-terracotta-600 flex items-center gap-2 transition min-h-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                    </svg>
                    <span>Edit Jurnal</span>
                </button>
                <button type="button"
                        onclick="deleteJournalEntry(this)"
                        class="w-full px-3.5 py-2 text-left hover:bg-red-50 text-red-600 flex items-center gap-2 transition min-h-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                        <path d="M10 11v6"/>
                        <path d="M14 11v6"/>
                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                    </svg>
                    <span>Hapus Jurnal</span>
                </button>
            </div>
        `;
        return wrap;
    }

    // Pastikan kartu jurnal baru yang ditambahkan secara dinamis via AJAX juga mendapat tombol titik 3
    function enhanceDynamicJournalCards() {
        const list = document.getElementById('journal-entries-list');
        if (!list) return;

        list.querySelectorAll('article, > div').forEach((card) => {
            if (card.id === 'journal-empty-msg' || card.querySelector('.journal-menu-wrap')) return;
            const titleEl = card.querySelector('h3, h4');
            if (!titleEl) return;

            card.classList.add('journal-entry-card', 'relative');
            const moodEl = card.querySelector('span');
            const paras = card.querySelectorAll('p');
            const contentEl = paras[0] || null;
            const dateEl = paras[1] || null;

            titleEl.classList.add('journal-card-title');
            if (moodEl) moodEl.classList.add('journal-card-mood');
            if (contentEl) contentEl.classList.add('journal-card-content');
            if (dateEl) dateEl.classList.add('journal-card-date');

            if (!card.dataset.journalTitle) card.dataset.journalTitle = titleEl.textContent.trim();
            if (!card.dataset.journalMood && moodEl) card.dataset.journalMood = moodEl.textContent.trim();
            if (!card.dataset.journalContent && contentEl) card.dataset.journalContent = contentEl.textContent.trim();
            if (!card.dataset.journalRawDate && dateEl) card.dataset.journalRawDate = dateEl.textContent.trim();

            const headerRow = titleEl.parentElement;
            if (headerRow) {
                if (moodEl && moodEl.parentElement === headerRow) {
                    const rightGroup = document.createElement('div');
                    rightGroup.className = 'flex items-center gap-2 flex-shrink-0';
                    headerRow.insertBefore(rightGroup, moodEl);
                    rightGroup.appendChild(moodEl);
                    rightGroup.appendChild(createThreeDotMenuNode());
                } else {
                    headerRow.appendChild(createThreeDotMenuNode());
                }
            }
        });

        updateJournalCounter();
    }

    window.openEditJournalModal = function (btn) {
        closeAllJournalDropdowns();
        const card = btn.closest('.journal-entry-card, article');
        if (!card) return;

        activeEditingCard = card;
        const jId      = card.dataset.journalId || '0';
        const jTitle   = card.dataset.journalTitle || card.querySelector('.journal-card-title')?.textContent.trim() || '';
        const jMood    = card.dataset.journalMood || card.querySelector('.journal-card-mood')?.textContent.trim() || 'Tenang';
        const jContent = card.dataset.journalContent || card.querySelector('.journal-card-content')?.textContent.trim() || '';
        const jRawDate = card.dataset.journalRawDate || card.querySelector('.journal-card-date')?.textContent.trim() || '';

        document.getElementById('edit-journal-id').value = jId;
        document.getElementById('edit-journal-orig-title').value = jTitle;
        document.getElementById('edit-journal-orig-date').value = jRawDate;
        document.getElementById('edit-journal-title').value = jTitle;
        document.getElementById('edit-journal-content').value = jContent;

        const moodSelect = document.getElementById('edit-journal-mood');
        if (moodSelect) {
            const matchedOpt = Array.from(moodSelect.options).find(
                (opt) => opt.value.toLowerCase() === jMood.toLowerCase()
            );
            moodSelect.value = matchedOpt ? matchedOpt.value : 'Tenang';
        }

        document.getElementById('journal-edit-modal')?.classList.remove('hidden');
    };

    window.closeEditJournalModal = function () {
        document.getElementById('journal-edit-modal')?.classList.add('hidden');
        activeEditingCard = null;
    };

    window.submitEditJournal = async function (event) {
        event.preventDefault();
        if (!activeEditingCard) return;

        const saveBtn   = document.getElementById('btn-save-edit-journal');
        const id        = document.getElementById('edit-journal-id').value;
        const origTitle = document.getElementById('edit-journal-orig-title').value;
        const origDate  = document.getElementById('edit-journal-orig-date').value;
        const title     = document.getElementById('edit-journal-title').value.trim();
        const mood      = document.getElementById('edit-journal-mood').value;
        const content   = document.getElementById('edit-journal-content').value.trim();

        if (!title || !content) return;

        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.textContent = 'Menyimpan...';
        }

        try {
            const formData = new FormData();
            formData.append('action', 'update_journal');
            formData.append('id', id);
            formData.append('journal_id', id);
            formData.append('orig_title', origTitle);
            formData.append('orig_created_at', origDate);
            formData.append('title', title);
            formData.append('mood', mood);
            formData.append('content', content);

            const res = await fetch('api/dashboard_ajax.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();

            if (!res.ok || data.status === 'error' || data.success === false) {
                throw new Error(data.message || 'Gagal memperbarui catatan jurnal.');
            }

            // Perbarui tampilan kartu di halaman
            activeEditingCard.dataset.journalTitle = title;
            activeEditingCard.dataset.journalMood = mood;
            activeEditingCard.dataset.journalContent = content;

            const titleEl   = activeEditingCard.querySelector('.journal-card-title');
            const moodEl    = activeEditingCard.querySelector('.journal-card-mood');
            const contentEl = activeEditingCard.querySelector('.journal-card-content');

            if (titleEl) titleEl.textContent = title;
            if (contentEl) contentEl.textContent = content;
            if (moodEl) {
                const badgeCls = MOOD_BADGE_CLASSES[mood] || 'bg-terracotta-50 text-terracotta-600 border-terracotta-200/80';
                moodEl.className = `journal-card-mood px-2.5 py-0.5 rounded-full border text-[11px] font-extrabold ${badgeCls}`;
                moodEl.textContent = mood;
            }

            closeEditJournalModal();
        } catch (err) {
            alert(err.message || 'Terjadi kesalahan saat menyimpan perubahan jurnal.');
        } finally {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.textContent = 'Simpan Perubahan';
            }
        }
    };

    window.deleteJournalEntry = async function (btn) {
        closeAllJournalDropdowns();
        const card = btn.closest('.journal-entry-card, article');
        if (!card) return;

        const jTitle = card.dataset.journalTitle || card.querySelector('.journal-card-title')?.textContent.trim() || 'catatan ini';
        if (!confirm(`Hapus jurnal "${jTitle}"? Tindakan ini tidak dapat dibatalkan.`)) {
            return;
        }

        const jId      = card.dataset.journalId || '0';
        const jRawDate = card.dataset.journalRawDate || card.querySelector('.journal-card-date')?.textContent.trim() || '';

        card.style.opacity = '0.5';
        card.style.pointerEvents = 'none';

        try {
            const formData = new FormData();
            formData.append('action', 'delete_journal');
            formData.append('id', jId);
            formData.append('journal_id', jId);
            formData.append('title', jTitle);
            formData.append('created_at', jRawDate);

            const res = await fetch('api/dashboard_ajax.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();

            if (!res.ok || data.status === 'error' || data.success === false) {
                throw new Error(data.message || 'Gagal menghapus catatan jurnal.');
            }

            card.remove();
            updateJournalCounter();
        } catch (err) {
            card.style.opacity = '';
            card.style.pointerEvents = '';
            alert(err.message || 'Terjadi kesalahan saat menghapus jurnal.');
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const list = document.getElementById('journal-entries-list');
        if (list) {
            const observer = new MutationObserver(() => enhanceDynamicJournalCards());
            observer.observe(list, { childList: true });
        }

        const editModal = document.getElementById('journal-edit-modal');
        if (editModal) {
            editModal.addEventListener('click', (e) => {
                if (e.target === editModal) closeEditJournalModal();
            });
        }
    });
})();
</script>