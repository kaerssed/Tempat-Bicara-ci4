<?php // Mood and sleep check-in UI. Processing lives in Home controller. ?>
<!DOCTYPE html>
<html lang="id">
<head
<?= $this->include('partials/offline_banner') ?>>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#D95D39">
    <title>Check-in Mood Hari Ini - Tempat Bicara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF7F2;
            color: #1E293B;
            -webkit-tap-highlight-color: transparent;
        }
        .checkin-card {
            background: #FFFFFF;
            border: 1px solid #ECE6DD;
            box-shadow: 0 12px 32px -8px rgba(30, 41, 59, 0.07);
        }
        input, select, button { min-height: 48px; }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6">

    <main class="w-full max-w-lg space-y-5">
        <!-- Header Sapaan -->
        <div class="text-center space-y-1.5">
            <div class="inline-flex items-center gap-2 bg-white border border-stone-200/80 px-3.5 py-1.5 rounded-full shadow-2xs mb-1">
                <span class="w-6 h-6 rounded-lg bg-gradient-to-br from-[#D95D39] to-[#2E6F65] text-white font-extrabold text-[11px] flex items-center justify-center">TB</span>
                <span class="text-xs font-extrabold text-stone-700">Tempat Bicara</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-800 tracking-tight">
                Halo, <span class="text-[#D95D39]"><?= htmlspecialchars($user['nama']) ?>!</span>
            </h1>
            <p class="text-xs sm:text-sm text-stone-500">
                Bagaimana kondisi mood-mu hari ini sebelum masuk ke beranda?
            </p>
        </div>

        <!-- Kartu Check-in Mood & Tidur -->
        <form method="POST" class="checkin-card rounded-3xl p-6 sm:p-7 space-y-5">
            <input type="hidden" name="mood_type" id="mood_type_input" value="senang">

            <!-- Judul Kartu & Badge EXP -->
            <div class="flex items-center justify-between">
                <h2 class="font-extrabold text-base sm:text-lg text-stone-800 flex items-center gap-2">
                    <span>💗</span> Check-in Mood & Tidur
                </h2>
                <span class="text-xs sm:text-sm font-extrabold text-[#2E6F65]">+15 EXP</span>
            </div>

            <!-- Grid 6 Pilihan Mood -->
            <div class="grid grid-cols-3 gap-3" role="radiogroup" aria-label="Pilih kondisi mood hari ini">
                <?php foreach ($moods as $idx => $m):
                    $isFirst = ($idx === 0);
                ?>
                    <button type="button"
                            onclick="selectMoodCard('<?= $m[0] ?>', this)"
                            aria-checked="<?= $isFirst ? 'true' : 'false' ?>"
                            class="mood-btn flex flex-col items-center justify-center py-4 px-2 rounded-2xl border transition <?= $isFirst ? 'border-[#D95D39] bg-[#FDF5F2]' : 'border-stone-200/90 bg-white hover:border-[#D95D39]/60' ?>">
                        <span class="text-2xl sm:text-3xl mb-1.5"><?= $m[1] ?></span>
                        <span class="text-xs sm:text-sm font-semibold text-stone-700"><?= $m[2] ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Input Durasi Tidur & Tingkat Energi -->
            <div class="grid grid-cols-2 gap-3.5 pt-1">
                <div>
                    <label for="sleep_hours" class="block text-xs font-bold text-stone-500 mb-1.5">Durasi Tidur (Jam)</label>
                    <input type="number" id="sleep_hours" name="sleep_hours" step="0.5" min="0" max="24" value="7" required
                           class="w-full rounded-2xl border border-stone-200 px-4 text-sm font-bold text-stone-800 focus:outline-none focus:border-[#2E6F65]">
                </div>
                <div>
                    <label for="energy_level" class="block text-xs font-bold text-stone-500 mb-1.5">Tingkat Energi</label>
                    <select id="energy_level" name="energy_level"
                            class="w-full rounded-2xl border border-stone-200 px-3.5 text-sm font-bold text-stone-800 bg-white focus:outline-none focus:border-[#2E6F65]">
                        <option value="sedang" selected>🔋 Sedang</option>
                        <option value="tinggi">⚡ Semangat</option>
                        <option value="rendah">🪫 Lemas</option>
                    </select>
                </div>
            </div>

            <!-- Tombol Simpan & Lanjut ke Beranda -->
            <button type="submit"
                    class="w-full bg-[#2E6F65] hover:bg-[#23574F] text-white font-bold rounded-2xl text-sm shadow-md shadow-[#2E6F65]/15 transition">
                Simpan Check-in Hari Ini
            </button>
        </form>

        <div class="text-center">
            <a href="index.php?skip_checkin=1" class="inline-flex items-center justify-center text-xs font-semibold text-stone-400 hover:text-stone-600 min-h-0 py-1">
                Lewati sementara ke Beranda →
            </a>
        </div>
    </main>

    <script>
        function selectMoodCard(moodValue, selectedBtn) {
            document.getElementById('mood_type_input').value = moodValue;

            document.querySelectorAll('.mood-btn').forEach(btn => {
                btn.classList.remove('border-[#D95D39]', 'bg-[#FDF5F2]');
                btn.classList.add('border-stone-200/90', 'bg-white');
                btn.setAttribute('aria-checked', 'false');
            });

            selectedBtn.classList.remove('border-stone-200/90', 'bg-white');
            selectedBtn.classList.add('border-[#D95D39]', 'bg-[#FDF5F2]');
            selectedBtn.setAttribute('aria-checked', 'true');
        }
    </script>
</body>
</html>