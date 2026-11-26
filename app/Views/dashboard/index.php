<?php // Dashboard view migrated from the original application. ?>
<!DOCTYPE html>
<html lang="id" class="overflow-x-clip">
<?php require __DIR__ . '/partials/head.php'; ?>

<!-- CSS Global Tipografi, Sidebar & Layering Header -->
<style>
    /* Pengaman Anti-Overflow Mobile tanpa mematikan position: sticky */
    html, body {
        max-width: 100%;
        overflow-x: clip !important;
    }

    html, body, button, input, select, textarea {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Skala Tipografi Seragam Semua Menu */
    .page-kicker {
        display: block;
        font-size: 0.6875rem; /* 11px */
        line-height: 1.4;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.14em;
    }
    @media (min-width: 640px) {
        .page-kicker { font-size: 0.75rem; } /* 12px */
    }

    .page-title {
        font-size: 1.5rem; /* 24px */
        line-height: 1.22;
        font-weight: 800;
        letter-spacing: -0.022em;
    }
    @media (min-width: 640px) {
        .page-title { font-size: 1.75rem; } /* 28px */
    }
    @media (min-width: 768px) {
        .page-title { font-size: 1.875rem; } /* 30px */
    }

    .page-subtitle {
        font-size: 0.8125rem; /* 13px */
        line-height: 1.6;
        font-weight: 400;
    }
    @media (min-width: 640px) {
        .page-subtitle { font-size: 0.875rem; } /* 14px */
    }

    .section-title {
        font-size: 1.125rem; /* 18px */
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -0.015em;
    }
    @media (min-width: 640px) {
        .section-title { font-size: 1.25rem; } /* 20px */
    }

    .section-subtitle {
        font-size: 0.78125rem; /* 12.5px */
        line-height: 1.55;
        font-weight: 400;
    }
    @media (min-width: 640px) {
        .section-subtitle { font-size: 0.8125rem; } /* 13px */
    }

    /* Penyeragaman Ukuran Font Item Navigasi Sidebar */
    aside nav button,
    aside nav a {
        font-size: 0.84375rem !important; /* 13.5px */
        line-height: 1.35 !important;
        letter-spacing: -0.005em;
    }

    /* Cegah elemen badge/tombol di dalam konten beranda menumpuk di atas header */
    #tab-beranda > div,
    #tab-beranda section {
        position: relative;
        z-index: 0;
    }
    #tab-beranda .z-20,
    #tab-beranda .z-30,
    #tab-beranda .z-40 {
        z-index: 10 !important;
    }

    /* Safe-area bawah untuk layar ponsel ber-notch / gesture bar */
    .pb-mobile-safe {
        padding-bottom: calc(2.5rem + env(safe-area-inset-bottom, 0px));
    }
    @media (min-width: 768px) {
        .pb-mobile-safe {
            padding-bottom: 5rem;
        }
    }

    /* Animasi Gerak Melayang Halus untuk Maskot Sora di Beranda & Semua Tab */
    @keyframes soraFloat {
        0%, 100% {
            transform: translateY(0px) rotate(0deg);
        }
        50% {
            transform: translateY(-8px) rotate(1.2deg);
        }
    }

    .animate-float,
    #tab-beranda > div:first-child img:not([class*="w-4"]):not([class*="w-5"]):not([class*="w-6"]) {
        animation: soraFloat 3.2s ease-in-out infinite;
        will-change: transform;
    }
</style>

<body data-theme="<?= htmlspecialchars($activeTheme) ?>" class="min-h-screen pb-mobile-safe overflow-x-clip <?= !$todayMood ? 'overflow-y-hidden' : '' ?>">
    <?= $this->include('partials/offline_banner') ?>
    <?= $this->include('partials/pwa_install_prompt') ?>
    <!-- Sidebar Desktop -->
    <?php require __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0 md:ml-64 lg:ml-72">
        <?php require __DIR__ . '/partials/header.php'; ?>

        <main class="flex-1 max-w-5xl w-full mx-auto px-3.5 sm:px-6 md:px-8 py-4 sm:py-6 space-y-5 sm:space-y-6">
            <?php require __DIR__ . '/tabs/beranda.php'; ?>
            <?php require __DIR__ . '/tabs/chat.php'; ?>
            <?php require __DIR__ . '/tabs/skrining.php'; ?>
            <?php require __DIR__ . '/tabs/jurnal.php'; ?>
            <?php require __DIR__ . '/tabs/musik.php'; ?>
            <?php require __DIR__ . '/tabs/komunitas.php'; ?>
            <?php require __DIR__ . '/tabs/jeda.php'; ?>
            <?php require __DIR__ . '/tabs/minigame.php'; ?>
        </main>
    </div>

    <!-- Komponen Global & Floating -->
    <?php require __DIR__ . '/partials/music_player.php'; ?>
    <?php require __DIR__ . '/partials/mission_widget.php'; ?>
    <?php require __DIR__ . '/partials/modals.php'; ?>
    <?php require __DIR__ . '/partials/level_modal.php'; ?>
    <?php require __DIR__ . '/partials/tutorial_tour.php'; ?>

    <!-- Toast Notifikasi -->
    <div id="toast" role="status" class="hidden fixed top-16 left-3.5 right-3.5 sm:left-auto sm:right-4 sm:max-w-sm z-50 bg-stone-800 text-white text-xs font-semibold px-4 py-3 rounded-xl shadow-lg"></div>

    <!-- Variabel State Awal dari PHP ke JS -->
    <script>
        window.APP_CONFIG = {
            userId: <?= (int)$userId ?>,
            isNewRegistration: <?= json_encode($isNewRegistration) ?>,
            todayDate: <?= json_encode($today) ?>,
            moodLogsMap: <?= json_encode($moodHistoryMap) ?>,
            moodInfoMap: <?= json_encode($moodCatalog) ?>,
            themeCatalog: <?= json_encode($themeCatalog) ?>,
            playlistTracks: <?= json_encode($playlistData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
            articlesList: <?= json_encode($articles, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
            expActivities: <?= json_encode($expActivityLogs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
            userLevel: <?= $userLevel ?>,
            userExp: <?= $userExp ?>,
            activeTheme: <?= json_encode($activeTheme) ?>,
            missionState: <?= json_encode($initialMissionState) ?>
        };
    </script>
    <script src="assets/js/app.js"></script>
    <script src="assets/js/level-modal.js"></script>
    <script src="assets/js/mood-calendar.js"></script>
    <script src="assets/js/music-player.js"></script>
    <script src="assets/js/features.js"></script>
    <script src="assets/js/search.js"></script>
    <script src="assets/js/tutorial.js?v=<?= time() ?>"></script>
</body>
</html>