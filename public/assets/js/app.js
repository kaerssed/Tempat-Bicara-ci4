const { moodInfoMap, themeCatalog } = window.APP_CONFIG;

let currentUserLevel    = window.APP_CONFIG.userLevel;
let currentUserExp      = window.APP_CONFIG.userExp;
let currentActiveTheme  = window.APP_CONFIG.activeTheme;
let currentMissionState = window.APP_CONFIG.missionState;

let isSavingMood      = false;
let isClaimingMission = false;

// =====================================================================
// NAVIGASI TAB & TOAST
// =====================================================================
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    const targetTab = document.getElementById('tab-' + tabName);
    if (targetTab) targetTab.classList.remove('hidden');

    document.querySelectorAll('.nav-btn').forEach(btn => {
        const active = btn.getAttribute('data-nav') === tabName;
        if (btn.closest('aside')) {
            btn.className = active
                ? 'nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-bold text-sm bg-terracotta-500 text-white shadow-sm transition cursor-pointer'
                : 'nav-btn w-full flex items-center gap-3.5 px-4 py-2.5 rounded-full font-medium text-sm text-stone-600 hover:bg-stone-100 transition cursor-pointer';
        } else {
            btn.className = active
                ? 'nav-btn flex flex-col items-center justify-center gap-1 py-1 px-2 text-terracotta-500 font-extrabold text-[10px]'
                : 'nav-btn flex flex-col items-center justify-center gap-1 py-1 px-2 text-stone-500 font-medium text-[10px]';
        }
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showToast(msg) {
    const t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.remove('hidden');
    setTimeout(() => t.classList.add('hidden'), 3400);
}

// =====================================================================
// LOGIKA TEMA DASHBOARD
// =====================================================================
const themeIconsSvg = {
    default: `<svg class="w-4 h-4 text-terracotta-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 119-9c0 2.5-1.8 4-4 4h-1.5a1.5 1.5 0 00-1.5 1.5c0 .4.2.8.4 1.1.3.4.4.8.4 1.2 0 .7-.6 1.2-1.3 1.2H12z"/></svg>`,
    ocean:   `<svg class="w-4 h-4 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12c2-2 4-2 6 0s4 2 6 0 4-2 6 0M2 17c2-2 4-2 6 0s4 2 6 0 4-2 6 0M2 7c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/></svg>`,
    forest:  `<svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3L5 14h5v7h4v-7h5L12 3z"/></svg>`,
    sunset:  `<svg class="w-4 h-4 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 18a5 5 0 00-10 0M12 9V2M4.22 10.22l1.42 1.42M1 18h2M21 18h2M18.36 11.64l1.42-1.42M23 22H1"/></svg>`
};

function checkThemeUnlocked(meta, lvl = currentUserLevel, exp = currentUserExp) {
    return (lvl >= meta.min_level) || (exp >= meta.min_exp);
}

function renderThemeDropdown() {
    const listEl    = document.getElementById('theme-options-list');
    const counterEl = document.getElementById('theme-unlocked-counter');
    if (!listEl) return;

    const keys = Object.keys(themeCatalog);
    let unlockedCount = 0;

    listEl.innerHTML = keys.map(key => {
        const t = themeCatalog[key];
        const unlocked = checkThemeUnlocked(t);
        if (unlocked) unlockedCount++;
        const isSelected = (currentActiveTheme === key);

        const dotsHtml = `
            <div class="flex items-center -space-x-1.5 flex-shrink-0">
                <span class="w-4 h-4 rounded-full border border-white shadow-2xs" style="background:${t.dots[0]}"></span>
                <span class="w-4 h-4 rounded-full border border-white shadow-2xs" style="background:${t.dots[1]}"></span>
                <span class="w-4 h-4 rounded-full border border-white shadow-2xs" style="background:${t.dots[2]}"></span>
            </div>
        `;

        const rightBadge = isSelected
            ? `<span class="text-terracotta-500 font-extrabold text-sm">✓</span>`
            : (!unlocked
                ? `<div class="flex flex-col items-end flex-shrink-0">
                       <span class="text-stone-400 text-xs">🔒</span>
                       <span class="text-[10px] font-bold text-stone-400">Lv.${t.min_level}</span>
                   </div>`
                : `<span class="text-[10px] font-bold text-stone-400 opacity-0 group-hover:opacity-100">Pilih</span>`);

        return `
            <button type="button" onclick="selectDashboardTheme('${key}')"
                    class="group w-full px-3 py-2.5 rounded-2xl flex items-center justify-between gap-3 text-left transition min-h-0 cursor-pointer ${
                        isSelected
                            ? 'bg-stone-100/90 border border-stone-200/80'
                            : (unlocked ? 'hover:bg-stone-50 border border-transparent' : 'opacity-65 hover:bg-stone-50/70 border border-transparent')
                    }">
                <div class="flex items-center gap-3 min-w-0">
                    ${dotsHtml}
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            ${themeIconsSvg[key] || ''}
                            <span class="font-extrabold text-xs ${unlocked ? 'text-stone-800' : 'text-stone-500'} truncate">${t.name}</span>
                        </div>
                        <p class="text-[11px] text-stone-400 truncate mt-0.5">
                            ${unlocked ? t.subtitle : `${t.subtitle} • Buka di Lv.${t.min_level} (${t.min_exp} EXP)`}
                        </p>
                    </div>
                </div>
                ${rightBadge}
            </button>
        `;
    }).join('');

    if (counterEl) {
        counterEl.textContent = `${unlockedCount}/${keys.length} Terbuka`;
    }
}

function toggleThemeMenu(e) {
    if (e) e.stopPropagation();
    document.getElementById('account-dropdown')?.classList.add('hidden');
    const dd = document.getElementById('theme-dropdown');
    if (!dd) return;
    if (dd.classList.contains('hidden')) {
        renderThemeDropdown();
        dd.classList.remove('hidden');
    } else {
        dd.classList.add('hidden');
    }
}

function openMissionsFromTheme() {
    document.getElementById('theme-dropdown')?.classList.add('hidden');
    toggleMissionWidget(true);
}

async function selectDashboardTheme(themeKey) {
    const meta = themeCatalog[themeKey];
    if (!meta) return;

    if (!checkThemeUnlocked(meta)) {
        showToast(`Tema ${meta.name} terbuka saat Level ${meta.min_level} (${meta.min_exp} EXP).`);
        return;
    }

    currentActiveTheme = themeKey;
    document.body.setAttribute('data-theme', themeKey);
    renderThemeDropdown();

    try {
        const fd = new FormData();
        fd.append('ajax_action', 'set_theme');
        fd.append('theme_key', themeKey);

        const res  = await fetch('api/dashboard_ajax.php', { method: 'POST', body: fd, cache: 'no-store' });
        const data = await res.json();
        showToast(data.message || 'Tema berhasil diperbarui.');
    } catch (err) {
        console.error(err);
    }
}

document.addEventListener('click', (e) => {
    const themeWrap = document.getElementById('theme-menu-wrapper');
    const accWrap   = document.getElementById('account-menu-wrapper');
    if (themeWrap && !themeWrap.contains(e.target)) {
        document.getElementById('theme-dropdown')?.classList.add('hidden');
    }
    if (accWrap && !accWrap.contains(e.target)) {
        document.getElementById('account-dropdown')?.classList.add('hidden');
    }
});

// =====================================================================
// LEVEL & EXP UPDATER (Header + Kartu Perjalananmu di Beranda)
// =====================================================================
function updateExpUI(p) {
    if (!p) return;

    const prevUnlocked = Object.values(themeCatalog)
        .filter(t => checkThemeUnlocked(t, currentUserLevel, currentUserExp))
        .map(t => t.key);

    if (p.level !== undefined) currentUserLevel = parseInt(p.level, 10);
    if (p.exp !== undefined)   currentUserExp   = parseInt(p.exp, 10);

    const lvlEl = document.getElementById('header-level');
    const expEl = document.getElementById('header-exp');
    if (lvlEl) lvlEl.textContent = 'Level ' + currentUserLevel;
    if (expEl) expEl.textContent = currentUserExp + ' EXP';

    // Sinkronkan kartu "Perjalananmu" di Beranda
    const expInLevel    = currentUserExp % 100;
    const xpToNextLevel = 100 - expInLevel;
    const pct           = Math.max(6, Math.min(100, expInLevel));
    const ranks         = { 1: 'Newcomer', 2: 'Explorer', 3: 'Mindful Seeker', 4: 'Calm Guardian' };

    const hLvl    = document.getElementById('home-journey-level');
    const hRank   = document.getElementById('home-journey-rank');
    const hExp    = document.getElementById('home-journey-exp');
    const hBar    = document.getElementById('home-journey-bar');
    const hNext   = document.getElementById('home-journey-next-xp');
    const hStExp  = document.getElementById('home-stat-exp');
    const hStThm  = document.getElementById('home-stat-themes');

    if (hLvl)   hLvl.textContent   = 'Level ' + currentUserLevel;
    if (hRank)  hRank.textContent  = ranks[currentUserLevel] || ('Level ' + currentUserLevel + ' Guardian');
    if (hExp)   hExp.textContent   = currentUserExp + ' XP';
    if (hBar)   hBar.style.width   = pct + '%';
    if (hNext)  hNext.textContent  = `${xpToNextLevel} XP lagi ke Level ${currentUserLevel + 1}`;
    if (hStExp) hStExp.textContent = String(currentUserExp);

    const nowUnlockedCount = Object.values(themeCatalog)
        .filter(t => checkThemeUnlocked(t, currentUserLevel, currentUserExp)).length;
    if (hStThm) hStThm.textContent = `${nowUnlockedCount}/${Object.keys(themeCatalog).length}`;

    renderThemeDropdown();

    const newlyUnlocked = Object.values(themeCatalog).filter(t =>
        checkThemeUnlocked(t, currentUserLevel, currentUserExp) && !prevUnlocked.includes(t.key)
    );

    if (newlyUnlocked.length > 0) {
        setTimeout(() => {
            showToast(`Tema baru terbuka: ${newlyUnlocked[0].name}! Klik ikon palet di atas untuk mencobanya.`);
        }, 800);
    }
}

// =====================================================================
// WIDGET MISI HARIAN (VERSI RINGKAS)
// =====================================================================
const missionIconsSvg = {
    login_harian: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>`,
    chat_ai:      `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>`,
    baca_artikel: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path stroke-linecap="round" stroke-linejoin="round" d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2zM22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>`,
    dengar_musik: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="12" cy="8" r="5"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5L7 21l5-3 5 3-1.5-8.5"/></svg>`,
    tulis_jurnal: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>`,
    checkin_mood: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M8.5 10c.5-.8 1.5-.8 2 0M13.5 10c.5-.8 1.5-.8 2 0"/><path stroke-linecap="round" d="M8.5 14c1 1.8 6 1.8 7 0"/></svg>`
};

function toggleMissionWidget(forceState = null) {
    document.getElementById('account-dropdown')?.classList.add('hidden');
    document.getElementById('theme-dropdown')?.classList.add('hidden');

    const pop        = document.getElementById('daily-mission-popover');
    const mascotIcon = document.getElementById('mission-fab-mascot');
    const closeIcon  = document.getElementById('mission-fab-close');

    const isHidden   = pop.classList.contains('hidden');
    const shouldOpen = forceState !== null ? forceState : isHidden;

    if (shouldOpen) {
        renderMissionWidget(currentMissionState);
        pop.classList.remove('hidden');
        mascotIcon?.classList.add('hidden');
        closeIcon?.classList.remove('hidden');
    } else {
        pop.classList.add('hidden');
        mascotIcon?.classList.remove('hidden');
        closeIcon?.classList.add('hidden');
    }
}

function goToMissionTarget(tabKey, hintText) {
    toggleMissionWidget(false);
    if (tabKey === 'mood') {
        openMoodModal();
    } else if (tabKey) {
        switchTab(tabKey);
    }
    if (hintText) showToast(hintText);
}

function renderMissionWidget(state) {
    if (!state) return;
    currentMissionState = state;

    const bar     = document.getElementById('mission-overall-bar');
    const countEl = document.getElementById('mission-overall-count');
    const badgeEl = document.getElementById('mission-fab-badge');
    const listEl  = document.getElementById('mission-list-container');

    const pct = Math.round((state.claimed_count / Math.max(1, state.total_count)) * 100);
    if (bar) bar.style.width = pct + '%';
    if (countEl) countEl.textContent = `${state.claimed_count}/${state.total_count}`;

    // Sinkronkan kartu Perjalananmu di Beranda
    const hStMissions = document.getElementById('home-stat-missions');
    const hTasksEl    = document.getElementById('home-journey-tasks');
    if (hStMissions) {
        hStMissions.textContent = `${state.claimed_count}/${state.total_count}`;
    }
    if (hTasksEl && Array.isArray(state.missions)) {
        const pending = state.missions.filter(m => !m.is_claimed).slice(0, 3);
        hTasksEl.textContent = pending.length > 0
            ? pending.map((m, idx) => `${idx + 1}. ${m.title}`).join('  ')
            : 'Semua misi harian hari ini sudah selesai! Klaim hadiahmu di Misi Harian.';
    }

    if (badgeEl) {
        if (state.claimable_count > 0) {
            badgeEl.textContent = state.claimable_count;
            badgeEl.classList.remove('hidden');
        } else {
            badgeEl.classList.add('hidden');
        }
    }

    if (!listEl) return;
    listEl.innerHTML = state.missions.map(m => {
        const iconSvg = missionIconsSvg[m.key] || missionIconsSvg.login_harian;
        let leftIconClass = 'bg-stone-100 text-stone-400';
        if (m.is_claimed) {
            leftIconClass = 'bg-emerald-50 text-emerald-600';
        } else if (m.can_claim) {
            leftIconClass = 'bg-orange-100 text-orange-500';
        }

        let rightActionHtml = '';
        if (m.is_claimed) {
            rightActionHtml = `
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-extrabold">
                    ✓ Diklaim
                </span>
            `;
        } else if (m.can_claim) {
            rightActionHtml = `
                <button type="button" onclick="claimDailyMission('${m.key}')"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-[11px] font-extrabold shadow-sm active:scale-95 transition min-h-0 cursor-pointer">
                    <span>Klaim</span>
                </button>
            `;
        } else {
            rightActionHtml = `
                <button type="button" onclick='goToMissionTarget(${JSON.stringify(m.tab)}, ${JSON.stringify(m.hint)})'
                        title="${m.hint}"
                        class="w-8 h-8 rounded-full border-2 border-dashed border-stone-200 hover:border-amber-400 text-stone-400 hover:text-amber-500 flex items-center justify-center transition min-h-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <rect x="5" y="11" width="14" height="10" rx="2"/>
                        <path stroke-linecap="round" d="M8 11V7a4 4 0 018 0v4"/>
                    </svg>
                </button>
            `;
        }

        return `
            <div class="px-3 py-2.5 flex items-center justify-between gap-2.5 hover:bg-stone-50/70 transition">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full ${leftIconClass} flex items-center justify-center flex-shrink-0">
                        ${iconSvg}
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-xs text-stone-800 truncate">${m.title}</p>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200/80 text-amber-800 text-[10px] font-extrabold">
                                +${m.xp} XP
                            </span>
                            <span class="text-[11px] font-bold text-stone-400">${m.progress}/${m.target}</span>
                        </div>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    ${rightActionHtml}
                </div>
            </div>
        `;
    }).join('');
}

async function trackDailyMission(missionKey) {
    try {
        const fd = new FormData();
        fd.append('ajax_action', 'track_mission');
        fd.append('mission_key', missionKey);

        const res  = await fetch('api/dashboard_ajax.php', { method: 'POST', body: fd, cache: 'no-store' });
        const data = await res.json();
        if (data.status === 'success' && data.mission_state) {
            renderMissionWidget(data.mission_state);
        }
    } catch (err) {
        console.error(err);
    }
}

async function claimDailyMission(missionKey) {
    if (isClaimingMission) return;
    isClaimingMission = true;

    try {
        const fd = new FormData();
        fd.append('ajax_action', 'claim_mission');
        fd.append('mission_key', missionKey);

        const res  = await fetch('api/dashboard_ajax.php', { method: 'POST', body: fd, cache: 'no-store' });
        const data = await res.json();

        if (data.status === 'success') {
            updateExpUI(data.progress);
            if (data.mission_state) renderMissionWidget(data.mission_state);
            showToast(data.message);
        } else {
            showToast(data.message || 'Gagal mengklaim hadiah.');
        }
    } catch (err) {
        console.error(err);
        showToast('Terjadi kesalahan saat mengklaim misi.');
    } finally {
        isClaimingMission = false;
    }
}

// =====================================================================
// CHECK-IN MOOD HARIAN
// =====================================================================
function resetMoodButtons() {
    document.querySelectorAll('.mood-choice-btn').forEach(btn => {
        btn.blur();
        btn.classList.remove(
            'opacity-60', 'pointer-events-none', 'border-terracotta-500',
            'bg-terracotta-50', 'ring-2', 'ring-terracotta-500/30'
        );
        btn.classList.add('border-stone-200/80', 'bg-white');
    });
}

function openMoodModal() {
    document.getElementById('account-dropdown')?.classList.add('hidden');
    resetMoodButtons();
    const modal = document.getElementById('mood-checkin-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
}

function closeMoodModal() {
    const modal = document.getElementById('mood-checkin-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
    resetMoodButtons();
}

async function selectDailyMood(moodKey, btnEl) {
    if (isSavingMood) return;
    isSavingMood = true;

    resetMoodButtons();
    document.querySelectorAll('.mood-choice-btn').forEach(b => b.classList.add('opacity-60', 'pointer-events-none'));

    if (btnEl) {
        btnEl.classList.remove('opacity-60', 'border-stone-200/80', 'bg-white');
        btnEl.classList.add('border-terracotta-500', 'bg-terracotta-50', 'ring-2', 'ring-terracotta-500/30');
    }

    try {
        const fd = new FormData();
        fd.append('ajax_action', 'save_mood');
        fd.append('mood_type', moodKey);

        const res  = await fetch('api/dashboard_ajax.php', { method: 'POST', body: fd, cache: 'no-store' });
        const data = await res.json();

        if (data.status === 'success') {
            const info = moodInfoMap[moodKey] || moodInfoMap['bahagia'];
            const box  = document.getElementById('dash-mood-box');
            if (box) box.className = `p-4 rounded-2xl border ${info.badge} flex items-center gap-4`;

            document.getElementById('dash-mood-emoji').textContent = info.emoji;
            document.getElementById('dash-mood-label').textContent = info.label;
            document.getElementById('dash-mood-time').textContent  = 'Dicatat pukul ' + data.time + ' WIB';
            document.getElementById('dash-mood-tip').textContent   = '💡 ' + info.tip;

            if (typeof window.updateMoodCalendarToday === 'function') {
                window.updateMoodCalendarToday(moodKey, data.time);
            }

            updateExpUI(data.progress);
            if (data.mission_state) renderMissionWidget(data.mission_state);
            closeMoodModal();
            showToast(data.message);
        } else {
            showToast(data.message || 'Gagal mencatat mood.');
        }
    } catch (err) {
        console.error(err);
        showToast('Terjadi kesalahan koneksi saat menyimpan mood.');
    } finally {
        isSavingMood = false;
        resetMoodButtons();
    }
}

// =====================================================================
// AKUN, PROFIL, SOS, & ARTIKEL READER
// =====================================================================
function openArticleReader(title, meta, content) {
    document.getElementById('reader-article-title').textContent   = title;
    document.getElementById('reader-article-meta').textContent    = meta;
    document.getElementById('reader-article-content').textContent = content;
    document.getElementById('modal-article-reader').classList.remove('hidden');
    trackDailyMission('baca_artikel');
}

function closeArticleReader() {
    document.getElementById('modal-article-reader').classList.add('hidden');
}

function openSosModal()  { document.getElementById('sos-modal').classList.remove('hidden'); }
function closeSosModal() { document.getElementById('sos-modal').classList.add('hidden'); }

function toggleAccountMenu(e) {
    if (e) e.stopPropagation();
    document.getElementById('theme-dropdown')?.classList.add('hidden');
    document.getElementById('account-dropdown')?.classList.toggle('hidden');
}

function openAccountModal(id) {
    document.getElementById('account-dropdown')?.classList.add('hidden');
    document.getElementById(id)?.classList.remove('hidden');
}

function closeAccountModals() {
    document.getElementById('modal-edit-profile')?.classList.add('hidden');
    document.getElementById('modal-change-password')?.classList.add('hidden');
}

function previewProfilePhoto(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];

    if (file.size > 3 * 1024 * 1024) {
        showToast('Ukuran foto maksimal 3 MB.');
        input.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
        const preview = document.getElementById('edit-avatar-preview');
        const initial = document.getElementById('edit-avatar-initial');
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        if (initial) initial.classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

document.getElementById('form-edit-profile')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('btn-save-profile');
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    try {
        const fd = new FormData(e.target);
        fd.append('ajax_action', 'update_profile');

        const res  = await fetch('api/dashboard_ajax.php', { method: 'POST', body: fd, cache: 'no-store' });
        const data = await res.json();
        showToast(data.message);

        if (data.status === 'success') {
            const heroName   = document.getElementById('hero-user-name');
            const dropName   = document.getElementById('dropdown-user-name');
            const dropEmail  = document.getElementById('dropdown-user-email');
            const avatarWrap = document.getElementById('header-avatar-wrap');

            if (heroName)  heroName.textContent  = data.nama + '!';
            if (dropName)  dropName.textContent  = data.nama;
            if (dropEmail) dropEmail.textContent = data.email;
            if (avatarWrap) {
                if (data.avatar) {
                    avatarWrap.innerHTML = `<img src="${data.avatar}?v=${Date.now()}" alt="Foto Profil" class="w-full h-full object-cover">`;
                } else {
                    avatarWrap.textContent = data.nama.charAt(0).toUpperCase();
                }
            }
            closeAccountModals();
        }
    } catch (err) {
        console.error(err);
        showToast('Gagal menyimpan perubahan profil.');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Simpan Perubahan';
    }
});

document.getElementById('form-change-password')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    fd.append('action', 'change_password');
    const res  = await fetch('api/handler.php', { method: 'POST', body: fd });
    const data = await res.json();
    showToast(data.message);
    if (data.status === 'success') {
        e.target.reset();
        closeAccountModals();
    }
});

// Inisialisasi awal UI
renderThemeDropdown();
renderMissionWidget(currentMissionState);

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('sw.js');
}