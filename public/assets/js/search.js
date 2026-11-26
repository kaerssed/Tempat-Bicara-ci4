(function () {
    const searchMenus = [
        {
            title: 'Teman Cerita AI',
            subtitle: 'Utama',
            tab: 'chat',
            keywords: 'teman cerita ai chat sora curhat tanya',
            icon: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>`
        },
        {
            title: 'Beranda',
            subtitle: 'Utama',
            tab: 'beranda',
            keywords: 'beranda home utama dashboard mood wawasan',
            icon: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>`
        },
        {
            title: 'Cek Kondisi (PHQ-9)',
            subtitle: 'Utama',
            tab: 'skrining',
            keywords: 'cek kondisi phq-9 phq9 gad-7 gad7 skrining depresi cemas tes',
            icon: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>`
        },
        {
            title: 'Musik',
            subtitle: 'Fokus Inti',
            tab: 'musik',
            keywords: 'musik lagu suara alam hujan ombak piano fokus tidur tenang audio',
            icon: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>`
        },
        {
            title: 'Komunitas & Artikel',
            subtitle: 'Fokus Inti',
            tab: 'komunitas',
            keywords: 'komunitas artikel cerita anonim peluk virtual bacaan psikoedukasi',
            icon: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>`
        },
        {
            title: 'Jeda & Grounding',
            subtitle: 'Fokus Inti',
            tab: 'jeda',
            keywords: 'jeda grounding napas tenang relaksasi 4-4-4 panik',
            icon: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>`
        },
        {
            title: 'Jurnal',
            subtitle: 'Lainnya',
            tab: 'jurnal',
            keywords: 'jurnal tulis catatan refleksi harian diary perasaan',
            icon: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2zM22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>`
        }
    ];

    function escSearch(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function highlightMatch(text, query) {
        const safe = escSearch(text);
        if (!query) return safe;
        const escapedQ = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const regex = new RegExp(`(${escapedQ})`, 'ig');
        return safe.replace(regex, '<mark class="bg-terracotta-100 text-terracotta-700 font-extrabold rounded px-0.5">$1</mark>');
    }

    function renderSearchResults(rawQuery, dropdownEl) {
        if (!dropdownEl) return;

        const q = rawQuery.trim();
        const qLower = q.toLowerCase();

        const articles = Array.isArray(window.APP_CONFIG?.articlesList) ? window.APP_CONFIG.articlesList : [];
        const tracks   = Array.isArray(window.APP_CONFIG?.playlistTracks) ? window.APP_CONFIG.playlistTracks : [];

        // Filter Menu
        const matchedMenus = qLower === ''
            ? searchMenus.slice(0, 5)
            : searchMenus.filter(m =>
                m.title.toLowerCase().includes(qLower) ||
                m.subtitle.toLowerCase().includes(qLower) ||
                m.keywords.toLowerCase().includes(qLower)
            );

        // Filter Artikel
        const matchedArticles = qLower === ''
            ? articles.slice(0, 3)
            : articles.filter(a =>
                (a.title || '').toLowerCase().includes(qLower) ||
                (a.category || '').toLowerCase().includes(qLower) ||
                (a.content || '').toLowerCase().includes(qLower)
            ).slice(0, 5);

        // Filter Musik
        const matchedTracks = qLower === ''
            ? tracks.slice(0, 3)
            : tracks.filter(t =>
                (t.title || '').toLowerCase().includes(qLower) ||
                (t.category || '').toLowerCase().includes(qLower) ||
                (t.artist || '').toLowerCase().includes(qLower)
            ).slice(0, 5);

        if (matchedMenus.length === 0 && matchedArticles.length === 0 && matchedTracks.length === 0) {
            dropdownEl.innerHTML = `
                <div class="px-5 py-8 text-center">
                    <p class="text-xs font-bold text-stone-600">Tidak ada hasil untuk “${escSearch(q)}”</p>
                    <p class="text-[11px] text-stone-400 mt-1">Coba kata kunci lain seperti <span class="font-semibold text-terracotta-500">Musik</span>, <span class="font-semibold text-terracotta-500">Hujan</span>, atau <span class="font-semibold text-terracotta-500">Jurnal</span>.</p>
                </div>
            `;
            dropdownEl.classList.remove('hidden');
            return;
        }

        let html = '';

        // 1. Kategori MENU
        if (matchedMenus.length > 0) {
            html += `
                <div class="px-4 pt-1.5 pb-1 flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-wider text-stone-400">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    <span>MENU</span>
                </div>
                <div class="px-2 space-y-0.5">
                    ${matchedMenus.map(m => `
                        <button type="button" onclick="handleSearchSelectMenu('${m.tab}')"
                                class="group w-full px-2.5 py-2 rounded-2xl hover:bg-ivory-50 flex items-center justify-between gap-3 text-left transition min-h-0 cursor-pointer">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-2xl bg-terracotta-50 text-terracotta-500 border border-terracotta-100/80 flex items-center justify-center flex-shrink-0">
                                    ${m.icon}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs sm:text-[13px] font-extrabold text-stone-800 truncate">${highlightMatch(m.title, q)}</p>
                                    <p class="text-[11px] text-stone-400 truncate">${escSearch(m.subtitle)}</p>
                                </div>
                            </div>
                            <span class="text-stone-300 group-hover:text-terracotta-500 group-hover:translate-x-0.5 transition text-sm pr-1">→</span>
                        </button>
                    `).join('')}
                </div>
            `;
        }

        // 2. Kategori ARTIKEL
        if (matchedArticles.length > 0) {
            html += `
                <div class="${matchedMenus.length > 0 ? 'mt-2 pt-2 border-t border-stone-100' : ''} px-4 pb-1 flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-wider text-stone-400">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    <span>ARTIKEL</span>
                </div>
                <div class="px-2 space-y-0.5">
                    ${matchedArticles.map((art, i) => {
                        const realIdx = articles.indexOf(art);
                        return `
                            <button type="button" onclick="handleSearchSelectArticle(${realIdx >= 0 ? realIdx : i})"
                                    class="group w-full px-2.5 py-2 rounded-2xl hover:bg-ivory-50 flex items-center justify-between gap-3 text-left transition min-h-0 cursor-pointer">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-2xl bg-sage-50 text-sage-600 border border-sage-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2zM22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs sm:text-[13px] font-extrabold text-stone-800 truncate">${highlightMatch(art.title || '', q)}</p>
                                        <p class="text-[11px] text-stone-400 truncate">${escSearch(art.category || 'Psikoedukasi')} • ${escSearch(art.read_time || '3 mnt baca')}</p>
                                    </div>
                                </div>
                                <span class="text-stone-300 group-hover:text-sage-600 group-hover:translate-x-0.5 transition text-sm pr-1">→</span>
                            </button>
                        `;
                    }).join('')}
                </div>
            `;
        }

        // 3. Kategori MUSIK
        if (matchedTracks.length > 0) {
            html += `
                <div class="${(matchedMenus.length > 0 || matchedArticles.length > 0) ? 'mt-2 pt-2 border-t border-stone-100' : ''} px-4 pb-1 flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-wider text-stone-400">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13"/>
                        <circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>
                    </svg>
                    <span>MUSIK</span>
                </div>
                <div class="px-2 space-y-0.5">
                    ${matchedTracks.map(tr => `
                        <button type="button" onclick="handleSearchSelectTrack(${Number(tr.index) || 0})"
                                class="group w-full px-2.5 py-2 rounded-2xl hover:bg-ivory-50 flex items-center justify-between gap-3 text-left transition min-h-0 cursor-pointer">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="${escSearch(tr.cover || '')}" alt="" class="w-10 h-10 rounded-2xl object-cover border border-stone-200/80 flex-shrink-0">
                                <div class="min-w-0">
                                    <p class="text-xs sm:text-[13px] font-extrabold text-stone-800 truncate">${highlightMatch(tr.title || '', q)}</p>
                                    <p class="text-[11px] text-stone-400 truncate">${escSearch(tr.category || 'Relaksasi')} • ${escSearch(tr.duration || '')}</p>
                                </div>
                            </div>
                            <span class="text-stone-300 group-hover:text-terracotta-500 group-hover:translate-x-0.5 transition text-sm pr-1">▶</span>
                        </button>
                    `).join('')}
                </div>
            `;
        }

        dropdownEl.innerHTML = html;
        dropdownEl.classList.remove('hidden');
    }

    function closeAllSearchDropdowns() {
        document.getElementById('global-search-dropdown')?.classList.add('hidden');
        document.getElementById('mobile-search-dropdown')?.classList.add('hidden');
        document.getElementById('global-search-icon')?.classList.remove('text-terracotta-500');
    }

    window.clearGlobalSearch = function () {
        const input = document.getElementById('global-search-input');
        const clearBtn = document.getElementById('global-search-clear');
        const dropdown = document.getElementById('global-search-dropdown');
        if (input) {
            input.value = '';
            input.focus();
            renderSearchResults('', dropdown);
        }
        clearBtn?.classList.add('hidden');
        clearBtn?.classList.remove('flex');
    };

    window.toggleMobileSearch = function (forceState = null) {
        const bar   = document.getElementById('mobile-search-bar');
        const input = document.getElementById('mobile-search-input');
        const dd    = document.getElementById('mobile-search-dropdown');
        if (!bar) return;

        const shouldOpen = forceState !== null ? forceState : bar.classList.contains('hidden');
        if (shouldOpen) {
            bar.classList.remove('hidden');
            if (input) {
                input.focus();
                renderSearchResults(input.value, dd);
            }
        } else {
            bar.classList.add('hidden');
            dd?.classList.add('hidden');
        }
    };

    window.handleSearchSelectMenu = function (tabName) {
        closeAllSearchDropdowns();
        toggleMobileSearch(false);
        if (typeof switchTab === 'function') {
            switchTab(tabName);
        }
    };

    window.handleSearchSelectArticle = function (articleIndex) {
        closeAllSearchDropdowns();
        toggleMobileSearch(false);
        const articles = window.APP_CONFIG?.articlesList || [];
        const art = articles[articleIndex];
        if (!art) return;

        if (typeof openArticleReader === 'function') {
            openArticleReader(art.title, `${art.category} • ${art.read_time}`, art.content);
        } else if (typeof switchTab === 'function') {
            switchTab('komunitas');
        }
    };

    window.handleSearchSelectTrack = function (trackIndex) {
        closeAllSearchDropdowns();
        toggleMobileSearch(false);
        if (typeof switchTab === 'function') {
            switchTab('musik');
        }
        if (typeof playTrack === 'function') {
            playTrack(trackIndex);
        } else if (typeof selectTrack === 'function') {
            selectTrack(trackIndex);
        } else {
            const playBtn = document.querySelector(`#tab-musik button[onclick*="${trackIndex}"]`);
            if (playBtn) playBtn.click();
        }
    };

    // Pasang listener ke input desktop
    const desktopInput = document.getElementById('global-search-input');
    const desktopDd    = document.getElementById('global-search-dropdown');
    const clearBtn     = document.getElementById('global-search-clear');
    const searchIcon   = document.getElementById('global-search-icon');

    if (desktopInput && desktopDd) {
        desktopInput.addEventListener('focus', () => {
            document.getElementById('theme-dropdown')?.classList.add('hidden');
            document.getElementById('account-dropdown')?.classList.add('hidden');
            searchIcon?.classList.add('text-terracotta-500');
            renderSearchResults(desktopInput.value, desktopDd);
        });

        desktopInput.addEventListener('input', () => {
            const hasVal = desktopInput.value.trim().length > 0;
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', !hasVal);
                clearBtn.classList.toggle('flex', hasVal);
            }
            renderSearchResults(desktopInput.value, desktopDd);
        });

        desktopInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeAllSearchDropdowns();
                desktopInput.blur();
            }
        });
    }

    // Pasang listener ke input mobile
    const mobileInput = document.getElementById('mobile-search-input');
    const mobileDd    = document.getElementById('mobile-search-dropdown');
    if (mobileInput && mobileDd) {
        mobileInput.addEventListener('focus', () => renderSearchResults(mobileInput.value, mobileDd));
        mobileInput.addEventListener('input', () => renderSearchResults(mobileInput.value, mobileDd));
    }

    // Tutup dropdown saat klik di luar area pencarian
    document.addEventListener('click', (e) => {
        const dWrap = document.getElementById('global-search-wrapper');
        const mWrap = document.getElementById('mobile-search-wrapper');
        if (dWrap && !dWrap.contains(e.target)) {
            desktopDd?.classList.add('hidden');
            searchIcon?.classList.remove('text-terracotta-500');
        }
        if (mWrap && !mWrap.contains(e.target)) {
            mobileDd?.classList.add('hidden');
        }
    });
})();