<?php
$phq9Questions = [
    'Kurang berminat atau bergairah dalam melakukan berbagai hal.',
    'Merasa murung, sedih, atau putus asa.',
    'Sulit tidur atau mudah terbangun, atau terlalu banyak tidur.',
    'Merasa lelah atau kurang bertenaga.',
    'Kurang nafsu makan atau terlalu banyak makan.',
    'Kurang percaya diri — atau merasa bahwa kamu adalah orang yang gagal atau telah mengecewakan diri sendiri maupun keluarga.',
    'Sulit berkonsentrasi pada sesuatu, misalnya membaca buku atau menyimak pelajaran.',
    'Bergerak atau berbicara sangat lambat sehingga orang lain memperhatikannya, atau sebaliknya — merasa resah dan gelisah sehingga lebih sering bergerak dari biasanya.',
    'Terlintas pikiran bahwa lebih baik tiada atau keinginan untuk menyakiti diri sendiri.'
];

$gad7Questions = [
    'Merasa gugup, cemas, atau gelisah.',
    'Tidak mampu menghentikan atau mengendalikan rasa khawatir.',
    'Terlalu mengkhawatirkan berbagai hal yang berbeda.',
    'Sulit untuk merasa rileks atau santai.',
    'Sangat gelisah sehingga sulit untuk duduk diam.',
    'Menjadi mudah tersinggung atau cepat marah.',
    'Merasa takut seolah-olah sesuatu yang buruk akan terjadi.'
];

$frequencyOptions = [
    ['score' => 0, 'label' => 'Tidak pernah', 'desc' => '0 hari'],
    ['score' => 1, 'label' => 'Beberapa hari', 'desc' => '1–6 hari'],
    ['score' => 2, 'label' => 'Lebih dari separuh waktu', 'desc' => '7–11 hari'],
    ['score' => 3, 'label' => 'Hampir setiap hari', 'desc' => '12–14 hari'],
];
?>

<section id="tab-skrining" class="tab-content hidden space-y-5 sm:space-y-6">
    <!-- HERO BANNER DENGAN MASKOT SORA DI KANAN -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-terracotta-50/90 via-ivory-50/95 to-white border border-terracotta-200/70 px-5 py-6 sm:px-9 sm:py-8 shadow-[0_2px_14px_rgba(0,0,0,0.02)]">
        <div class="pointer-events-none absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-terracotta-500/[0.07] blur-2xl"></div>
        <div class="pointer-events-none absolute -left-12 -top-12 w-64 h-64 rounded-full bg-sage-500/[0.05] blur-2xl"></div>

        <div class="relative z-10 flex flex-col-reverse md:flex-row items-center justify-between gap-5 md:gap-8">
            <!-- KOLOM KIRI: JUDUL & PILIHAN JENIS TES -->
            <div class="flex-1 min-w-0 w-full space-y-2.5 text-center md:text-left">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">
                    REFLEKSI TERUKUR
                </span>
                <h1 class="page-title text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                    Skrining Mandiri (PHQ-9 & GAD-7)
                </h1>
                <p class="page-subtitle text-xs sm:text-sm text-stone-600 max-w-2xl leading-relaxed">
                    Jawab berdasarkan apa yang kamu rasakan dalam <strong class="font-semibold text-stone-800">2 minggu terakhir</strong>. Hasil ini bersifat edukatif, bukan diagnosis medis.
                </p>

                <!-- PILIHAN JENIS TES (Satu Baris Rapi Tanpa Terpotong) -->
                <div class="pt-2 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 sm:gap-2.5">
                        <button type="button"
                                id="btn-switch-phq9"
                                onclick="switchScreeningType('phq9')"
                                class="inline-flex items-center justify-center whitespace-nowrap px-3.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-terracotta-500 text-white shadow-xs transition cursor-pointer">
                            Mood & Energi (PHQ-9)
                        </button>
                        <button type="button"
                                id="btn-switch-gad7"
                                onclick="switchScreeningType('gad7')"
                                class="inline-flex items-center justify-center whitespace-nowrap px-3.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-white border border-stone-200 text-stone-700 hover:border-terracotta-500 hover:text-terracotta-600 transition cursor-pointer">
                            Kecemasan (GAD-7)
                        </button>
                    </div>

                    <p id="screening-type-note" class="text-[11px] sm:text-xs text-stone-500 leading-relaxed">
                        <strong class="text-stone-700">PHQ-9 (Patient Health Questionnaire-9):</strong> 9 pertanyaan untuk memantau suasana hati, energi, dan tanda kelelahan emosional.
                    </p>
                </div>
            </div>

            <!-- KOLOM KANAN: MASKOT SORA 3D (Tanpa Terpotong Lingkaran) -->
            <div class="flex-shrink-0 flex items-center justify-center relative py-1">
                <div class="relative w-32 h-32 sm:w-44 sm:h-44 flex items-center justify-center">
                    <div aria-hidden="true"
                        class="absolute inset-2 sm:inset-2.5 rounded-full bg-gradient-to-br from-terracotta-100/85 via-amber-50/90 to-white border border-white/90 shadow-inner"></div>
                    <img src="assets/sora_3d_gembira.png"
                        onerror="this.onerror=null;this.src='assets/sora_3d_gembira.jpg';"
                        alt="Sora Pendamping Skrining"
                        class="relative z-10 w-full h-full object-contain scale-105 animate-float drop-shadow-[0_12px_18px_rgba(217,93,57,0.22)] select-none">
                </div>
            </div>
        </div>
    </div>

    <!-- PANEL KUESIONER PHQ-9 -->
    <div id="screening-panel-phq9" class="surface-card rounded-3xl p-5 sm:p-8 space-y-5 sm:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-200/70">
            <div class="space-y-1">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">PATIENT HEALTH QUESTIONNAIRE-9 • 9 PERTANYAAN</span>
                <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Seberapa sering kamu terganggu oleh hal-hal berikut?</h2>
                <p class="section-subtitle text-xs text-stone-500">Pilih satu jawaban yang paling sesuai dengan kondisimu selama 14 hari terakhir.</p>
            </div>
            <div class="self-start sm:self-center inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-ivory-50 border border-stone-200/80 text-xs font-extrabold text-stone-700 flex-shrink-0">
                <span id="phq9-answered-count" class="text-terracotta-500">0/9</span>
                <span class="text-stone-400 font-semibold">Terjawab</span>
            </div>
        </div>

        <div class="space-y-3.5 sm:space-y-4">
            <?php foreach ($phq9Questions as $idx => $q): ?>
                <div id="phq9-card-<?= $idx ?>" class="p-4 sm:p-5 rounded-2xl bg-ivory-50/75 border border-stone-200/70 space-y-3 transition-all">
                    <p class="text-xs sm:text-sm font-bold text-stone-800 leading-relaxed">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-terracotta-50 text-terracotta-600 text-xs font-extrabold mr-1.5"><?= $idx + 1 ?></span>
                        <?= htmlspecialchars($q) ?>
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
                        <?php foreach ($frequencyOptions as $opt): ?>
                            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-white border border-stone-200/80 hover:border-terracotta-400 active:scale-[0.99] cursor-pointer transition select-none">
                                <input type="radio"
                                       name="phq9_q<?= $idx ?>"
                                       value="<?= $opt['score'] ?>"
                                       onchange="updateScreeningProgress('phq9')"
                                       class="w-4 h-4 text-terracotta-500 border-stone-300 focus:ring-terracotta-500 cursor-pointer flex-shrink-0">
                                <div class="min-w-0">
                                    <span class="block text-xs font-bold text-stone-800 leading-tight"><?= htmlspecialchars($opt['label']) ?></span>
                                    <span class="block text-[11px] text-stone-400 mt-0.5"><?= htmlspecialchars($opt['desc']) ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-2.5 sm:gap-3 pt-2">
            <button type="button"
                    onclick="resetScreeningForm('phq9')"
                    class="w-full sm:w-auto justify-center px-5 py-3 sm:py-2.5 rounded-full border border-stone-200 hover:bg-stone-50 text-xs font-extrabold text-stone-600 transition cursor-pointer">
                Reset Jawaban
            </button>
            <button type="button"
                    onclick="calculateScreeningResult('phq9')"
                    class="w-full sm:w-auto justify-center px-7 py-3 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white text-xs sm:text-sm font-extrabold shadow-sm transition cursor-pointer">
                Lihat Hasil PHQ-9
            </button>
        </div>
    </div>

    <!-- PANEL KUESIONER GAD-7 -->
    <div id="screening-panel-gad7" class="hidden surface-card rounded-3xl p-5 sm:p-8 space-y-5 sm:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-200/70">
            <div class="space-y-1">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">GENERALIZED ANXIETY DISORDER-7 • 7 PERTANYAAN</span>
                <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Seberapa sering kamu mengalami rasa cemas berikut?</h2>
                <p class="section-subtitle text-xs text-stone-500">Pilih satu jawaban yang paling menggambarkan kondisimu dalam 2 minggu terakhir.</p>
            </div>
            <div class="self-start sm:self-center inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-ivory-50 border border-stone-200/80 text-xs font-extrabold text-stone-700 flex-shrink-0">
                <span id="gad7-answered-count" class="text-terracotta-500">0/7</span>
                <span class="text-stone-400 font-semibold">Terjawab</span>
            </div>
        </div>

        <div class="space-y-3.5 sm:space-y-4">
            <?php foreach ($gad7Questions as $idx => $q): ?>
                <div id="gad7-card-<?= $idx ?>" class="p-4 sm:p-5 rounded-2xl bg-ivory-50/75 border border-stone-200/70 space-y-3 transition-all">
                    <p class="text-xs sm:text-sm font-bold text-stone-800 leading-relaxed">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-terracotta-50 text-terracotta-600 text-xs font-extrabold mr-1.5"><?= $idx + 1 ?></span>
                        <?= htmlspecialchars($q) ?>
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
                        <?php foreach ($frequencyOptions as $opt): ?>
                            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-white border border-stone-200/80 hover:border-terracotta-400 active:scale-[0.99] cursor-pointer transition select-none">
                                <input type="radio"
                                       name="gad7_q<?= $idx ?>"
                                       value="<?= $opt['score'] ?>"
                                       onchange="updateScreeningProgress('gad7')"
                                       class="w-4 h-4 text-terracotta-500 border-stone-300 focus:ring-terracotta-500 cursor-pointer flex-shrink-0">
                                <div class="min-w-0">
                                    <span class="block text-xs font-bold text-stone-800 leading-tight"><?= htmlspecialchars($opt['label']) ?></span>
                                    <span class="block text-[11px] text-stone-400 mt-0.5"><?= htmlspecialchars($opt['desc']) ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-2.5 sm:gap-3 pt-2">
            <button type="button"
                    onclick="resetScreeningForm('gad7')"
                    class="w-full sm:w-auto justify-center px-5 py-3 sm:py-2.5 rounded-full border border-stone-200 hover:bg-stone-50 text-xs font-extrabold text-stone-600 transition cursor-pointer">
                Reset Jawaban
            </button>
            <button type="button"
                    onclick="calculateScreeningResult('gad7')"
                    class="w-full sm:w-auto justify-center px-7 py-3 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white text-xs sm:text-sm font-extrabold shadow-sm transition cursor-pointer">
                Lihat Hasil GAD-7
            </button>
        </div>
    </div>

    <!-- KARTU HASIL SKRINING -->
    <div id="screening-result-card" class="hidden surface-card rounded-3xl p-5 sm:p-8 space-y-4 border-2 border-terracotta-200/80">
        <div class="flex flex-wrap items-center justify-between gap-2.5">
            <div>
                <span id="screening-result-kicker" class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">HASIL REFLEKSI PHQ-9</span>
                <h2 id="screening-result-title" class="section-title text-lg sm:text-xl font-extrabold text-stone-900 mt-1">Skor Kamu: 0 / 27</h2>
            </div>
            <span id="screening-result-badge" class="px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-sage-50 text-sage-800 border border-sage-200">
                Minimal / Stabil
            </span>
        </div>
        <p id="screening-result-desc" class="page-subtitle text-xs sm:text-sm text-stone-600 leading-relaxed"></p>
        <div id="screening-crisis-note" class="hidden rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 leading-relaxed">
            <strong>Perhatian:</strong> Kamu menandai adanya pikiran menyakiti diri sendiri. Kamu tidak sendirian—segera hubungi layanan konseling darurat <strong>Bantuan 119 (ekstensi 8)</strong> atau ceritakan kepada orang terdekat maupun tenaga profesional.
        </div>
    </div>
</section>

<script>
function switchScreeningType(type) {
    const isPhq = (type === 'phq9');
    document.getElementById('screening-panel-phq9')?.classList.toggle('hidden', !isPhq);
    document.getElementById('screening-panel-gad7')?.classList.toggle('hidden', isPhq);
    document.getElementById('screening-result-card')?.classList.add('hidden');

    const btnPhq  = document.getElementById('btn-switch-phq9');
    const btnGad  = document.getElementById('btn-switch-gad7');
    const noteBox = document.getElementById('screening-type-note');

    const activeCls   = 'inline-flex items-center justify-center whitespace-nowrap px-3.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-terracotta-500 text-white shadow-xs transition cursor-pointer';
    const inactiveCls = 'inline-flex items-center justify-center whitespace-nowrap px-3.5 sm:px-5 py-2.5 rounded-full text-[11px] sm:text-sm font-extrabold bg-white border border-stone-200 text-stone-700 hover:border-terracotta-500 hover:text-terracotta-600 transition cursor-pointer';

    if (btnPhq && btnGad) {
        btnPhq.className = isPhq ? activeCls : inactiveCls;
        btnGad.className = !isPhq ? activeCls : inactiveCls;
    }

    if (noteBox) {
        noteBox.innerHTML = isPhq
            ? '<strong class="text-stone-700">PHQ-9 (Patient Health Questionnaire-9):</strong> 9 pertanyaan untuk memantau suasana hati, energi, dan tanda kelelahan emosional.'
            : '<strong class="text-stone-700">GAD-7 (Generalized Anxiety Disorder-7):</strong> 7 pertanyaan untuk mengukur tingkat kecemasan, kekhawatiran berlebih, dan ketegangan pikiran.';
    }
}

function updateScreeningProgress(type) {
    const total = (type === 'phq9') ? 9 : 7;
    let answered = 0;
    for (let i = 0; i < total; i++) {
        if (document.querySelector(`input[name="${type}_q${i}"]:checked`)) {
            answered++;
            document.getElementById(`${type}-card-${i}`)?.classList.remove('ring-2', 'ring-terracotta-400', 'border-terracotta-300');
        }
    }
    const badge = document.getElementById(`${type}-answered-count`);
    if (badge) badge.textContent = `${answered}/${total}`;
}

function resetScreeningForm(type) {
    const total = (type === 'phq9') ? 9 : 7;
    for (let i = 0; i < total; i++) {
        document.querySelectorAll(`input[name="${type}_q${i}"]`).forEach(el => el.checked = false);
        document.getElementById(`${type}-card-${i}`)?.classList.remove('ring-2', 'ring-terracotta-400', 'border-terracotta-300');
    }
    updateScreeningProgress(type);
    document.getElementById('screening-result-card')?.classList.add('hidden');
}

function calculateScreeningResult(type) {
    const total = (type === 'phq9') ? 9 : 7;
    let score = 0;
    let q9Score = 0;

    for (let i = 0; i < total; i++) {
        const checked = document.querySelector(`input[name="${type}_q${i}"]:checked`);
        if (!checked) {
            const cardEl = document.getElementById(`${type}-card-${i}`);
            if (cardEl) {
                cardEl.classList.add('ring-2', 'ring-terracotta-400', 'border-terracotta-300');
                cardEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            alert(`Silakan lengkapi pertanyaan nomor ${i + 1} terlebih dahulu.`);
            return;
        }
        const val = parseInt(checked.value, 10) || 0;
        score += val;
        if (type === 'phq9' && i === 8) q9Score = val;
    }

    let level = '', desc = '';
    if (type === 'phq9') {
        if (score <= 4) { level = 'Gejala Minimal (0–4)'; desc = 'Kondisi mood dan energimu tergolong stabil. Pertahankan rutinitas tidur, jurnal refleksi, dan waktu istirahatmu.'; }
        else if (score <= 9) { level = 'Gejala Ringan (5–9)'; desc = 'Ada tanda kelelahan emosional ringan. Coba luangkan waktu di menu Jeda & Grounding atau dengarkan Musik Relaksasi.'; }
        else if (score <= 14) { level = 'Gejala Sedang (10–14)'; desc = 'Beban pikiran dan penurunan energi mulai terasa cukup konsisten. Pertimbangkan bercerita dengan konselor kampus atau psikolog.'; }
        else if (score <= 19) { level = 'Gejala Cukup Berat (15–19)'; desc = 'Kondisimu membutuhkan pendampingan profesional agar tidak dipikul sendirian. Sangat disarankan berkonsultasi dengan psikolog/psikiater.'; }
        else { level = 'Gejala Berat (20–27)'; desc = 'Skor menunjukkan tekanan emosional yang tinggi. Segera jadwalkan konsultasi dengan tenaga profesional kesehatan jiwa terdekat.'; }
    } else {
        if (score <= 4) { level = 'Kecemasan Minimal (0–4)'; desc = 'Tingkat kecemasanmu berada dalam batas wajar sehari-hari. Tetap jaga ritme napas dan pola istirahat.'; }
        else if (score <= 9) { level = 'Kecemasan Ringan (5–9)'; desc = 'Muncul ketegangan atau kekhawatiran ringan. Latihan pernapasan 4-4-4 dan teknik Grounding 5-4-3-2-1 dapat membantu meredakannya.'; }
        else if (score <= 14) { level = 'Kecemasan Sedang (10–14)'; desc = 'Rasa khawatir mulai sering mengganggu ketenanganmu. Diskusikan hal ini dengan konselor atau psikolog untuk strategi regulasi emosi yang tepat.'; }
        else { level = 'Kecemasan Berat (15–21)'; desc = 'Tingkat kecemasan tergolong tinggi. Sangat dianjurkan untuk segera berkonsultasi dengan psikolog atau tenaga medis.'; }
    }

    const card = document.getElementById('screening-result-card');
    document.getElementById('screening-result-kicker').textContent = type === 'phq9' ? 'HASIL REFLEKSI PHQ-9 (PATIENT HEALTH QUESTIONNAIRE-9)' : 'HASIL REFLEKSI GAD-7 (GENERALIZED ANXIETY DISORDER-7)';
    document.getElementById('screening-result-title').textContent = `Skor Kamu: ${score} / ${type === 'phq9' ? 27 : 21}`;
    document.getElementById('screening-result-badge').textContent = level;
    document.getElementById('screening-result-desc').textContent = desc;
    document.getElementById('screening-crisis-note')?.classList.toggle('hidden', !(type === 'phq9' && q9Score > 0));

    if (card) {
        card.classList.remove('hidden');
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}
</script>