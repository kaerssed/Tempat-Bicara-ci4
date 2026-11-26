(function () {
    const rankNames = {
        1: 'Newcomer',
        2: 'Explorer',
        3: 'Mindful Seeker',
        4: 'Calm Guardian',
        5: 'Serene Master'
    };

    const monthNamesId = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function getRankTitle(lvl) {
        return rankNames[lvl] || (`Guardian Lv.${lvl}`);
    }

    function getCategoryIconSvg(category) {
        switch (category) {
            case 'chat':
                return `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>`;
            case 'mood':
                return `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M8.5 10c.5-.8 1.5-.8 2 0M13.5 10c.5-.8 1.5-.8 2 0"/><path stroke-linecap="round" d="M8.5 14c1 1.8 6 1.8 7 0"/></svg>`;
            case 'jurnal':
                return `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path stroke-linecap="round" stroke-linejoin="round" d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2zM22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>`;
            case 'skrining':
                return `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>`;
            case 'misi':
            default:
                return `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="12" cy="8" r="5"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5L7 21l5-3 5 3-1.5-8.5"/></svg>`;
        }
    }

    function formatIndoDateTime(isoStr) {
        if (!isoStr) return '';
        const clean = String(isoStr).replace(' ', 'T');
        const dt = new Date(clean);
        if (isNaN(dt.getTime())) return isoStr;

        const day   = dt.getDate();
        const month = monthNamesId[dt.getMonth()];
        const year  = dt.getFullYear();
        const hh    = String(dt.getHours()).padStart(2, '0');
        const mm    = String(dt.getMinutes()).padStart(2, '0');
        return `${day} ${month} ${year} pukul ${hh}.${mm}`;
    }

    function escHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function resolveLevelAndExp() {
        const rawLvl = typeof currentUserLevel !== 'undefined'
            ? Number(currentUserLevel)
            : Number(window.APP_CONFIG?.userLevel || 1);
        const rawExp = typeof currentUserExp !== 'undefined'
            ? Number(currentUserExp)
            : Number(window.APP_CONFIG?.userExp || 0);

        const safeExp = Math.max(0, isNaN(rawExp) ? 0 : rawExp);
        const computedLvl = Math.max(1, Math.floor(safeExp / 100) + 1);
        const lvl = Math.max(isNaN(rawLvl) ? 1 : rawLvl, computedLvl);

        const baseExpForLevel = (lvl - 1) * 100;
        let expInLevel = safeExp - baseExpForLevel;
        if (expInLevel < 0 || expInLevel >= 100) {
            expInLevel = safeExp % 100;
        }

        return {
            lvl,
            totalExp: safeExp,
            expInLevel,
            targetExp: 100,
            remainExp: Math.max(0, 100 - expInLevel)
        };
    }

    window.renderLevelProgressModal = function () {
        const { lvl, totalExp, expInLevel, targetExp, remainExp } = resolveLevelAndExp();

        const currentRank   = getRankTitle(lvl);
        const nextRank      = getRankTitle(lvl + 1);
        const progressWidth = expInLevel === 0 ? 0 : Math.max(4, Math.min(100, expInLevel));

        const rankEl     = document.getElementById('lvl-modal-rank');
        const lvlEl      = document.getElementById('lvl-modal-level');
        const totalBadge = document.getElementById('lvl-modal-total-badge');
        const curExpEl   = document.getElementById('lvl-modal-cur-exp');
        const tgtExpEl   = document.getElementById('lvl-modal-target-exp');
        const barEl      = document.getElementById('lvl-modal-bar');
        const hintEl     = document.getElementById('lvl-modal-next-hint');

        if (rankEl)     rankEl.textContent     = currentRank;
        if (lvlEl)      lvlEl.textContent      = `Level ${lvl}`;
        if (totalBadge) totalBadge.textContent = `Total: ${totalExp} EXP`;
        if (curExpEl)   curExpEl.textContent   = `${expInLevel} EXP`;
        if (tgtExpEl)   tgtExpEl.textContent   = `${targetExp} EXP`;
        if (barEl)      barEl.style.width      = `${progressWidth}%`;
        if (hintEl)     hintEl.textContent     = `${remainExp} EXP lagi untuk mencapai ${nextRank}`;

        // Filter aktivitas
        const catFilter   = document.getElementById('lvl-filter-category')?.value || 'all';
        const startFilter = document.getElementById('lvl-filter-start')?.value || '';
        const endFilter   = document.getElementById('lvl-filter-end')?.value || '';
        const resetBtn    = document.getElementById('lvl-filter-reset');

        if (resetBtn) {
            const hasFilter = (catFilter !== 'all') || startFilter !== '' || endFilter !== '';
            resetBtn.classList.toggle('hidden', !hasFilter);
        }

        const activities = Array.isArray(window.APP_CONFIG?.expActivities)
            ? window.APP_CONFIG.expActivities
            : [];

        const filtered = activities.filter(item => {
            if (catFilter !== 'all' && item.category !== catFilter) return false;
            const itemDate = (item.date || String(item.timestamp || '').slice(0, 10)).slice(0, 10);
            if (startFilter && itemDate && itemDate < startFilter) return false;
            if (endFilter && itemDate && itemDate > endFilter) return false;
            return true;
        });

        const listEl = document.getElementById('lvl-activity-list');
        if (!listEl) return;

        if (filtered.length === 0) {
            listEl.innerHTML = `
                <div class="rounded-2xl bg-white border border-stone-200/80 px-5 py-8 text-center">
                    <p class="text-xs font-bold text-stone-600">Belum ada riwayat aktivitas EXP pada filter ini.</p>
                    <p class="text-[11px] text-stone-400 mt-1">Mulai obrolan dengan AI, catat mood, atau klaim misi harian untuk mengumpulkan EXP!</p>
                </div>
            `;
            return;
        }

        listEl.innerHTML = filtered.map(item => `
            <div class="rounded-2xl bg-white border border-stone-200/80 hover:border-terracotta-200 px-4 py-3 flex items-center justify-between gap-3 transition">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-terracotta-50 text-terracotta-500 border border-terracotta-100/80 flex items-center justify-center flex-shrink-0">
                        ${getCategoryIconSvg(item.category)}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-extrabold text-stone-800 truncate">${escHtml(item.title)}</p>
                        <p class="text-[11px] text-stone-400 mt-0.5 truncate">${escHtml(formatIndoDateTime(item.timestamp))}</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full bg-terracotta-500 text-white text-[11px] font-extrabold shadow-2xs flex-shrink-0">
                    +${Number(item.xp) || 10} EXP
                </span>
            </div>
        `).join('');
    };

    window.resetLevelFilters = function () {
        const catEl   = document.getElementById('lvl-filter-category');
        const startEl = document.getElementById('lvl-filter-start');
        const endEl   = document.getElementById('lvl-filter-end');
        if (catEl)   catEl.value   = 'all';
        if (startEl) startEl.value = '';
        if (endEl)   endEl.value   = '';
        window.renderLevelProgressModal();
    };

    window.openLevelProgressModal = function () {
        document.getElementById('account-dropdown')?.classList.add('hidden');
        document.getElementById('theme-dropdown')?.classList.add('hidden');

        window.renderLevelProgressModal();
        const modal = document.getElementById('modal-level-progress');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeLevelProgressModal = function () {
        const modal = document.getElementById('modal-level-progress');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    window.openLevelFromJourney = function () {
        const headerPill = document.getElementById('header-level-pill');
        if (headerPill) {
            headerPill.scrollIntoView({ behavior: 'smooth', block: 'center' });
            headerPill.classList.add('ring-4', 'ring-terracotta-500/35', 'scale-105');
            setTimeout(() => {
                headerPill.classList.remove('ring-4', 'ring-terracotta-500/35', 'scale-105');
            }, 1300);
        }
        setTimeout(() => {
            window.openLevelProgressModal();
        }, 220);
    };

    // Sinkronkan modal & daftar riwayat secara otomatis setiap kali EXP/Misi bertambah
    const prevUpdateExpUI = window.updateExpUI;
    window.updateExpUI = function (p) {
        if (p && typeof p === 'object') {
            window.APP_CONFIG = window.APP_CONFIG || {};
            window.APP_CONFIG.expActivities = Array.isArray(window.APP_CONFIG.expActivities)
                ? window.APP_CONFIG.expActivities
                : [];

            const prevExp = Number(window.APP_CONFIG.userExp || 0);
            const newExp = typeof p.exp === 'number' ? p.exp : prevExp;
            const gainedExp = Math.max(0, newExp - prevExp);

            if (typeof p.exp === 'number') {
                window.APP_CONFIG.userExp = p.exp;
                if (typeof currentUserExp !== 'undefined') currentUserExp = p.exp;
            }
            if (typeof p.level === 'number') {
                window.APP_CONFIG.userLevel = p.level;
                if (typeof currentUserLevel !== 'undefined') currentUserLevel = p.level;
            }

            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            const nowStr = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
            const todayStr = nowStr.slice(0, 10);

            // Deteksi misi yang baru diklaim dari missionState
            if (p.missionState && Array.isArray(p.missionState.missions)) {
                window.APP_CONFIG.missionState = p.missionState;
                p.missionState.missions.forEach((m) => {
                    if (m.is_claimed) {
                        const missionTitle = `Misi Harian: ${m.title}`;
                        const alreadyLogged = window.APP_CONFIG.expActivities.some(
                            (act) => act.title === missionTitle && (act.date || '').slice(0, 10) === todayStr
                        );
                        if (!alreadyLogged) {
                            window.APP_CONFIG.expActivities.unshift({
                                category: 'misi',
                                title: missionTitle,
                                xp: Number(m.xp) || gainedExp || 10,
                                timestamp: nowStr,
                                date: todayStr
                            });
                        }
                    }
                });
            } else if (p.activity && typeof p.activity === 'object' && gainedExp > 0) {
                window.APP_CONFIG.expActivities.unshift({
                    category: p.activity.category || 'misi',
                    title: p.activity.title || 'Aktivitas EXP',
                    xp: Number(p.activity.xp) || gainedExp,
                    timestamp: p.activity.timestamp || nowStr,
                    date: (p.activity.date || todayStr).slice(0, 10)
                });
            }
        }

        if (typeof prevUpdateExpUI === 'function') {
            prevUpdateExpUI(p);
        }
        window.renderLevelProgressModal();
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            window.closeLevelProgressModal();
        }
    });
})();