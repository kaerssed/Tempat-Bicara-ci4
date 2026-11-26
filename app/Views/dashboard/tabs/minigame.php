<section id="tab-minigame" class="tab-content hidden space-y-5 sm:space-y-6">
    <!-- HERO BANNER SERAGAM DENGAN MASKOT SORA DI KANAN -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-terracotta-50/90 via-ivory-50/95 to-white border border-terracotta-200/70 px-5 py-6 sm:px-9 sm:py-8 shadow-[0_2px_14px_rgba(0,0,0,0.02)]">
        <div class="pointer-events-none absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-terracotta-500/[0.07] blur-2xl"></div>
        <div class="pointer-events-none absolute -left-12 -top-12 w-64 h-64 rounded-full bg-sage-500/[0.05] blur-2xl"></div>

        <div class="relative z-10 flex flex-col-reverse md:flex-row items-center justify-between gap-5 md:gap-8">
            <div class="flex-1 min-w-0 w-full space-y-2.5 text-center md:text-left">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">
                    RUANG RELAKSASI INTERAKTIF
                </span>
                <h1 class="page-title text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                    Mini Game Penenang Pikiran
                </h1>
                <p class="page-subtitle text-xs sm:text-sm text-stone-600 max-w-2xl leading-relaxed">
                    Alihkan sejenak rasa penat dan ketegangan dengan permainan ringan tanpa tekanan skor tinggi.
                </p>

                <!-- PILIHAN MINI GAME (Rapi 3 Kolom di HP) -->
                <div class="pt-2 grid grid-cols-3 sm:flex sm:flex-wrap items-center justify-center md:justify-start gap-2 sm:gap-2.5">
                    <button type="button"
                            id="btn-game-bubble"
                            onclick="switchMiniGame('bubble')"
                            class="w-full sm:w-auto justify-center px-2.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-terracotta-500 text-white shadow-xs transition cursor-pointer truncate">
                        🫧 Gelembung
                    </button>
                    <button type="button"
                            id="btn-game-star"
                            onclick="switchMiniGame('star')"
                            class="w-full sm:w-auto justify-center px-2.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-white border border-stone-200 text-stone-700 hover:border-terracotta-500 hover:text-terracotta-600 transition cursor-pointer truncate">
                        ✨ Bintang
                    </button>
                    <button type="button"
                            id="btn-game-memory"
                            onclick="switchMiniGame('memory')"
                            class="w-full sm:w-auto justify-center px-2.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-white border border-stone-200 text-stone-700 hover:border-terracotta-500 hover:text-terracotta-600 transition cursor-pointer truncate">
                        🃏 Memori
                    </button>
                </div>
            </div>

            <!-- KOLOM KANAN: MASKOT SORA 3D (Tanpa Terpotong Lingkaran) -->
            <div class="flex-shrink-0 flex items-center justify-center relative py-1">
                <div class="relative w-32 h-32 sm:w-44 sm:h-44 flex items-center justify-center">
                    <div aria-hidden="true"
                        class="absolute inset-2 sm:inset-2.5 rounded-full bg-gradient-to-br from-terracotta-100/85 via-amber-50/90 to-white border border-white/90 shadow-inner"></div>
                    <img src="assets/sora_3d_game.png"
                        onerror="this.onerror=null;this.src='assets/sora_3d_game.jpg';"
                        alt="Sora Mini Game Penenang Pikiran"
                        class="relative z-10 w-full h-full object-contain scale-105 animate-float drop-shadow-[0_12px_18px_rgba(217,93,57,0.22)] select-none">
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- GAME 1: GELEMBUNG TENANG (BUBBLE POP RELAKSASI)           -->
    <!-- ========================================================= -->
    <div id="minigame-panel-bubble" class="surface-card bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-8 space-y-5 sm:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-200/70">
            <div class="space-y-1">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">PELEPAS STRES RINGAN</span>
                <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Pecahkan Gelembung Pikiran</h2>
                <p class="section-subtitle text-xs text-stone-500">Sentuh gelembung untuk melepaskan beban pikiran satu per satu dengan efek suara lembut.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-center">
                <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-ivory-50 border border-stone-200/80 text-xs font-extrabold text-stone-700">
                    <span id="bubble-pop-count" class="text-terracotta-500">0</span>
                    <span class="text-stone-400 font-semibold">Pecah</span>
                </div>
                <button type="button"
                        onclick="resetBubbleBoard()"
                        class="px-4 py-1.5 rounded-full border border-stone-200 hover:bg-stone-50 text-xs font-extrabold text-stone-600 transition cursor-pointer">
                    Isi Ulang
                </button>
            </div>
        </div>

        <div id="bubble-affirmation" class="rounded-2xl bg-sage-50/80 border border-sage-200/70 px-4 py-3 text-center text-xs sm:text-sm font-semibold text-sage-800 leading-relaxed">
            Tarik napas pelan, lalu pecahkan gelembung yang paling mengganggu pikiranmu hari ini.
        </div>

        <!-- Grid 3 Kolom di HP agar kata-kata terbaca jelas -->
        <div id="bubble-grid" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2.5 sm:gap-4 max-w-2xl mx-auto py-1"></div>
    </div>

    <!-- ========================================================= -->
    <!-- GAME 2: TANGKAP BINTANG TENANG                            -->
    <!-- ========================================================= -->
    <div id="minigame-panel-star" class="hidden surface-card bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-8 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-200/70">
            <div class="space-y-1">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">FOKUS & KONSENTRASI</span>
                <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Tangkap Bintang Hangat</h2>
                <p class="section-subtitle text-xs text-stone-500">Geser jarimu di layar untuk menggerakkan lentera dan menangkap bintang.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 self-start sm:self-center">
                <span class="px-3.5 py-1.5 rounded-full bg-ivory-50 border border-stone-200/80 text-xs font-extrabold text-stone-700">
                    Skor: <span id="star-score" class="text-terracotta-500">0</span>
                </span>
                <span class="px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200/80 text-xs font-extrabold text-amber-800">
                    Rekor: <span id="star-best">0</span>
                </span>
                <button type="button"
                        id="btn-star-pause"
                        onclick="toggleStarPause()"
                        class="hidden px-3.5 py-1.5 rounded-full bg-stone-100 hover:bg-stone-200/80 border border-stone-200/90 text-xs font-extrabold text-stone-700 transition cursor-pointer">
                    ⏸ Pause
                </button>
            </div>
        </div>

        <div class="relative max-w-xl mx-auto rounded-3xl overflow-hidden border border-stone-200 bg-gradient-to-b from-[#1E293B] via-[#28384E] to-[#334155] shadow-inner">
            <canvas id="star-game-canvas" width="560" height="340" class="w-full h-[270px] sm:h-[340px] block touch-none select-none"></canvas>

            <div id="star-game-overlay" class="absolute inset-0 bg-stone-900/60 backdrop-blur-[2px] flex flex-col items-center justify-center text-center p-5 space-y-3">
                <span id="star-overlay-icon" class="text-3xl">🏮</span>
                <h3 id="star-overlay-title" class="text-base sm:text-lg font-extrabold text-white">Siap Menangkap Bintang?</h3>
                <p id="star-overlay-desc" class="text-xs text-white/85 max-w-xs leading-relaxed">
                    Kumpulkan bintang cahaya (+10 poin) dan hindari awan mendung selama 45 detik.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2 pt-0.5">
                    <button type="button"
                            id="btn-star-primary"
                            onclick="startStarGame()"
                            class="px-6 py-2.5 rounded-full bg-terracotta-500 hover:bg-terracotta-600 text-white text-xs sm:text-sm font-extrabold shadow-md transition cursor-pointer">
                        Mulai Permainan
                    </button>
                    <button type="button"
                            id="btn-star-restart"
                            onclick="startStarGame()"
                            class="hidden px-4 py-2.5 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs sm:text-sm font-extrabold transition cursor-pointer">
                        Mulai Ulang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- GAME 3: KARTU MEMORI MINDFUL                              -->
    <!-- ========================================================= -->
    <div id="minigame-panel-memory" class="hidden surface-card bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-8 space-y-5 sm:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-200/70">
            <div class="space-y-1">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">LATIHAN MINDFULNESS</span>
                <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Cocokkan Kartu Ketenangan</h2>
                <p class="section-subtitle text-xs text-stone-500">Buka dua kartu yang sama untuk melatih fokus pada momen saat ini.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-center">
                <span class="px-3.5 py-1.5 rounded-full bg-ivory-50 border border-stone-200/80 text-xs font-extrabold text-stone-700">
                    Langkah: <span id="memory-moves" class="text-terracotta-500">0</span>
                </span>
                <button type="button"
                        onclick="initMemoryGame()"
                        class="px-4 py-1.5 rounded-full border border-stone-200 hover:bg-stone-50 text-xs font-extrabold text-stone-600 transition cursor-pointer">
                    Acak Ulang
                </button>
            </div>
        </div>

        <div id="memory-grid" class="grid grid-cols-3 sm:grid-cols-4 gap-2.5 sm:gap-3 max-w-lg mx-auto"></div>

        <div id="memory-win-banner" class="hidden rounded-2xl bg-sage-50 border border-sage-200 p-4 text-center space-y-1.5 max-w-lg mx-auto">
            <p class="text-xs sm:text-sm font-extrabold text-sage-800">🎉 Hebat! Semua pasangan kartu berhasil ditemukan.</p>
            <p id="memory-win-sub" class="text-xs text-sage-700"></p>
        </div>
    </div>
</section>

<script>
(function () {
    window.switchMiniGame = function (game) {
        const games = ['bubble', 'star', 'memory'];
        games.forEach(g => {
            const panel = document.getElementById(`minigame-panel-${g}`);
            const btn   = document.getElementById(`btn-game-${g}`);
            const active = (g === game);
            if (panel) panel.classList.toggle('hidden', !active);
            if (btn) {
                btn.className = active
                    ? 'w-full sm:w-auto justify-center px-2.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-terracotta-500 text-white shadow-xs transition cursor-pointer truncate'
                    : 'w-full sm:w-auto justify-center px-2.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-white border border-stone-200 text-stone-700 hover:border-terracotta-500 hover:text-terracotta-600 transition cursor-pointer truncate';
            }
        });

        if (game !== 'star' && typeof pauseStarGame === 'function') {
            pauseStarGame('Permainan otomatis dijeda saat kamu beralih ke permainan lain.');
        }
        if (game === 'memory' && document.getElementById('memory-grid')?.children.length === 0) {
            initMemoryGame();
        }
    };

    let poppedTotal = 0;
    const affirmations = [
        'Kamu tidak harus menyelesaikan semuanya detik ini juga.',
        'Satu tarikan napas dalam sudah cukup untuk memulai ulang.',
        'Perasaan lelah itu wajar, beri dirimu izin beristirahat.',
        'Kamu sudah berjuang sejauh ini, dan itu sangat berarti.',
        'Lepaskan hal-hal yang berada di luar kendalimu hari ini.',
        'Pelan-pelan saja, langkah kecil tetap membawamu maju.'
    ];
    const bubbleWords = [
        'Overthinking', 'Lelah', 'Cemas', 'Tuntutan', 'Ragu', 'Beban',
        'Terburu', 'Khawatir', 'Penat', 'Stres', 'Gelisah', 'Takut'
    ];

    function playSoftPopSound() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            const baseFreq = 420 + Math.random() * 240;
            osc.frequency.setValueAtTime(baseFreq, ctx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(baseFreq * 1.45, ctx.currentTime + 0.14);

            gain.gain.setValueAtTime(0.12, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.16);

            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.17);
        } catch (e) {}
    }

    window.resetBubbleBoard = function () {
        const grid = document.getElementById('bubble-grid');
        if (!grid) return;
        grid.innerHTML = '';

        for (let i = 0; i < 12; i++) {
            const label = bubbleWords[i % bubbleWords.length];
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'aspect-square rounded-full bg-gradient-to-br from-terracotta-100 via-ivory-50 to-sage-100 border-2 border-terracotta-200/80 hover:scale-105 active:scale-90 shadow-xs flex items-center justify-center p-2 text-center text-[11px] sm:text-xs font-extrabold text-stone-700 transition-all duration-200 cursor-pointer select-none leading-tight';
            btn.textContent = label;
            btn.onclick = function () {
                if (btn.dataset.popped === '1') return;
                btn.dataset.popped = '1';
                playSoftPopSound();

                btn.className = 'aspect-square rounded-full bg-stone-100/70 border border-dashed border-stone-300 scale-90 flex items-center justify-center text-base text-sage-600 transition-all duration-200';
                btn.textContent = '✨';

                poppedTotal++;
                const countEl = document.getElementById('bubble-pop-count');
                if (countEl) countEl.textContent = poppedTotal;

                const affEl = document.getElementById('bubble-affirmation');
                if (affEl) {
                    affEl.textContent = affirmations[poppedTotal % affirmations.length];
                }
            };
            grid.appendChild(btn);
        }
    };
    resetBubbleBoard();

    let starAnimId = null;
    let starTimerId = null;
    let starRunning = false;
    let starPaused = false;
    let starScore = 0;
    let starBest = Number(localStorage.getItem('tb_star_best') || 0);
    let starTimeLeft = 45;
    let playerX = 280;
    let fallingItems = [];
    let lastSpawn = 0;

    const bestEl = document.getElementById('star-best');
    if (bestEl) bestEl.textContent = starBest;

    function clearStarTimers() {
        if (starAnimId) cancelAnimationFrame(starAnimId);
        if (starTimerId) clearInterval(starTimerId);
        starAnimId = null;
        starTimerId = null;
    }

    window.stopStarGame = function () {
        starRunning = false;
        starPaused = false;
        clearStarTimers();
        const pauseBtn = document.getElementById('btn-star-pause');
        if (pauseBtn) pauseBtn.classList.add('hidden');
    };

    function runStarLoops() {
        const canvas = document.getElementById('star-game-canvas');
        const overlay = document.getElementById('star-game-overlay');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        clearStarTimers();
        lastSpawn = performance.now();

        starTimerId = setInterval(() => {
            if (!starRunning || starPaused) return;
            starTimeLeft--;
            if (starTimeLeft <= 0) {
                stopStarGame();
                if (starScore > starBest) {
                    starBest = starScore;
                    localStorage.setItem('tb_star_best', String(starBest));
                    document.getElementById('star-best').textContent = starBest;
                }
                const iconEl    = document.getElementById('star-overlay-icon');
                const titleEl   = document.getElementById('star-overlay-title');
                const descEl    = document.getElementById('star-overlay-desc');
                const primaryEl = document.getElementById('btn-star-primary');
                const restartEl = document.getElementById('btn-star-restart');

                if (iconEl) iconEl.textContent = '🏮';
                if (titleEl) titleEl.textContent = `Sesi Selesai! Skor: ${starScore}`;
                if (descEl) descEl.textContent = 'Semoga pikiranmu terasa lebih ringan dan fokus.';
                if (primaryEl) {
                    primaryEl.textContent = 'Main Lagi';
                    primaryEl.onclick = startStarGame;
                }
                if (restartEl) restartEl.classList.add('hidden');
                overlay?.classList.remove('hidden');
            }
        }, 1000);

        function loop(ts) {
            if (!starRunning || starPaused) return;
            if (!Number.isFinite(playerX)) playerX = canvas.width / 2;

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            if (ts - lastSpawn > 650) {
                lastSpawn = ts;
                const isCloud = Math.random() < 0.25;
                fallingItems.push({
                    x: 30 + Math.random() * (canvas.width - 60),
                    y: -20,
                    speed: 2.1 + Math.random() * 1.6,
                    type: isCloud ? 'cloud' : 'star'
                });
            }

            ctx.fillStyle = 'rgba(255,255,255,0.85)';
            ctx.font = 'bold 14px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(`Waktu: ${starTimeLeft}d`, 16, 26);

            ctx.fillStyle = '#F59E0B';
            ctx.beginPath();
            ctx.roundRect(playerX - 34, canvas.height - 42, 68, 22, 11);
            ctx.fill();
            ctx.font = '20px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('🏮', playerX, canvas.height - 24);
            ctx.textAlign = 'left';

            for (let i = fallingItems.length - 1; i >= 0; i--) {
                const it = fallingItems[i];
                it.y += it.speed;

                ctx.font = '22px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(it.type === 'star' ? '⭐' : '☁️', it.x, it.y);
                ctx.textAlign = 'left';

                if (it.y >= canvas.height - 48 && it.y <= canvas.height - 15 && Math.abs(it.x - playerX) <= 42) {
                    if (it.type === 'star') {
                        starScore += 10;
                        playSoftPopSound();
                    } else {
                        starScore = Math.max(0, starScore - 5);
                    }
                    document.getElementById('star-score').textContent = starScore;
                    fallingItems.splice(i, 1);
                    continue;
                }

                if (it.y > canvas.height + 25) {
                    fallingItems.splice(i, 1);
                }
            }

            starAnimId = requestAnimationFrame(loop);
        }

        starAnimId = requestAnimationFrame(loop);
    }

    window.pauseStarGame = function (reason) {
        if (!starRunning || starPaused) return;
        starPaused = true;
        clearStarTimers();

        const pauseBtn  = document.getElementById('btn-star-pause');
        const overlay   = document.getElementById('star-game-overlay');
        const iconEl    = document.getElementById('star-overlay-icon');
        const titleEl   = document.getElementById('star-overlay-title');
        const descEl    = document.getElementById('star-overlay-desc');
        const primaryEl = document.getElementById('btn-star-primary');
        const restartEl = document.getElementById('btn-star-restart');

        if (pauseBtn) pauseBtn.textContent = '▶ Lanjut';
        if (iconEl) iconEl.textContent = '⏸️';
        if (titleEl) titleEl.textContent = 'Permainan Dijeda';
        if (descEl) descEl.textContent = reason || 'Permainan dijeda sementara. Tekan Lanjutkan kapan saja saat kamu siap.';
        if (primaryEl) {
            primaryEl.textContent = 'Lanjutkan';
            primaryEl.onclick = resumeStarGame;
        }
        if (restartEl) restartEl.classList.remove('hidden');
        overlay?.classList.remove('hidden');
    };

    window.resumeStarGame = function () {
        if (!starRunning || !starPaused) return;
        starPaused = false;

        const pauseBtn = document.getElementById('btn-star-pause');
        const overlay  = document.getElementById('star-game-overlay');
        if (pauseBtn) pauseBtn.textContent = '⏸ Pause';
        overlay?.classList.add('hidden');

        runStarLoops();
    };

    window.toggleStarPause = function () {
        if (!starRunning) return;
        if (starPaused) {
            resumeStarGame();
        } else {
            pauseStarGame('Permainan dijeda sementara. Tekan Lanjutkan kapan saja saat kamu siap.');
        }
    };

    window.startStarGame = function () {
        const canvas = document.getElementById('star-game-canvas');
        const overlay = document.getElementById('star-game-overlay');
        const pauseBtn = document.getElementById('btn-star-pause');
        const restartEl = document.getElementById('btn-star-restart');
        if (!canvas) return;

        stopStarGame();
        starScore = 0;
        starTimeLeft = 45;
        fallingItems = [];
        playerX = canvas.width / 2;
        starRunning = true;
        starPaused = false;

        document.getElementById('star-score').textContent = '0';
        if (pauseBtn) {
            pauseBtn.textContent = '⏸ Pause';
            pauseBtn.classList.remove('hidden');
        }
        if (restartEl) restartEl.classList.add('hidden');
        overlay?.classList.add('hidden');

        runStarLoops();
    };

    const starCanvas = document.getElementById('star-game-canvas');
    if (starCanvas) {
        const moveToClientX = (clientX) => {
            if (!starRunning || starPaused) return;
            const rect = starCanvas.getBoundingClientRect();
            if (!rect.width || rect.width <= 0) return;
            const ratio = starCanvas.width / rect.width;
            const x = (clientX - rect.left) * ratio;
            if (!Number.isFinite(x)) return;
            playerX = Math.max(38, Math.min(starCanvas.width - 38, x));
        };
        starCanvas.addEventListener('mousemove', e => moveToClientX(e.clientX));
        starCanvas.addEventListener('touchstart', e => {
            if (e.touches[0]) moveToClientX(e.touches[0].clientX);
        }, { passive: true });
        starCanvas.addEventListener('touchmove', e => {
            if (e.touches[0]) moveToClientX(e.touches[0].clientX);
        }, { passive: true });
    }

    document.addEventListener('keydown', e => {
        const tabEl = document.getElementById('tab-minigame');
        const starPanel = document.getElementById('minigame-panel-star');
        if (!tabEl || tabEl.classList.contains('hidden') || !starPanel || starPanel.classList.contains('hidden')) return;

        if (e.key === 'Escape' || e.key === 'p' || e.key === 'P') {
            if (starRunning) toggleStarPause();
            return;
        }
        if (!starRunning || starPaused || !starCanvas) return;
        if (e.key === 'ArrowLeft')  playerX = Math.max(38, playerX - 28);
        if (e.key === 'ArrowRight') playerX = Math.min(starCanvas.width - 38, playerX + 28);
    });

    // Auto-Pause saat pindah ke menu lain di website maupun mobile
    const minigameTab = document.getElementById('tab-minigame');
    if (minigameTab) {
        const tabObserver = new MutationObserver(() => {
            if (minigameTab.classList.contains('hidden') && starRunning && !starPaused) {
                pauseStarGame('Permainan otomatis dijeda saat kamu berpindah menu.');
            }
        });
        tabObserver.observe(minigameTab, { attributes: true, attributeFilter: ['class'] });
    }

    // Auto-Pause saat keluar / berpindah tab browser atau minimize aplikasi
    document.addEventListener('visibilitychange', () => {
        if (document.hidden && starRunning && !starPaused) {
            pauseStarGame('Permainan otomatis dijeda saat kamu keluar dari halaman.');
        }
    });

    const memoryIcons = ['🌿', '☀️', '🌊', '🦋', '🍵', '🌸'];
    let flippedCards = [];
    let matchedPairs = 0;
    let memoryMoves = 0;
    let lockBoard = false;

    window.initMemoryGame = function () {
        const grid = document.getElementById('memory-grid');
        const winBanner = document.getElementById('memory-win-banner');
        if (!grid) return;

        flippedCards = [];
        matchedPairs = 0;
        memoryMoves = 0;
        lockBoard = false;
        document.getElementById('memory-moves').textContent = '0';
        winBanner?.classList.add('hidden');

        const deck = [...memoryIcons, ...memoryIcons].sort(() => Math.random() - 0.5);
        grid.innerHTML = '';

        deck.forEach(icon => {
            const card = document.createElement('button');
            card.type = 'button';
            card.dataset.icon = icon;
            card.className = 'aspect-square rounded-2xl bg-ivory-50 border-2 border-stone-200 hover:border-terracotta-400 flex items-center justify-center text-2xl sm:text-3xl font-extrabold text-terracotta-500 transition cursor-pointer select-none';
            card.textContent = '?';

            card.onclick = function () {
                if (lockBoard || card.dataset.flipped === '1' || card.dataset.matched === '1') return;

                card.dataset.flipped = '1';
                card.textContent = icon;
                card.className = 'aspect-square rounded-2xl bg-white border-2 border-terracotta-500 flex items-center justify-center text-2xl sm:text-3xl shadow-xs transition select-none';
                flippedCards.push(card);

                if (flippedCards.length === 2) {
                    memoryMoves++;
                    document.getElementById('memory-moves').textContent = memoryMoves;
                    const [c1, c2] = flippedCards;

                    if (c1.dataset.icon === c2.dataset.icon) {
                        c1.dataset.matched = '1';
                        c2.dataset.matched = '1';
                        c1.className = 'aspect-square rounded-2xl bg-sage-50 border-2 border-sage-400 flex items-center justify-center text-2xl sm:text-3xl transition select-none';
                        c2.className = 'aspect-square rounded-2xl bg-sage-50 border-2 border-sage-400 flex items-center justify-center text-2xl sm:text-3xl transition select-none';
                        flippedCards = [];
                        matchedPairs++;
                        playSoftPopSound();

                        if (matchedPairs === memoryIcons.length && winBanner) {
                            document.getElementById('memory-win-sub').textContent = `Selesai dalam ${memoryMoves} langkah.`;
                            winBanner.classList.remove('hidden');
                        }
                    } else {
                        lockBoard = true;
                        setTimeout(() => {
                            [c1, c2].forEach(c => {
                                delete c.dataset.flipped;
                                c.textContent = '?';
                                c.className = 'aspect-square rounded-2xl bg-ivory-50 border-2 border-stone-200 hover:border-terracotta-400 flex items-center justify-center text-2xl sm:text-3xl font-extrabold text-terracotta-500 transition cursor-pointer select-none';
                            });
                            flippedCards = [];
                            lockBoard = false;
                        }, 650);
                    }
                }
            };

            grid.appendChild(card);
        });
    };
    initMemoryGame();
})();
</script>