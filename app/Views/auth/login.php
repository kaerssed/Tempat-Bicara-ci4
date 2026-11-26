<?php // Login and Email OTP password-reset UI. Processing lives in Auth controller. ?>
<!DOCTYPE html>
<html lang="id" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="theme-color" content="#D95D39">
    <title>Masuk - Tempat Bicara</title>
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg?v=2">
    <link rel="shortcut icon" type="image/svg+xml" href="assets/favicon.svg?v=2">
    <link rel="manifest" href="manifest.json">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html, body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF7F2;
            max-width: 100%;
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
        }
        input[type="email"],
        input[type="password"],
        input[type="date"],
        input[type="text"],
        button[type="submit"] {
            min-height: 46px;
        }

        /* Atur posisi naik/turun tampilan HP di sini (minus = naik, plus = turun) */
        @media (max-width: 1023px) {
            .mobile-card-offset {
                transform: translateY(-12px);
            }
        }

        /* Animasi Panel Desktop */
        @keyframes soraHeroFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50%      { transform: translateY(-10px) rotate(1.2deg); }
        }
        .animate-sora-hero {
            animation: soraHeroFloat 4.2s ease-in-out infinite;
            will-change: transform;
        }
        @keyframes pillFloatA {
            0%, 100% { transform: translate(0px, 0px); }
            50%      { transform: translate(3px, -8px); }
        }
        @keyframes pillFloatB {
            0%, 100% { transform: translate(0px, 0px); }
            50%      { transform: translate(-4px, -9px); }
        }
        @keyframes pillFloatCenter {
            0%, 100% { transform: translate(-50%, 0px); }
            50%      { transform: translate(-50%, -7px); }
        }
        @keyframes orbitSpinSlow {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to   { transform: translate(-50%, -50%) rotate(360deg); }
        }
        @keyframes orbitSpinReverse {
            from { transform: translate(-50%, -50%) rotate(360deg); }
            to   { transform: translate(-50%, -50%) rotate(0deg); }
        }

        .float-pill-1 { animation: pillFloatA 4.6s ease-in-out infinite; }
        .float-pill-2 { animation: pillFloatB 5.2s ease-in-out infinite 0.5s; }
        .float-pill-3 { animation: pillFloatA 4.9s ease-in-out infinite 1s; }
        .float-pill-4 { animation: pillFloatB 5.4s ease-in-out infinite 1.4s; }
        .float-pill-5 { animation: pillFloatCenter 4.8s ease-in-out infinite 0.7s; }

        .orbit-ring-outer { animation: orbitSpinSlow 36s linear infinite; }
        .orbit-ring-inner { animation: orbitSpinReverse 26s linear infinite; }
    </style>
</head>
<body class="min-h-[100dvh] flex flex-col justify-center lg:flex-row lg:justify-normal bg-gradient-to-br from-[#FBE9E1] via-[#F7F1E8] to-[#E3EFEA] lg:bg-none lg:bg-[#FAF7F2]">
    <?= $this->include('partials/offline_banner') ?>
    <?= $this->include('partials/pwa_install_prompt') ?>

    <!-- PANEL KIRI (MOBILE: KARTU TERPOTONG PAS | DESKTOP: FULL SPLIT) -->
    <main class="w-full lg:w-1/2 lg:bg-white flex flex-col justify-center px-4 sm:px-10 lg:px-20 py-7 lg:py-9 lg:min-h-screen">
        <div class="w-full max-w-md mx-auto mobile-card-offset">

            <!-- Header Logo Mobile -->
            <div class="lg:hidden flex flex-col items-center text-center mb-5">
                <a href="index.php" class="inline-flex items-center gap-2.5 focus:outline-none">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#D95D39] to-[#2E6F65] flex items-center justify-center text-white shadow-sm">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 4.5c-4.42 0-8 3.25-8 7.25 0 1.77.7 3.4 1.87 4.66L4.75 19.5l3.38-1.13A8.6 8.6 0 0 0 12 19c4.42 0 8-3.25 8-7.25S16.42 4.5 12 4.5z"/>
                            <line x1="9.2" y1="10.75" x2="14.8" y2="10.75"/>
                            <line x1="9.2" y1="13.5" x2="13" y2="13.5"/>
                        </svg>
                    </div>
                    <div class="leading-tight text-left">
                        <span class="block font-extrabold text-lg text-[#D95D39]">Tempat</span>
                        <span class="block font-extrabold text-lg text-[#2E6F65] -mt-1">Bicara</span>
                    </div>
                </a>
                <span class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/85 border border-white text-[11px] font-bold text-stone-600 shadow-2xs">
                    <span>🌿</span>
                    <span>Ruang Cerita & Ketenangan</span>
                </span>
            </div>

            <!-- KARTU FORM -->
            <div class="bg-white rounded-[28px] lg:rounded-none shadow-[0_14px_38px_rgba(28,25,23,0.07)] lg:shadow-none border border-white lg:border-none p-6 sm:p-8 lg:p-0">

                <!-- Header Logo Desktop -->
                <div class="hidden lg:flex items-center justify-between mb-7">
                    <a href="index.php" class="inline-flex items-center gap-3 focus:outline-none group">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#D95D39] to-[#2E6F65] flex items-center justify-center text-white shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 4.5c-4.42 0-8 3.25-8 7.25 0 1.77.7 3.4 1.87 4.66L4.75 19.5l3.38-1.13A8.6 8.6 0 0 0 12 19c4.42 0 8-3.25 8-7.25S16.42 4.5 12 4.5z"/>
                                <line x1="9.2" y1="10.75" x2="14.8" y2="10.75"/>
                                <line x1="9.2" y1="13.5" x2="13" y2="13.5"/>
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-extrabold text-xl text-[#D95D39]">Tempat</span>
                            <span class="block font-extrabold text-xl text-[#2E6F65] -mt-1">Bicara</span>
                        </div>
                    </a>
                </div>

                <div class="text-left mb-5">
                    <h1 class="text-xl sm:text-3xl font-extrabold text-stone-800 tracking-tight">Selamat datang kembali</h1>
                    <p class="text-xs sm:text-sm text-stone-500 mt-1 leading-relaxed">Masukkan detail akunmu untuk melanjutkan ruang ceritamu hari ini.</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div role="alert" class="mb-4 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs font-semibold text-red-700 leading-relaxed">
                        <?= htmlspecialchars((string)$error) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div role="status" class="mb-4 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700 leading-relaxed">
                        <?= htmlspecialchars((string)$success) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="login-form" class="space-y-3.5">
                    <input type="hidden" name="form_type" value="login">

                    <div>
                        <label for="email" class="block text-xs font-bold text-stone-700 mb-1.5">Email</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-4 text-stone-400 pointer-events-none" aria-hidden="true">✉️</span>
                            <input type="email" id="email" name="email" required placeholder="nama@email.com"
                                   value="<?= htmlspecialchars((string)($_POST['email'] ?? '')) ?>"
                                   class="w-full min-w-0 pl-11 pr-4 rounded-2xl border border-stone-200 bg-[#FAF7F2]/60 text-base sm:text-sm text-stone-800 focus:bg-white focus:outline-none focus:border-[#D95D39] focus:ring-4 focus:ring-[#D95D39]/10 transition">
                        </div>
                    </div>

                    <div>
                        <label for="birth_date" class="block text-xs font-bold text-stone-700 mb-1.5">Tanggal Lahir</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-4 text-stone-400 pointer-events-none" aria-hidden="true">🎂</span>
                            <input type="date" id="birth_date" name="birth_date" max="<?= date('Y-m-d') ?>" required
                                   value="<?= htmlspecialchars((string)($_POST['birth_date'] ?? '')) ?>"
                                   class="w-full min-w-0 pl-11 pr-4 rounded-2xl border border-stone-200 bg-[#FAF7F2]/60 text-base sm:text-sm text-stone-800 focus:bg-white focus:outline-none focus:border-[#D95D39] focus:ring-4 focus:ring-[#D95D39]/10 transition">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-stone-700 mb-1.5">Password</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-4 text-stone-400 pointer-events-none" aria-hidden="true">🔒</span>
                            <input type="password" id="password" name="password" required placeholder="••••••••••••"
                                   class="w-full min-w-0 pl-11 pr-12 rounded-2xl border border-stone-200 bg-[#FAF7F2]/60 text-base sm:text-sm text-stone-800 focus:bg-white focus:outline-none focus:border-[#D95D39] focus:ring-4 focus:ring-[#D95D39]/10 transition">
                            <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Tampilkan password"
                                    class="absolute right-3 text-stone-400 hover:text-stone-700 px-2 py-1 min-h-0 text-sm cursor-pointer">
                                👁️
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-0.5">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-stone-600 cursor-pointer select-none">
                            <input type="checkbox" name="remember_me" class="w-4 h-4 rounded border-stone-300 accent-[#D95D39] min-h-0">
                            <span>Ingat Aku</span>
                        </label>
                        <button type="button" onclick="openForgotModal()"
                                class="text-xs font-bold text-[#D95D39] hover:underline min-h-0 cursor-pointer">
                            Lupa Password?
                        </button>
                    </div>

                    <div class="pt-1.5">
                        <button type="submit"
                                class="w-full bg-gradient-to-r from-[#D95D39] to-[#C84E2B] hover:from-[#BE4A29] hover:to-[#A93F21] active:scale-[0.99] text-white font-bold rounded-full text-sm shadow-md shadow-[#D95D39]/25 transition cursor-pointer">
                            Login
                        </button>
                    </div>
                </form>

                <p class="text-center text-xs text-stone-500 mt-4">
                    Tidak punya Akun? <a href="register.php" class="font-bold text-[#D95D39] hover:underline">Registrasi disini</a>
                </p>
            </div>

            <!-- Footer Privasi & Copyright -->
            <footer class="mt-5 lg:mt-7 text-center space-y-1.5">
                <p class="inline-flex items-center justify-center gap-1.5 text-[11px] font-medium text-stone-500">
                    <span>🔒</span>
                    <span>Ruang aman & terjaga privasinya</span>
                </p>
                <p class="text-[11px] text-stone-400">
                    © <?= date('Y') ?> <span class="font-bold text-stone-500">Tempat Bicara</span>. All rights reserved.
                </p>
            </footer>
        </div>
    </main>

    <!-- PANEL KANAN: SHOWCASE INTERAKTIF SORA & FITUR BERTERBANGAN (KHUSUS DESKTOP) -->
    <aside class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-[#FBE9E1] via-[#F7F1E8] to-[#DCEBE8] flex-col items-center justify-center p-8 xl:p-12 relative overflow-hidden select-none" aria-hidden="true">
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[32rem] h-[32rem] bg-white/50 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -right-16 w-72 h-72 bg-[#D95D39]/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -top-16 -left-16 w-72 h-72 bg-[#2E6F65]/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col items-center text-center w-full max-w-xl">
            <div class="relative w-full max-w-[460px] h-[370px] flex items-center justify-center mb-3">
                <div class="orbit-ring-outer absolute top-1/2 left-1/2 w-[320px] h-[320px] rounded-full border border-dashed border-[#D95D39]/25 pointer-events-none">
                    <span class="absolute -top-1.5 left-1/2 -translate-x-1/2 w-3 h-3 rounded-full bg-[#D95D39]/40"></span>
                    <span class="absolute -bottom-1.5 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rounded-full bg-[#2E6F65]/40"></span>
                </div>
                <div class="orbit-ring-inner absolute top-1/2 left-1/2 w-[250px] h-[250px] rounded-full border border-white/75 pointer-events-none"></div>

                <div class="relative w-52 h-52 rounded-full bg-white/85 backdrop-blur-md border-2 border-white shadow-[0_20px_50px_rgba(217,93,57,0.14)] flex items-end justify-center animate-sora-hero">
                    <img src="assets/sora_3d_remove.png"
                         onerror="this.onerror=null;this.src='assets/sora_3d_nyapa.png';"
                         alt="Sora Menyambutmu"
                         class="absolute -bottom-5 w-[112%] max-w-none object-contain drop-shadow-[0_18px_24px_rgba(0,0,0,0.14)] z-10">
                </div>

                <!-- 1. Kiri Atas: Teman Cerita AI -->
                <div class="float-pill-1 absolute top-4 left-1 z-20 flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-white/95 backdrop-blur-md border border-white shadow-[0_10px_25px_rgba(0,0,0,0.06)]">
                    <span class="w-8 h-8 rounded-xl bg-orange-50 text-[#D95D39] flex items-center justify-center text-sm flex-shrink-0">💬</span>
                    <div class="text-left">
                        <p class="text-[11.5px] font-extrabold text-stone-800 leading-tight whitespace-nowrap">Teman Cerita AI</p>
                        <p class="text-[10px] font-semibold text-stone-400 whitespace-nowrap">20 Kuota Gratis/Hari</p>
                    </div>
                </div>

                <!-- 2. Kanan Atas: Skrining PHQ-9 -->
                <div class="float-pill-2 absolute top-4 right-1 z-20 flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-white/95 backdrop-blur-md border border-white shadow-[0_10px_25px_rgba(0,0,0,0.06)]">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-[#2E6F65] flex items-center justify-center text-sm flex-shrink-0">🩺</span>
                    <div class="text-left">
                        <p class="text-[11.5px] font-extrabold text-stone-800 leading-tight whitespace-nowrap">Skrining PHQ-9</p>
                        <p class="text-[10px] font-semibold text-stone-400 whitespace-nowrap">Cek Kondisi Mandiri</p>
                    </div>
                </div>

                <!-- 3. Kiri Bawah: Jurnal Refleksi -->
                <div class="float-pill-3 absolute bottom-14 left-0 z-20 flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-white/95 backdrop-blur-md border border-white shadow-[0_10px_25px_rgba(0,0,0,0.06)]">
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm flex-shrink-0">📖</span>
                    <div class="text-left">
                        <p class="text-[11.5px] font-extrabold text-stone-800 leading-tight whitespace-nowrap">Jurnal Refleksi</p>
                        <p class="text-[10px] font-semibold text-stone-400 whitespace-nowrap">Catatan Aman & Privat</p>
                    </div>
                </div>

                <!-- 4. Kanan Bawah: Mini Game -->
                <div class="float-pill-4 absolute bottom-14 right-0 z-20 flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-white/95 backdrop-blur-md border border-white shadow-[0_10px_25px_rgba(0,0,0,0.06)]">
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm flex-shrink-0">🎮</span>
                    <div class="text-left">
                        <p class="text-[11.5px] font-extrabold text-stone-800 leading-tight whitespace-nowrap">Mini Game</p>
                        <p class="text-[10px] font-semibold text-stone-400 whitespace-nowrap">Pelepas Penat Pikiran</p>
                    </div>
                </div>

                <!-- 5. Paling Bawah Tengah: Jeda Napas & Musik -->
                <div class="float-pill-5 absolute bottom-0 left-1/2 z-20 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/95 backdrop-blur-md border border-white shadow-[0_8px_20px_rgba(0,0,0,0.07)] whitespace-nowrap">
                    <span class="text-xs">🌿</span>
                    <span class="text-[11px] font-extrabold text-stone-700">Jeda Napas 4-4-4 & Musik Relaksasi</span>
                </div>
            </div>

            <div class="space-y-2 pt-3 max-w-md">
                <h2 class="text-2xl xl:text-3xl font-extrabold text-stone-800 tracking-tight leading-snug">
                    Satu Langkah Kecil<br>Setiap Hari.
                </h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed px-4">
                    Ruang aman untuk refleksi mandiri, mengenali perasaan, dan dukungan emosional—semuanya tersimpan pribadi.
                </p>
            </div>
        </div>
    </aside>

    <!-- MODAL ATUR ULANG PASSWORD VIA EMAIL OTP -->
    <div id="forgot-modal"
         onclick="if (event.target === this) closeForgotModal()"
         class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-3xl p-5 sm:p-6 space-y-4 shadow-2xl relative my-auto">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 mb-1">
                        Verifikasi Email
                    </span>
                    <h3 class="font-extrabold text-base sm:text-lg text-stone-800">Atur Ulang Password</h3>
                </div>
                <button type="button" onclick="closeForgotModal()" aria-label="Tutup modal lupa password" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 hover:text-stone-700 font-bold flex items-center justify-center flex-shrink-0 min-h-0 cursor-pointer">✕</button>
            </div>

            <p id="email-modal-subtitle" class="text-xs text-stone-500 leading-relaxed">
                Masukkan alamat email akunmu yang terdaftar untuk menerima kode OTP 6 digit.
            </p>

            <div id="email-modal-alert" class="hidden p-3 rounded-xl text-xs font-semibold leading-relaxed"></div>

            <!-- Langkah 1: Kirim OTP ke Email -->
            <form id="email-otp-form" onsubmit="handleSendEmailOtp(event)" class="space-y-3">
                <input type="email"
                       id="reset-email-input"
                       required
                       placeholder="Email terdaftar (contoh: nama@email.com)..."
                       class="w-full rounded-xl border border-stone-200 px-4 text-base sm:text-sm text-stone-800 focus:outline-none focus:border-[#2E6F65]">
                <button type="submit"
                        id="btn-email-send-otp"
                        class="w-full bg-[#2E6F65] hover:bg-[#23574F] text-white font-bold rounded-full text-xs sm:text-sm transition cursor-pointer">
                    Kirim Kode OTP ke Email
                </button>
            </form>

            <!-- Langkah 2: Verifikasi OTP & Simpan Password Baru -->
            <form id="email-verify-form" onsubmit="handleVerifyEmailReset(event)" class="hidden space-y-3">
                <input type="text"
                       id="reset-otp-input"
                       maxlength="6"
                       inputmode="numeric"
                       required
                       placeholder="Masukkan 6 digit kode OTP..."
                       class="w-full rounded-xl border border-stone-200 px-4 text-base sm:text-sm font-extrabold tracking-widest text-center text-stone-800 focus:outline-none focus:border-[#2E6F65]">
                <input type="password"
                       id="reset-newpass-input"
                       minlength="6"
                       required
                       placeholder="Password baru (min. 6 karakter)..."
                       class="w-full rounded-xl border border-stone-200 px-4 text-base sm:text-sm text-stone-800 focus:outline-none focus:border-[#2E6F65]">
                <button type="submit"
                        id="btn-email-verify-reset"
                        class="w-full bg-[#2E6F65] hover:bg-[#23574F] text-white font-bold rounded-full text-xs sm:text-sm transition cursor-pointer">
                    Simpan Password Baru
                </button>
                <div class="flex items-center justify-between text-xs pt-1">
                    <button type="button" onclick="resetEmailModalToStep1()" class="font-bold text-stone-500 hover:text-stone-800 min-h-0 cursor-pointer">
                        ← Ganti Email
                    </button>
                    <button type="button" onclick="handleSendEmailOtp(event)" class="font-bold text-[#D95D39] hover:underline min-h-0 cursor-pointer">
                        Kirim Ulang OTP
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const RESET_ENDPOINT_URL = <?= json_encode(site_url('login.php')) ?>;

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁️';
            }
        }

        function openForgotModal() {
            resetEmailModalToStep1();
            document.getElementById('forgot-modal').classList.remove('hidden');
        }

        function closeForgotModal() {
            document.getElementById('forgot-modal').classList.add('hidden');
        }

        function resetEmailModalToStep1() {
            document.getElementById('email-otp-form').classList.remove('hidden');
            document.getElementById('email-verify-form').classList.add('hidden');
            document.getElementById('email-modal-subtitle').textContent = 'Masukkan alamat email akunmu yang terdaftar untuk menerima kode OTP 6 digit.';
            const alertBox = document.getElementById('email-modal-alert');
            alertBox.classList.add('hidden');
        }

        function showEmailModalAlert(message, isOk) {
            const alertBox = document.getElementById('email-modal-alert');
            alertBox.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'border', 'border-red-200', 'bg-emerald-50', 'text-emerald-700', 'border-emerald-200');
            alertBox.classList.add('border');
            if (isOk) {
                alertBox.classList.add('bg-emerald-50', 'text-emerald-700', 'border-emerald-200');
            } else {
                alertBox.classList.add('bg-red-50', 'text-red-700', 'border-red-200');
            }
            alertBox.textContent = message;
        }

        async function handleSendEmailOtp(e) {
            if (e) e.preventDefault();
            const emailInput = document.getElementById('reset-email-input');
            const btn        = document.getElementById('btn-email-send-otp');
            const email      = emailInput.value.trim();

            if (!email) {
                showEmailModalAlert('Silakan masukkan alamat email terlebih dahulu.', false);
                return;
            }

            btn.disabled    = true;
            btn.textContent = 'Mengirim Kode OTP...';

            try {
                const formData = new URLSearchParams();
                formData.append('form_type', 'email_reset_ajax');
                formData.append('reset_step', 'send_otp');
                formData.append('email', email);

                const response = await fetch(RESET_ENDPOINT_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: formData.toString()
                });
                const data = await response.json();

                if (!data.ok) {
                    showEmailModalAlert(data.message || 'Gagal mengirim kode OTP.', false);
                } else {
                    document.getElementById('email-otp-form').classList.add('hidden');
                    document.getElementById('email-verify-form').classList.remove('hidden');
                    document.getElementById('email-modal-subtitle').textContent = 'Masukkan kode OTP 6 digit yang dikirim ke ' + email + ' serta password barumu.';
                    showEmailModalAlert(data.message, true);
                }
            } catch (err) {
                showEmailModalAlert('Terjadi kesalahan koneksi saat mengirim OTP.', false);
            } finally {
                btn.disabled    = false;
                btn.textContent = 'Kirim Kode OTP ke Email';
            }
        }

        async function handleVerifyEmailReset(e) {
            e.preventDefault();
            const email   = document.getElementById('reset-email-input').value.trim();
            const otp     = document.getElementById('reset-otp-input').value.trim();
            const newPass = document.getElementById('reset-newpass-input').value;
            const btn     = document.getElementById('btn-email-verify-reset');

            btn.disabled    = true;
            btn.textContent = 'Menyimpan Password...';

            try {
                const formData = new URLSearchParams();
                formData.append('form_type', 'email_reset_ajax');
                formData.append('reset_step', 'verify_reset');
                formData.append('email', email);
                formData.append('otp_code', otp);
                formData.append('new_password', newPass);

                const response = await fetch(RESET_ENDPOINT_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: formData.toString()
                });
                const data = await response.json();

                if (!data.ok) {
                    showEmailModalAlert(data.message || 'Verifikasi OTP gagal.', false);
                } else {
                    showEmailModalAlert(data.message, true);
                    setTimeout(() => {
                        closeForgotModal();
                        document.getElementById('email-otp-form').reset();
                        document.getElementById('email-verify-form').reset();
                    }, 1500);
                }
            } catch (err) {
                showEmailModalAlert('Terjadi kesalahan koneksi saat menyimpan password.', false);
            } finally {
                btn.disabled    = false;
                btn.textContent = 'Simpan Password Baru';
            }
        }
    </script>
</body>
</html>