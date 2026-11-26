<section id="tab-jeda" class="tab-content hidden space-y-5 sm:space-y-6">
    <!-- Probe Warna Tema Aktif (Tersembunyi) -->
    <span id="jeda-theme-probe-primary" class="hidden bg-terracotta-500"></span>
    <span id="jeda-theme-probe-secondary" class="hidden bg-sage-600"></span>

    <!-- HERO BANNER SERAGAM DENGAN MASKOT SORA DI KANAN -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-terracotta-50/90 via-ivory-50/95 to-white border border-terracotta-200/70 px-5 py-6 sm:px-9 sm:py-8 shadow-[0_2px_14px_rgba(0,0,0,0.02)]">
        <div class="pointer-events-none absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-terracotta-500/[0.07] blur-2xl"></div>
        <div class="pointer-events-none absolute -left-12 -top-12 w-64 h-64 rounded-full bg-sage-500/[0.05] blur-2xl"></div>

        <div class="relative z-10 flex flex-col-reverse md:flex-row items-center justify-between gap-5 md:gap-8">
            <div class="flex-1 min-w-0 space-y-2 text-center md:text-left">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">
                    RUANG JEDA & KETENANGAN
                </span>
                <h1 class="page-title text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                    Tarik Napas, Kembali ke Saat Ini
                </h1>
                <p class="page-subtitle text-xs sm:text-sm text-stone-600 max-w-2xl leading-relaxed">
                    Atur ritme napas dan sadari sekitarmu untuk meredakan rasa cemas secara perlahan.
                </p>
            </div>

            <div class="flex-shrink-0 flex items-center justify-center relative py-1">
                <div class="relative w-32 h-32 sm:w-44 sm:h-44 flex items-center justify-center">
                    <div aria-hidden="true"
                        class="absolute inset-2 sm:inset-2.5 rounded-full bg-gradient-to-br from-terracotta-100/85 via-amber-50/90 to-white border border-white/90 shadow-inner"></div>
                    <img src="assets/sora_3d_duduk.png"
                        onerror="this.onerror=null;this.src='assets/sora_3d_duduk.jpg';"
                        alt="Sora Ruang Jeda dan Ketenangan"
                        class="relative z-10 w-full h-full object-contain scale-105 animate-float drop-shadow-[0_12px_18px_rgba(217,93,57,0.22)] select-none">
                </div>
            </div>
        </div>
    </div>

    <!-- TATA LETAK 2 KOLOM SEJAJAR RATA ATAS & BAWAH -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">

        <!-- KOLOM KIRI (5 KOLOM): LINGKARAN KETENANGAN -->
        <div class="lg:col-span-5 surface-card rounded-3xl p-5 sm:p-7 flex flex-col justify-between items-center text-center h-full">
            <div class="w-full space-y-1">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">
                    REGULASI NAPAS 4-4-4
                </span>
                <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">
                    Lingkaran Ketenangan
                </h2>
            </div>

            <div class="my-5 sm:my-6 flex flex-col items-center justify-center w-full">
                <div class="relative w-44 h-44 sm:w-52 sm:h-52 flex items-center justify-center">
                    <div id="breath-halo"
                         class="absolute inset-2 rounded-full bg-terracotta-500/15 transition-transform duration-1000 ease-in-out scale-95 pointer-events-none">
                    </div>

                    <div id="breath-circle"
                         class="relative w-36 h-36 sm:w-44 sm:h-44 rounded-full bg-gradient-to-bl from-terracotta-500 to-sage-600 flex flex-col items-center justify-center px-4 text-white transition-all duration-1000 ease-in-out scale-100 select-none shadow-lg">
                        <span id="breath-main-text" class="text-lg sm:text-2xl font-extrabold tracking-tight leading-tight">
                            Siap?
                        </span>
                        <span id="breath-sub-text" class="hidden text-[11px] font-bold uppercase tracking-wider text-white/85 mt-1">
                            4 detik
                        </span>
                    </div>
                </div>

                <!-- 4 Bulatan Hitung Mundur -->
                <div class="flex items-center justify-center gap-2.5 mt-5 sm:mt-6" aria-label="Hitung mundur detik">
                    <span id="breath-dot-4" class="w-8 h-8 rounded-full bg-ivory-50 border border-stone-200/60 text-stone-400 text-xs font-extrabold flex items-center justify-center transition-all duration-300">4</span>
                    <span id="breath-dot-3" class="w-8 h-8 rounded-full bg-ivory-50 border border-stone-200/60 text-stone-400 text-xs font-extrabold flex items-center justify-center transition-all duration-300">3</span>
                    <span id="breath-dot-2" class="w-8 h-8 rounded-full bg-ivory-50 border border-stone-200/60 text-stone-400 text-xs font-extrabold flex items-center justify-center transition-all duration-300">2</span>
                    <span id="breath-dot-1" class="w-8 h-8 rounded-full bg-ivory-50 border border-stone-200/60 text-stone-400 text-xs font-extrabold flex items-center justify-center transition-all duration-300">1</span>
                </div>

                <p id="breath-caption" class="section-subtitle text-xs text-stone-500 max-w-[270px] mt-4 sm:mt-5 leading-relaxed">
                    Ikuti irama lingkaran untuk menurunkan detak jantung saat tegang.
                </p>

                <div class="mt-5 w-full sm:w-auto flex items-center justify-center">
                    <button type="button"
                            id="btn-breath-start"
                            onclick="toggleCalmBreathing()"
                            class="w-full sm:w-auto bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white font-bold text-xs sm:text-sm px-7 py-3.5 rounded-full shadow-sm transition cursor-pointer">
                        Mulai Latihan Napas
                    </button>
                </div>
            </div>

            <div id="breath-status-footer" class="w-full rounded-2xl bg-ivory-50/90 border border-stone-200/70 px-4 py-3.5 text-left space-y-1">
                <div class="flex items-center justify-between gap-2">
                    <span id="breath-footer-badge" class="text-[10px] font-extrabold uppercase tracking-wider text-sage-600">
                        POLA 4-4-4 + COOLDOWN 4 DETIK
                    </span>
                    <span id="breath-cycle-counter" class="text-[11px] font-extrabold text-stone-600 flex-shrink-0">
                        0 Siklus
                    </span>
                </div>
                <p id="breath-footer-note" class="text-xs text-stone-500 leading-relaxed">
                    Tarik 4d → Tahan 4d → Hembus 4d, lalu jeda <strong class="text-stone-700">Cooldown 4d</strong> agar napas tetap nyaman.
                </p>
            </div>
        </div>

        <!-- KOLOM KANAN (7 KOLOM): GROUNDING 5-4-3-2-1 -->
        <div class="lg:col-span-7 surface-card rounded-3xl p-5 sm:p-7 flex flex-col justify-between space-y-5 h-full">
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">
                            TEKNIK ANTI-CEMAS HARI INI
                        </span>
                        <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">
                            Grounding 5-4-3-2-1
                        </h2>
                        <p class="section-subtitle text-xs text-stone-500">
                            Centang perlahan setiap langkah untuk mengembalikan fokus ke saat ini:
                        </p>
                    </div>

                    <div class="self-start inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-ivory-50 border border-stone-200/80 text-xs font-extrabold text-stone-700 flex-shrink-0">
                        <span id="grounding-count-badge" class="text-terracotta-500">0/5</span>
                        <span class="text-stone-400 font-semibold">Langkah</span>
                    </div>
                </div>

                <!-- Daftar 5 Langkah Grounding -->
                <div id="grounding-checklist" class="space-y-2.5">
                    <label class="grounding-item group flex items-start gap-3 p-3.5 rounded-2xl bg-ivory-50/80 hover:bg-terracotta-50/40 border border-stone-200/70 transition cursor-pointer select-none">
                        <input type="checkbox" onchange="updateGroundingStatus()" data-sense="Indra Penglihatan" data-unchecked-meaning="Matamu masih mencari titik fokus yang stabil. Coba amati warna atau bentuk 5 benda terdekat tanpa terburu-buru." class="grounding-checkbox mt-0.5 w-5 h-5 rounded-md border-stone-300 text-terracotta-500 focus:ring-terracotta-500 cursor-pointer flex-shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-1.5">
                                <span class="grounding-title text-xs sm:text-sm font-bold text-stone-800 transition">5 benda yang bisa kamu lihat di sekitarmu</span>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white border border-stone-200/80 text-stone-500">Penglihatan</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-1 leading-relaxed">Memutus pikiran yang berputar dengan mengarahkan mata pada objek nyata di ruangan.</p>
                        </div>
                    </label>

                    <label class="grounding-item group flex items-start gap-3 p-3.5 rounded-2xl bg-ivory-50/80 hover:bg-terracotta-50/40 border border-stone-200/70 transition cursor-pointer select-none">
                        <input type="checkbox" onchange="updateGroundingStatus()" data-sense="Indra Peraba" data-unchecked-meaning="Tubuhmu masih butuh sinyal aman secara fisik. Sentuh tekstur pakaian, meja, atau telapak tanganmu sendiri." class="grounding-checkbox mt-0.5 w-5 h-5 rounded-md border-stone-300 text-terracotta-500 focus:ring-terracotta-500 cursor-pointer flex-shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-1.5">
                                <span class="grounding-title text-xs sm:text-sm font-bold text-stone-800 transition">4 permukaan yang bisa kamu sentuh</span>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white border border-stone-200/80 text-stone-500">Sentuhan</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-1 leading-relaxed">Mengingatkan tubuh bahwa kamu sedang berpijak dan berada di tempat yang aman.</p>
                        </div>
                    </label>

                    <label class="grounding-item group flex items-start gap-3 p-3.5 rounded-2xl bg-ivory-50/80 hover:bg-terracotta-50/40 border border-stone-200/70 transition cursor-pointer select-none">
                        <input type="checkbox" onchange="updateGroundingStatus()" data-sense="Indra Pendengaran" data-unchecked-meaning="Perhatianmu masih terfokus pada suara batin di kepala. Dengarkan suara kecil di sekitar seperti kipas, napas, atau langkah kaki." class="grounding-checkbox mt-0.5 w-5 h-5 rounded-md border-stone-300 text-terracotta-500 focus:ring-terracotta-500 cursor-pointer flex-shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-1.5">
                                <span class="grounding-title text-xs sm:text-sm font-bold text-stone-800 transition">3 suara yang bisa kamu dengar pelan</span>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white border border-stone-200/80 text-stone-500">Pendengaran</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-1 leading-relaxed">Menurunkan ketegangan saraf dengan menyimak suara lingkungan secara perlahan.</p>
                        </div>
                    </label>

                    <label class="grounding-item group flex items-start gap-3 p-3.5 rounded-2xl bg-ivory-50/80 hover:bg-terracotta-50/40 border border-stone-200/70 transition cursor-pointer select-none">
                        <input type="checkbox" onchange="updateGroundingStatus()" data-sense="Indra Penciuman" data-unchecked-meaning="Indra penciuman memang butuh napas yang lebih dalam dan tenang. Tidak masalah jika di ruangan tidak banyak aroma—cukup sadari udara yang kamu hirup." class="grounding-checkbox mt-0.5 w-5 h-5 rounded-md border-stone-300 text-terracotta-500 focus:ring-terracotta-500 cursor-pointer flex-shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-1.5">
                                <span class="grounding-title text-xs sm:text-sm font-bold text-stone-800 transition">2 aroma yang bisa kamu hirup</span>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white border border-stone-200/80 text-stone-500">Penciuman</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-1 leading-relaxed">Membantu ritme napas melambat sekaligus mengaktifkan pusat ketenangan otak.</p>
                        </div>
                    </label>

                    <label class="grounding-item group flex items-start gap-3 p-3.5 rounded-2xl bg-ivory-50/80 hover:bg-terracotta-50/40 border border-stone-200/70 transition cursor-pointer select-none">
                        <input type="checkbox" onchange="updateGroundingStatus()" data-sense="Refleksi Hati" data-unchecked-meaning="Wajar jika hati masih butuh ruang untuk tenang sebelum menemukan rasa syukur. Tidak perlu dipaksa—bertahan sampai detik ini saja sudah cukup berarti." class="grounding-checkbox mt-0.5 w-5 h-5 rounded-md border-stone-300 text-terracotta-500 focus:ring-terracotta-500 cursor-pointer flex-shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-1.5">
                                <span class="grounding-title text-xs sm:text-sm font-bold text-stone-800 transition">1 hal kecil yang kamu syukuri detik ini</span>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white border border-stone-200/80 text-stone-500">Refleksi Hati</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-1 leading-relaxed">Mengunci rasa aman dengan mengapresiasi satu hal sederhana yang masih bertahan bersamamu.</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- PANEL MAKNA & INTERPRETASI CENTANG -->
            <div id="grounding-feedback-box" class="rounded-2xl bg-terracotta-50/70 border border-terracotta-100 p-4 space-y-1.5 transition-all">
                <div class="flex items-center justify-between gap-2">
                    <span id="grounding-feedback-badge" class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">
                        MAKNA PROGRES • BELUM DIMULAI (0/5)
                    </span>
                    <button type="button" id="grounding-reset-btn" onclick="resetGroundingChecklist()" class="hidden text-[11px] font-bold text-stone-500 hover:text-terracotta-600 underline min-h-0 flex-shrink-0 cursor-pointer">
                        Ulangi Centang
                    </button>
                </div>
                <h3 id="grounding-feedback-title" class="text-xs sm:text-sm font-extrabold text-stone-800">
                    Mulai dari satu langkah yang paling mudah bagimu
                </h3>
                <p id="grounding-feedback-desc" class="text-xs text-stone-600 leading-relaxed">
                    Belum ada langkah yang tercentang berarti perhatianmu masih banyak tertahan di dalam pikiran. Centang satu per satu tanpa terburu-buru—setiap centang menandakan satu jalur indramu kembali terhubung dengan kenyataan saat ini.
                </p>
                <div id="grounding-unchecked-note" class="hidden pt-1.5 border-t border-stone-200/70 text-xs text-stone-600 leading-relaxed"></div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    let isRunning       = false;
    let timerId         = null;
    let stage           = 'idle';
    let secondsLeft     = 0;
    let completedCycles = 0;

    function parseRgb(rgbStr) {
        const match = String(rgbStr || '').match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
        if (!match) return null;
        return { r: parseInt(match[1], 10), g: parseInt(match[2], 10), b: parseInt(match[3], 10) };
    }

    function darkenRgb(rgb, factor) {
        return {
            r: Math.max(0, Math.round(rgb.r * factor)),
            g: Math.max(0, Math.round(rgb.g * factor)),
            b: Math.max(0, Math.round(rgb.b * factor))
        };
    }

    function syncBreathingCircleTheme() {
        const circle   = document.getElementById('breath-circle');
        const halo     = document.getElementById('breath-halo');
        const probePri = document.getElementById('jeda-theme-probe-primary');
        const probeSec = document.getElementById('jeda-theme-probe-secondary');
        if (!circle || !probePri) return;

        const pri = parseRgb(window.getComputedStyle(probePri).backgroundColor) || { r: 217, g: 93, b: 57 };
        let sec   = probeSec ? parseRgb(window.getComputedStyle(probeSec).backgroundColor) : null;

        if (!sec || (sec.r === 0 && sec.g === 0 && sec.b === 0) || (sec.r === pri.r && sec.g === pri.g && sec.b === pri.b)) {
            sec = darkenRgb(pri, 0.62);
        }

        const mid = {
            r: Math.round((pri.r + sec.r) / 2),
            g: Math.round((pri.g + sec.g) / 2),
            b: Math.round((pri.b + sec.b) / 2)
        };

        circle.style.background = `linear-gradient(225deg, rgb(${pri.r}, ${pri.g}, ${pri.b}) 0%, rgb(${mid.r}, ${mid.g}, ${mid.b}) 52%, rgb(${sec.r}, ${sec.g}, ${sec.b}) 100%)`;
        circle.style.boxShadow = `0 14px 30px -8px rgba(${pri.r}, ${pri.g}, ${pri.b}, 0.34)`;
        if (halo) halo.style.backgroundColor = `rgba(${pri.r}, ${pri.g}, ${pri.b}, 0.14)`;
    }

    function updateDots(activeNumber, tone) {
        [4, 3, 2, 1].forEach(num => {
            const el = document.getElementById('breath-dot-' + num);
            if (!el) return;
            el.className = 'w-8 h-8 rounded-full text-xs font-extrabold flex items-center justify-center transition-all duration-300';
            if (activeNumber === num) {
                if (tone === 'primary') el.classList.add('bg-terracotta-500', 'text-white', 'scale-110', 'shadow-sm');
                else if (tone === 'amber') el.classList.add('bg-amber-500', 'text-white', 'scale-110', 'shadow-sm');
                else if (tone === 'secondary') el.classList.add('bg-sage-600', 'text-white', 'scale-110', 'shadow-sm');
                else if (tone === 'cooldown') el.classList.add('bg-stone-700', 'text-white', 'scale-110', 'shadow-sm');
            } else {
                el.classList.add('bg-ivory-50', 'border', 'border-stone-200/60', 'text-stone-400');
            }
        });
    }

    function renderBreathingUI() {
        const circle   = document.getElementById('breath-circle');
        const halo     = document.getElementById('breath-halo');
        const mainText = document.getElementById('breath-main-text');
        const subText  = document.getElementById('breath-sub-text');
        const caption  = document.getElementById('breath-caption');
        const cycleEl  = document.getElementById('breath-cycle-counter');
        const badgeEl  = document.getElementById('breath-footer-badge');
        const noteEl   = document.getElementById('breath-footer-note');

        if (!circle || !mainText) return;
        if (cycleEl) cycleEl.textContent = completedCycles + ' Siklus';

        if (stage === 'idle') {
            circle.style.transform = 'scale(1)';
            if (halo) halo.style.transform = 'scale(0.95)';
            mainText.textContent = 'Siap?';
            if (subText) subText.classList.add('hidden');
            if (caption) caption.textContent = 'Ikuti irama lingkaran untuk menurunkan detak jantung saat tegang.';
            if (badgeEl) badgeEl.textContent = 'POLA 4-4-4 + COOLDOWN 4 DETIK';
            if (noteEl)  noteEl.innerHTML = 'Tarik 4d → Tahan 4d → Hembus 4d, lalu jeda <strong class="text-stone-700">Cooldown 4d</strong> agar napas tetap nyaman.';
            updateDots(null, null);
            return;
        }

        if (subText) subText.classList.remove('hidden');

        if (stage === 'prep') {
            circle.style.transform = 'scale(0.96)';
            if (halo) halo.style.transform = 'scale(0.96)';
            mainText.textContent = 'Bersiap...';
            if (subText) subText.textContent = 'Mulai dalam ' + secondsLeft + 'd';
            if (caption) caption.textContent = 'Rilekskan bahu dan lepaskan ketegangan rahang sebelum menarik napas.';
            if (badgeEl) badgeEl.textContent = 'PERSIAPAN • HITUNG MUNDUR';
            updateDots(secondsLeft, 'cooldown');
        } else if (stage === 'inhale') {
            circle.style.transform = 'scale(1.14)';
            if (halo) halo.style.transform = 'scale(1.22)';
            mainText.textContent = 'Tarik Napas';
            if (subText) subText.textContent = secondsLeft + ' detik';
            if (caption) caption.textContent = 'Tarik napas pelan melalui hidung hingga perut mengembang.';
            if (badgeEl) badgeEl.textContent = 'FASE 1/4 • TARIK NAPAS (4 DETIK)';
            updateDots(secondsLeft, 'primary');
        } else if (stage === 'hold') {
            circle.style.transform = 'scale(1.14)';
            if (halo) halo.style.transform = 'scale(1.22)';
            mainText.textContent = 'Tahan';
            if (subText) subText.textContent = secondsLeft + ' detik';
            if (caption) caption.textContent = 'Tahan lembut tanpa mengunci tenggorokan, biarkan tubuh tenang.';
            if (badgeEl) badgeEl.textContent = 'FASE 2/4 • TAHAN NAPAS (4 DETIK)';
            updateDots(secondsLeft, 'amber');
        } else if (stage === 'exhale') {
            circle.style.transform = 'scale(0.92)';
            if (halo) halo.style.transform = 'scale(0.95)';
            mainText.textContent = 'Hembuskan';
            if (subText) subText.textContent = secondsLeft + ' detik';
            if (caption) caption.textContent = 'Hembuskan perlahan lewat mulut dan lepaskan rasa tegang.';
            if (badgeEl) badgeEl.textContent = 'FASE 3/4 • HEMBUSKAN (4 DETIK)';
            updateDots(secondsLeft, 'secondary');
        } else if (stage === 'cooldown') {
            circle.style.transform = 'scale(1)';
            if (halo) halo.style.transform = 'scale(1.02)';
            mainText.textContent = 'Cooldown';
            if (subText) subText.textContent = 'Jeda ' + secondsLeft + ' detik';
            if (caption) caption.textContent = 'Istirahat sejenak dengan napas alami sebelum siklus berikutnya.';
            if (badgeEl) badgeEl.textContent = 'FASE 4/4 • COOLDOWN PEMULIHAN';
            if (noteEl)  noteEl.innerHTML = '<strong class="text-stone-700">Cooldown aktif (' + secondsLeft + 'd):</strong> memberi jeda bagi paru-paru agar tidak pusing.';
            updateDots(secondsLeft, 'cooldown');
        }
    }

    function stepTimer() {
        secondsLeft--;
        if (secondsLeft <= 0) {
            if (stage === 'prep') { stage = 'inhale'; secondsLeft = 4; }
            else if (stage === 'inhale') { stage = 'hold'; secondsLeft = 4; }
            else if (stage === 'hold') { stage = 'exhale'; secondsLeft = 4; }
            else if (stage === 'exhale') { completedCycles++; stage = 'cooldown'; secondsLeft = 4; }
            else if (stage === 'cooldown') { stage = 'inhale'; secondsLeft = 4; }
        }
        renderBreathingUI();
    }

    window.toggleCalmBreathing = function () {
        const btn = document.getElementById('btn-breath-start');
        if (isRunning) {
            clearInterval(timerId);
            isRunning = false;
            if (btn) {
                btn.disabled = true;
                btn.classList.remove('bg-terracotta-500', 'hover:bg-terracotta-600', 'bg-stone-700', 'hover:bg-stone-800');
                btn.classList.add('bg-stone-400', 'cursor-not-allowed');
            }
            let restSec = 3;
            stage = 'cooldown';
            secondsLeft = restSec;
            renderBreathingUI();
            if (btn) btn.textContent = 'Cooldown (' + restSec + 'd)...';

            const stopCooldown = setInterval(() => {
                restSec--;
                if (restSec > 0) {
                    secondsLeft = restSec;
                    renderBreathingUI();
                    if (btn) btn.textContent = 'Cooldown (' + restSec + 'd)...';
                } else {
                    clearInterval(stopCooldown);
                    stage = 'idle';
                    secondsLeft = 0;
                    renderBreathingUI();
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = 'Mulai Latihan Napas';
                        btn.classList.remove('bg-stone-400', 'cursor-not-allowed');
                        btn.classList.add('bg-terracotta-500', 'hover:bg-terracotta-600');
                    }
                }
            }, 1000);
            return;
        }

        isRunning = true;
        stage = 'prep';
        secondsLeft = 3;
        if (btn) {
            btn.textContent = 'Hentikan Latihan';
            btn.classList.remove('bg-terracotta-500', 'hover:bg-terracotta-600');
            btn.classList.add('bg-stone-700', 'hover:bg-stone-800');
        }
        renderBreathingUI();
        timerId = setInterval(stepTimer, 1000);
    };

    function initThemeSync() {
        syncBreathingCircleTheme();
        if (document.body) {
            new MutationObserver(syncBreathingCircleTheme).observe(document.body, {
                attributes: true,
                attributeFilter: ['data-theme', 'class']
            });
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initThemeSync);
    else initThemeSync();
})();

function updateGroundingStatus() {
    const checkboxes = Array.from(document.querySelectorAll('.grounding-checkbox'));
    if (!checkboxes.length) return;
    const checked = checkboxes.filter(cb => cb.checked);
    const unchecked = checkboxes.filter(cb => !cb.checked);
    const total = checkboxes.length;
    const count = checked.length;

    checkboxes.forEach(cb => {
        const card = cb.closest('.grounding-item');
        const title = card ? card.querySelector('.grounding-title') : null;
        if (!card) return;
        if (cb.checked) {
            card.classList.remove('bg-ivory-50/80', 'border-stone-200/70');
            card.classList.add('bg-sage-50/75', 'border-sage-200');
            if (title) title.classList.add('text-sage-800');
        } else {
            card.classList.add('bg-ivory-50/80', 'border-stone-200/70');
            card.classList.remove('bg-sage-50/75', 'border-sage-200');
            if (title) title.classList.remove('text-sage-800');
        }
    });

    const countBadge    = document.getElementById('grounding-count-badge');
    const feedbackBox   = document.getElementById('grounding-feedback-box');
    const feedbackBadge = document.getElementById('grounding-feedback-badge');
    const feedbackTitle = document.getElementById('grounding-feedback-title');
    const feedbackDesc  = document.getElementById('grounding-feedback-desc');
    const uncheckedNote = document.getElementById('grounding-unchecked-note');
    const resetBtn      = document.getElementById('grounding-reset-btn');

    if (countBadge) countBadge.textContent = count + '/' + total;
    if (resetBtn)   resetBtn.classList.toggle('hidden', count === 0);

    if (feedbackBox) {
        feedbackBox.classList.remove('bg-terracotta-50/70', 'border-terracotta-100', 'bg-amber-50/75', 'border-amber-200/80', 'bg-sage-50/85', 'border-sage-200');
        if (count === 5) feedbackBox.classList.add('bg-sage-50/85', 'border-sage-200');
        else if (count >= 3) feedbackBox.classList.add('bg-amber-50/75', 'border-amber-200/80');
        else feedbackBox.classList.add('bg-terracotta-50/70', 'border-terracotta-100');
    }

    const interpretations = {
        0: { badge: 'MAKNA PROGRES • BELUM DIMULAI (0/5)', title: 'Mulai dari satu langkah yang paling mudah bagimu', desc: 'Belum ada langkah yang tercentang berarti perhatianmu masih banyak tertahan di dalam pikiran. Centang satu per satu tanpa terburu-buru—setiap centang menandakan satu jalur indramu kembali terhubung dengan kenyataan saat ini.' },
        1: { badge: 'MAKNA PROGRES • LANGKAH AWAL (1/5)', title: '1 tercentang: Rem pertama kecemasan sudah aktif', desc: 'Kamu baru saja membuka satu pintu kesadaran untuk keluar dari pikiran yang berputar. Empat langkah yang belum tercentang berarti otakmu masih butuh waktu bertahap untuk benar-benar rileks.' },
        2: { badge: 'MAKNA PROGRES • MULAI TERHUBUNG (2/5)', title: '2 tercentang: Tubuhmu mulai mengenali ruang aman', desc: 'Dua indra sudah aktif membantu menurunkan sinyal panik. Tiga langkah yang tersisa adalah ruang jeda lanjutan—ambil satu napas pelan sebelum melanjutkan.' },
        3: { badge: 'MAKNA PROGRES • SETENGAH PERJALANAN (3/5)', title: '3 tercentang: Fokusmu sudah lebih dari separuh kembali', desc: 'Tiga jalur indra sudah selaras dengan lingkungan sekitar, menandakan gelombang cemas mulai mereda. Dua langkah yang belum tercentang tinggal menyempurnakan ketenanganmu.' },
        4: { badge: 'MAKNA PROGRES • HAMPIR UTUH (4/5 TERCENTANG • 1 TERSISA)', title: '4 tercentang & 1 belum: Kamu sudah kembali berpijak', desc: 'Empat centang berarti sebagian besar indramu sudah berhasil menarikmu keluar dari rasa cemas dan kembali ke saat ini. Satu langkah yang belum tercentang bukan tanda gagal—melainkan bagian yang memang masih butuh waktu lebih tenang untuk dirasakan.' },
        5: { badge: 'MAKNA PROGRES • HADIR UTUH (5/5 TERPENUHI)', title: '5 tercentang: Pikiran, tubuh, dan hatimu sudah selaras', desc: 'Semua indra dan rasa syukurmu telah terhubung penuh dengan detik ini. Sistem sarafmu sudah menerima sinyal bahwa kamu aman di tempat ini sekarang.' }
    };

    const state = interpretations[count] || interpretations[0];
    if (feedbackBadge) feedbackBadge.textContent = state.badge;
    if (feedbackTitle) feedbackTitle.textContent = state.title;
    if (feedbackDesc)  feedbackDesc.textContent  = state.desc;

    if (uncheckedNote) {
        if (count > 0 && count < total) {
            uncheckedNote.classList.remove('hidden');
            if (unchecked.length === 1) {
                const rem = unchecked[0];
                uncheckedNote.innerHTML = '<span class="font-extrabold text-stone-800">Arti 1 yang belum tercentang (' + rem.dataset.sense + '):</span> ' + rem.dataset.uncheckedMeaning;
            } else {
                const names = unchecked.map(el => el.dataset.sense).join(', ');
                uncheckedNote.innerHTML = '<span class="font-extrabold text-stone-800">Tersisa ' + unchecked.length + ' bagian belum tercentang (' + names + '):</span> bagian ini menandakan area fokus yang masih bisa kamu selaraskan pelan-pelan.';
            }
        } else {
            uncheckedNote.classList.add('hidden');
            uncheckedNote.innerHTML = '';
        }
    }
}

function resetGroundingChecklist() {
    document.querySelectorAll('.grounding-checkbox').forEach(cb => { cb.checked = false; });
    updateGroundingStatus();
}
</script>