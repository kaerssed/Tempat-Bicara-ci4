<?php
$missionState = is_array($initialMissionState ?? null) ? $initialMissionState : [];
$missionsList = is_array($missionState['missions'] ?? null) ? $missionState['missions'] : [];
$totalMissions = max(count($missionsList), (int) ($missionState['total_count'] ?? 6));

$claimedCount = isset($missionState['claimed_count'])
    ? (int) $missionState['claimed_count']
    : count(array_filter($missionsList, static fn($m) => !empty($m['is_claimed'])));

$claimableCount = isset($missionState['claimable_count'])
    ? (int) $missionState['claimable_count']
    : count(array_filter($missionsList, static fn($m) => empty($m['is_claimed']) && ((int)($m['progress'] ?? 0) >= (int)($m['target'] ?? 1))));

$missionPct = $totalMissions > 0 ? round(($claimedCount / $totalMissions) * 100) : 0;
?>

<style>
    /* Gerakan ceria maskot Sora Misi (bertumpu di kaki agar natural) */
    @keyframes soraMissionCheer {
        0%, 100% {
            transform: translateY(0) rotate(0deg) scale(1, 1);
        }
        12% {
            transform: translateY(1px) rotate(0deg) scale(1.04, 0.96);
        }
        26% {
            transform: translateY(-6px) rotate(-6deg) scale(0.98, 1.03);
        }
        40% {
            transform: translateY(-4px) rotate(6deg) scale(0.99, 1.02);
        }
        54% {
            transform: translateY(-2px) rotate(-3deg) scale(1, 1);
        }
        68% {
            transform: translateY(0) rotate(0deg) scale(1, 1);
        }
    }

    /* Denyut cahaya lembut di lingkaran belakang maskot */
    @keyframes soraMissionAura {
        0%, 100% {
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.38), 0 0 0 0 rgba(251, 146, 60, 0.45);
        }
        50% {
            box-shadow: 0 6px 16px rgba(234, 88, 12, 0.48), 0 0 0 7px rgba(251, 146, 60, 0);
        }
    }

    #mission-fab-mascot {
        transform-origin: bottom center;
        animation: soraMissionCheer 3s ease-in-out infinite;
        transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        will-change: transform;
    }

    #mission-fab-bg {
        animation: soraMissionAura 3s ease-in-out infinite;
    }

    /* Saat kursor diarahkan ke tombol, Sora menoleh antusias */
    #mission-fab-btn:hover #mission-fab-mascot {
        animation-play-state: paused;
        transform: translateY(-3px) rotate(-5deg) scale(1.1);
    }

    /* Gerakan sapaan halus untuk Sora di dalam header popover */
    @keyframes soraHeaderGreet {
        0%, 100% { transform: rotate(0deg) translateY(0); }
        30%      { transform: rotate(-4deg) translateY(-2px); }
        70%      { transform: rotate(3deg) translateY(-1px); }
    }

    .sora-header-mascot {
        transform-origin: bottom center;
        animation: soraHeaderGreet 3.4s ease-in-out infinite;
    }

    /* Posisi rapi di sudut kanan bawah (aman dari gesture bar HP) */
    #daily-mission-wrapper {
        bottom: calc(1.15rem + env(safe-area-inset-bottom, 0px));
    }
    @media (min-width: 768px) {
        #daily-mission-wrapper {
            bottom: 1.25rem;
        }
    }
</style>

<div id="daily-mission-wrapper" class="fixed right-3.5 sm:right-4 md:right-5 z-40 flex flex-col items-end transition-[bottom] duration-200">
    <div id="daily-mission-popover" role="dialog" aria-label="Misi Harian"
         class="hidden mb-2.5 w-[calc(100vw-1.75rem)] sm:w-[310px] max-w-[340px] bg-white rounded-[22px] shadow-2xl border border-stone-200/80 overflow-hidden animate-modal">
        <div class="mission-header-bg p-3.5 text-white relative overflow-hidden">
            <button type="button" onclick="toggleMissionWidget(false)" aria-label="Tutup Misi Harian"
                    class="absolute top-2.5 right-2.5 w-6 h-6 rounded-full bg-white/20 hover:bg-white/30 text-white font-bold text-xs flex items-center justify-center transition min-h-0 z-20 cursor-pointer">
                ✕
            </button>

            <div class="flex items-center justify-between gap-2 relative z-10 pr-5">
                <div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-100 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V4H7v8zm-3-6h3v3a3 3 0 01-3-3zm16 0h-3v3a3 3 0 003-3z"/>
                        </svg>
                        <h3 class="font-extrabold text-base tracking-tight">Misi Harian</h3>
                    </div>
                    <p class="text-[11px] text-white/95 mt-0.5 leading-snug">Kumpulkan EXP untuk membuka tema baru!</p>
                </div>

                <div class="w-14 h-14 sm:w-16 sm:h-16 md:w-20 md:h-20 flex-shrink-0 relative -mb-3 -mr-1 z-20" aria-hidden="true">
                    <img src="assets/sora_3d_misi.png" alt="Sora Misi" class="sora-header-mascot w-full h-full object-contain drop-shadow-xl">
                </div>
            </div>

            <div class="mt-2.5 flex items-center gap-2 relative z-10">
                <div class="flex-1 h-2 bg-black/20 rounded-full overflow-hidden">
                    <div id="mission-overall-bar"
                         class="h-full bg-white rounded-full transition-all duration-300"
                         style="width: <?= $missionPct ?>%">
                    </div>
                </div>
                <span id="mission-overall-count" class="text-[11px] font-extrabold tracking-wide">
                    <?= $claimedCount ?>/<?= $totalMissions ?>
                </span>
            </div>
        </div>

        <div id="mission-list-container" class="max-h-[min(42vh,235px)] overflow-y-auto divide-y divide-stone-100 bg-white"></div>

        <div class="bg-stone-50 border-t border-stone-100 py-2 px-3 text-center">
            <p class="text-[10px] font-semibold text-stone-400">Reset setiap hari pukul 00:00 WIB</p>
        </div>
    </div>

    <button type="button" id="mission-fab-btn" onclick="toggleMissionWidget()" aria-label="Buka Misi Harian"
            class="relative w-11 h-11 md:w-12 md:h-12 transition-transform cursor-pointer z-40 bg-transparent outline-none border-none flex items-end justify-center">
        <div id="mission-fab-bg" class="absolute top-0 left-0 w-full h-full rounded-full bg-gradient-to-br from-amber-400 via-orange-400 to-terracotta-500 border-2 border-white z-0"></div>
        <img id="mission-fab-mascot" src="assets/sora_3d_misi.png" alt="Misi Sora" class="absolute -bottom-1 w-[122%] max-w-none object-contain z-10 drop-shadow-md select-none">
        <span id="mission-fab-close" class="hidden absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-xs font-extrabold leading-none bg-white rounded-full p-1 shadow-md text-stone-800 z-30">✕</span>
        <span id="mission-fab-badge"
              class="<?= $claimableCount > 0 ? '' : 'hidden' ?> -top-1 -right-1 absolute min-w-[16px] h-[16px] px-1 rounded-full bg-red-500 text-white text-[8px] font-extrabold flex items-center justify-center border-2 border-white shadow-sm z-20">
            <?= $claimableCount ?>
        </span>
    </button>
</div>

<script>
(function () {
    function syncMissionFabOffset() {
        const wrapper   = document.getElementById('daily-mission-wrapper');
        const musicBar  = document.getElementById('bottom-music-bar');
        const mobileNav = document.getElementById('mobile-bottom-nav');
        if (!wrapper) return;

        const isDesktop      = window.innerWidth >= 768;
        const isMusicVisible = musicBar && !musicBar.classList.contains('hidden') && musicBar.offsetHeight > 0;

        if (!isMusicVisible) {
            wrapper.style.bottom = '';
            return;
        }

        const musicHeight = musicBar.offsetHeight;
        if (isDesktop) {
            wrapper.style.bottom = (musicHeight + 14) + 'px';
        } else {
            const hasVisibleNav = mobileNav && !mobileNav.classList.contains('hidden') && mobileNav.offsetHeight > 0;
            const navHeight = hasVisibleNav ? mobileNav.offsetHeight : 0;
            wrapper.style.bottom = (navHeight + musicHeight + 14) + 'px';
        }
    }

    window.addEventListener('DOMContentLoaded', function () {
        syncMissionFabOffset();

        const musicBar = document.getElementById('bottom-music-bar');
        if (musicBar) {
            const mo = new MutationObserver(syncMissionFabOffset);
            mo.observe(musicBar, { attributes: true, attributeFilter: ['class', 'style'] });

            if (typeof ResizeObserver === 'function') {
                const ro = new ResizeObserver(syncMissionFabOffset);
                ro.observe(musicBar);
            }
        }
    });

    window.addEventListener('resize', syncMissionFabOffset);
})();
</script>