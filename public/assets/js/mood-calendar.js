(function () {
    const monthNamesId = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    const moodOrder = ['bahagia', 'netral', 'sedih', 'kecewa', 'marah', 'menangis'];

    const moodLabels = {
        bahagia:  'Bahagia',
        netral:   'Netral',
        sedih:    'Sedih',
        kecewa:   'Kecewa',
        marah:    'Marah',
        menangis: 'Menangis'
    };

    // Ikon wajah outline selaras tema Tempat Bicara
    function getMoodFaceSvg(key, sizeClass = 'w-5 h-5 sm:w-6 sm:h-6') {
        const isDarkIcon = (key === 'menangis');
        const colorClass = isDarkIcon ? 'text-stone-700' : 'text-terracotta-500';

        switch (key) {
            case 'bahagia':
                return `
                    <svg class="${sizeClass} ${colorClass}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <circle cx="12" cy="12" r="9.5"/>
                        <path stroke-linecap="round" d="M8.2 10.2c.5-.8 1.5-.8 2 0M13.8 10.2c.5-.8 1.5-.8 2 0"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.3 13.8c.7 2.2 6.7 2.2 7.4 0H8.3z"/>
                    </svg>
                `;
            case 'netral':
                return `
                    <svg class="${sizeClass} ${colorClass}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <circle cx="12" cy="12" r="9.5"/>
                        <circle cx="9" cy="10" r="1" fill="currentColor" stroke="none"/>
                        <circle cx="15" cy="10" r="1" fill="currentColor" stroke="none"/>
                        <line x1="8.8" y1="14.5" x2="15.2" y2="14.5" stroke-linecap="round"/>
                    </svg>
                `;
            case 'sedih':
                return `
                    <svg class="${sizeClass} ${colorClass}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <circle cx="12" cy="12" r="9.5"/>
                        <circle cx="9" cy="10" r="1" fill="currentColor" stroke="none"/>
                        <circle cx="15" cy="10" r="1" fill="currentColor" stroke="none"/>
                        <path stroke-linecap="round" d="M8.6 15.6c.9-1.5 5.9-1.5 6.8 0"/>
                    </svg>
                `;
            case 'kecewa':
                return `
                    <svg class="${sizeClass} ${colorClass}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <circle cx="12" cy="12" r="9.5"/>
                        <path stroke-linecap="round" d="M8 10.3h2.2M13.8 10.3H16"/>
                        <path stroke-linecap="round" d="M8.8 15.3c1.2-.9 5.2-.9 6.4 0"/>
                    </svg>
                `;
            case 'marah':
                return `
                    <svg class="${sizeClass} ${colorClass}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <circle cx="12" cy="12" r="9.5"/>
                        <path stroke-linecap="round" d="M7.8 8.8l2.5 1.1M16.2 8.8l-2.5 1.1"/>
                        <circle cx="9" cy="11" r="0.9" fill="currentColor" stroke="none"/>
                        <circle cx="15" cy="11" r="0.9" fill="currentColor" stroke="none"/>
                        <path stroke-linecap="round" d="M8.8 15.8c1-1.3 5.4-1.3 6.4 0"/>
                    </svg>
                `;
            case 'menangis':
            default:
                return `
                    <svg class="${sizeClass} ${colorClass}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <circle cx="12" cy="12" r="9.5"/>
                        <path stroke-linecap="round" d="M8 10.2c.5-.6 1.5-.6 2 0M14 10.2c.5-.6 1.5-.6 2 0"/>
                        <path stroke-linecap="round" d="M8.5 12v2.2M15.5 12v2.2"/>
                        <ellipse cx="12" cy="15.4" rx="2" ry="1.5"/>
                    </svg>
                `;
        }
    }

    const todayStr   = window.APP_CONFIG?.todayDate || new Date().toISOString().slice(0, 10);
    const todayParts = todayStr.split('-').map(n => parseInt(n, 10));

    let viewYear  = todayParts[0] || new Date().getFullYear();
    let viewMonth = (todayParts[1] ? todayParts[1] - 1 : new Date().getMonth());

    function pad2(n) {
        return n < 10 ? '0' + n : String(n);
    }

    window.renderMoodCalendar = function () {
        const gridEl     = document.getElementById('mood-cal-grid');
        const labelEl    = document.getElementById('mood-cal-month-label');
        const subtitleEl = document.getElementById('mood-cal-subtitle');
        const legendEl   = document.getElementById('mood-cal-legend');
        if (!gridEl) return;

        const logsMap = window.APP_CONFIG?.moodLogsMap || {};
        const monthPrefix = `${viewYear}-${pad2(viewMonth + 1)}-`;

        if (labelEl) {
            labelEl.textContent = `${monthNamesId[viewMonth]} ${viewYear}`;
        }

        const firstDayOfWeek = new Date(viewYear, viewMonth, 1).getDay(); // 0 = Minggu
        const daysInMonth    = new Date(viewYear, viewMonth + 1, 0).getDate();

        const counts = {
            bahagia: 0,
            netral: 0,
            sedih: 0,
            kecewa: 0,
            marah: 0,
            menangis: 0
        };
        let totalLoggedThisMonth = 0;

        let cellsHtml = '';

        // Kotak kosong sebelum tanggal 1
        for (let i = 0; i < firstDayOfWeek; i++) {
            cellsHtml += `<div class="h-14 sm:h-16 rounded-2xl"></div>`;
        }

        // Tanggal 1 s/d akhir bulan
        for (let day = 1; day <= daysInMonth; day++) {
            const dateKey = `${monthPrefix}${pad2(day)}`;
            const entry   = logsMap[dateKey];
            const isToday = (dateKey === todayStr);

            if (entry && entry.mood) {
                const mKey = counts.hasOwnProperty(entry.mood) ? entry.mood : 'bahagia';
                counts[mKey]++;
                totalLoggedThisMonth++;

                const moodLabel = moodLabels[mKey] || mKey;
                const timeInfo  = entry.time ? ` • pukul ${entry.time} WIB` : '';
                const tooltip   = `${day} ${monthNamesId[viewMonth]} ${viewYear}: ${moodLabel}${timeInfo}`;

                cellsHtml += `
                    <button type="button"
                            onclick="${isToday ? 'openMoodModal()' : `showToast('${tooltip}')`}"
                            title="${tooltip}"
                            class="h-14 sm:h-16 rounded-2xl bg-terracotta-50/75 hover:bg-terracotta-100/70 border ${
                                isToday ? 'border-terracotta-400 ring-2 ring-terracotta-500/15' : 'border-terracotta-200/90'
                            } flex flex-col items-center justify-center gap-0.5 transition min-h-0 cursor-pointer">
                        ${getMoodFaceSvg(mKey, 'w-5 h-5 sm:w-6 sm:h-6')}
                        <span class="text-[11px] font-bold text-stone-700 leading-none mt-0.5">${day}</span>
                    </button>
                `;
            } else {
                cellsHtml += `
                    <button type="button"
                            onclick="${isToday ? 'openMoodModal()' : ''}"
                            ${isToday ? 'title="Klik untuk mencatat mood hari ini"' : 'disabled'}
                            class="h-14 sm:h-16 rounded-2xl border border-dashed ${
                                isToday
                                    ? 'border-terracotta-400 bg-ivory-50/80 hover:bg-terracotta-50/50 text-terracotta-600 cursor-pointer'
                                    : 'border-stone-200/90 bg-white/60 text-stone-400 cursor-default'
                            } flex items-center justify-center text-xs font-semibold transition min-h-0">
                        ${day}
                    </button>
                `;
            }
        }

        gridEl.innerHTML = cellsHtml;

        if (subtitleEl) {
            subtitleEl.textContent = `${totalLoggedThisMonth} mood dicatat bulan ini`;
        }

        if (legendEl) {
            legendEl.innerHTML = moodOrder.map(key => {
                const c = counts[key] || 0;
                const countText = c > 0 ? ` (${c})` : '';
                return `
                    <div class="inline-flex items-center gap-1.5 ${c > 0 ? 'text-stone-700 font-bold' : 'text-stone-500 font-medium'}">
                        ${getMoodFaceSvg(key, 'w-4 h-4')}
                        <span>${moodLabels[key]}${countText}</span>
                    </div>
                `;
            }).join('');
        }
    };

    window.changeMoodCalendarMonth = function (delta) {
        viewMonth += delta;
        if (viewMonth < 0) {
            viewMonth = 11;
            viewYear--;
        } else if (viewMonth > 11) {
            viewMonth = 0;
            viewYear++;
        }
        window.renderMoodCalendar();
    };

    window.updateMoodCalendarToday = function (moodKey, timeStr) {
        if (!window.APP_CONFIG) return;
        if (!window.APP_CONFIG.moodLogsMap) {
            window.APP_CONFIG.moodLogsMap = {};
        }
        window.APP_CONFIG.moodLogsMap[todayStr] = {
            mood: moodKey,
            time: timeStr || ''
        };

        // Kembalikan tampilan ke bulan hari ini dan render ulang
        viewYear  = todayParts[0] || viewYear;
        viewMonth = (todayParts[1] ? todayParts[1] - 1 : viewMonth);
        window.renderMoodCalendar();
    };

    // Render pertama kali saat halaman dimuat
    window.renderMoodCalendar();
})();