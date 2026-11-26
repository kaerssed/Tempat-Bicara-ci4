<?php
// Katalog 8 Folder Suasana & 28 Komposisi Audio Unik Sesuai Kategori
$musicCategories = [
    'alam' => [
        'title'       => 'Alam',
        'subtitle'    => 'Suara hujan hutan, gemericik sungai pegunungan, dan debur ombak senja untuk menenangkan sistem saraf.',
        'cover'       => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
        'gradient'    => 'from-emerald-950 via-teal-900 to-amber-800',
        'tracks'      => [
            [
                'id'       => 'alam-1',
                'title'    => 'Hujan Rintik & Guntur Jauh di Beranda Hutan',
                'desc'     => 'Rintik hujan berlapis di atas kanopi daun disertai gema guntur pelan di kejauhan.',
                'source'   => 'Sora Soundscape • hujan hutan & guntur lembut',
                'tag'      => 'Hujan & Guntur',
                'duration' => '5:20',
                'seconds'  => 320,
                'engine'   => 'alam_rain_thunder'
            ],
            [
                'id'       => 'alam-2',
                'title'    => 'Aliran Sungai Pegunungan & Kicau Burung Pagi',
                'desc'     => 'Gemericik air jernih di sela bebatuan berpadu kicau burung hutan yang menenangkan.',
                'source'   => 'Sora Soundscape • sungai pegunungan & kicau pagi',
                'tag'      => 'Sungai & Burung',
                'duration' => '6:10',
                'seconds'  => 370,
                'engine'   => 'alam_river_birds'
            ],
            [
                'id'       => 'alam-3',
                'title'    => 'Ombak Pantai Senja & Angin Pesisir',
                'desc'     => 'Debur ombak laut yang datang dan surut perlahan bersama semilir angin pantai.',
                'source'   => 'Sora Soundscape • ombak laut & angin pesisir',
                'tag'      => 'Ombak & Angin',
                'duration' => '6:45',
                'seconds'  => 405,
                'engine'   => 'alam_ocean_breeze'
            ],
        ],
    ],
    'fokus' => [
        'title'       => 'Fokus',
        'subtitle'    => 'Gelombang Alpha, instrumen ruang belajar hangat, dan peredam bising untuk menjaga konsentrasi.',
        'cover'       => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=900&q=80',
        'gradient'    => 'from-amber-950 via-stone-800 to-teal-900',
        'tracks'      => [
            [
                'id'       => 'fokus-1',
                'title'    => 'Gelombang Alpha 10 Hz — Fokus Jernih',
                'desc'     => 'Binaural alpha 10 Hz di atas progresi electric piano hangat untuk kejernihan berpikir.',
                'source'   => 'Sora Soundscape • alpha 10 Hz & warm keys',
                'tag'      => 'Alpha 10 Hz',
                'duration' => '7:30',
                'seconds'  => 450,
                'engine'   => 'fokus_alpha_keys'
            ],
            [
                'id'       => 'fokus-2',
                'title'    => 'Meja Kayu & Hujan Tipis Ruang Belajar',
                'desc'     => 'Motif felt-piano minimalis berpadu rintik gerimis kaca jendela untuk teman belajar.',
                'source'   => 'Sora Soundscape • study piano & gerimis kaca',
                'tag'      => 'Study Piano',
                'duration' => '6:15',
                'seconds'  => 375,
                'engine'   => 'fokus_study_rain'
            ],
            [
                'id'       => 'fokus-3',
                'title'    => 'Peredam Distraksi — Deep Brown Noise',
                'desc'     => 'Selimut frekuensi rendah yang stabil untuk menutup suara berisik di lingkungan sekitar.',
                'source'   => 'Sora Soundscape • deep brown noise blanket',
                'tag'      => 'Brown Noise',
                'duration' => '8:00',
                'seconds'  => 480,
                'engine'   => 'fokus_deep_brown'
            ],
        ],
    ],
    'kelola-stres' => [
        'title'       => 'Kelola Stres',
        'subtitle'    => 'Komposisi regulasi napas 432 Hz, petikan harpa teduh, dan cello hangat untuk melepas ketegangan.',
        'cover'       => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
        'gradient'    => 'from-teal-950 via-emerald-900 to-stone-800',
        'tracks'      => [
            [
                'id'       => 'stres-1',
                'title'    => 'Harmoni 432 Hz — Pemandu Ritme Napas',
                'desc'     => 'Alunan pad 432 Hz yang mengembang dan mengempis lembut mengikuti irama napas tenang.',
                'source'   => 'Sora Soundscape • frekuensi 432 Hz & harpa',
                'tag'      => '432 Hz Breath',
                'duration' => '5:40',
                'seconds'  => 340,
                'engine'   => 'stres_432_breath'
            ],
            [
                'id'       => 'stres-2',
                'title'    => 'Teduh di Bawah Pohon Rindang',
                'desc'     => 'Petikan arpeggio harpa akustik di atas semilir angin dedaunan yang meneduhkan.',
                'source'   => 'Sora Soundscape • harpa akustik & dedaunan',
                'tag'      => 'Harp & Breeze',
                'duration' => '5:15',
                'seconds'  => 315,
                'engine'   => 'stres_harp_leaves'
            ],
            [
                'id'       => 'stres-3',
                'title'    => 'Ruang Pulih — Cello & Pad Hangat',
                'desc'     => 'Melodi cello bernada rendah yang perlahan melonggarkan rasa sesak dan lelah pikiran.',
                'source'   => 'Sora Soundscape • cello lembut & warm pad',
                'tag'      => 'Warm Cello',
                'duration' => '6:00',
                'seconds'  => 360,
                'engine'   => 'stres_cello_pad'
            ],
        ],
    ],
    'klasik' => [
        'title'       => 'Klasik',
        'subtitle'    => 'Karya kamar neo-klasik untuk biola, cello, dan harpa bertempo lambat yang meneduhkan hati.',
        'cover'       => 'https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=900&q=80',
        'gradient'    => 'from-amber-950 via-rose-950 to-stone-900',
        'tracks'      => [
            [
                'id'       => 'klasik-1',
                'title'    => 'Adagio untuk Biola & Cello di Senja Hari',
                'desc'     => 'Dialog melodi biola dan cello dalam tempo Adagio yang penuh kehangatan.',
                'source'   => 'Sora Chamber • adagio dalam D minor',
                'tag'      => 'Strings Adagio',
                'duration' => '5:50',
                'seconds'  => 350,
                'engine'   => 'klasik_adagio_dm'
            ],
            [
                'id'       => 'klasik-2',
                'title'    => 'Nocturne Kuartet Gesek dalam G Mayor',
                'desc'     => 'Komposisi malam bertempo waltz pelan dengan harmoni kuartet gesek yang lembut.',
                'source'   => 'Sora Chamber • nocturne dalam G mayor',
                'tag'      => 'String Nocturne',
                'duration' => '6:20',
                'seconds'  => 380,
                'engine'   => 'klasik_nocturne_g'
            ],
            [
                'id'       => 'klasik-3',
                'title'    => 'Elegi Pagi — Harpa & Orkestra Kamar',
                'desc'     => 'Alunan arpeggio harpa klasik berpadu orkestra kamar ringan yang memberi harapan.',
                'source'   => 'Sora Chamber • harpa & orkestra kamar',
                'tag'      => 'Harp & Strings',
                'duration' => '5:10',
                'seconds'  => 310,
                'engine'   => 'klasik_harp_elegy'
            ],
        ],
    ],
    'meditasi' => [
        'title'       => 'Meditasi',
        'subtitle'    => 'Resonansi mangkuk Tibet, lonceng Zen, dan frekuensi 528 Hz untuk latihan kesadaran penuh.',
        'cover'       => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=900&q=80',
        'gradient'    => 'from-slate-900 via-teal-950 to-amber-900',
        'tracks'      => [
            [
                'id'       => 'meditasi-1',
                'title'    => 'Mangkuk Tibet & Gema Kuil Pegunungan',
                'desc'     => 'Dentang singing bowl berharmoni panjang di atas drone 136.1 Hz yang menenangkan.',
                'source'   => 'Sora Sanctuary • singing bowl & drone 136.1 Hz',
                'tag'      => 'Singing Bowl',
                'duration' => '7:00',
                'seconds'  => 420,
                'engine'   => 'meditasi_tibetan_bowl'
            ],
            [
                'id'       => 'meditasi-2',
                'title'    => 'Lilin Hangat di Jendela Hujan',
                'desc'     => 'Dentang lonceng kaca lembut berpadu rintik hujan malam untuk duduk hening.',
                'source'   => 'Sora Sanctuary • lonceng kaca & hujan malam',
                'tag'      => 'Rain & Chimes',
                'duration' => '6:30',
                'seconds'  => 390,
                'engine'   => 'meditasi_rain_chimes'
            ],
            [
                'id'       => 'meditasi-3',
                'title'    => 'Frekuensi 528 Hz — Penyelaras Batin',
                'desc'     => 'Resonansi murni 528 Hz dengan harmoni kristal lembut untuk meredakan kecemasan.',
                'source'   => 'Sora Sanctuary • frekuensi 528 Hz murni',
                'tag'      => '528 Hz Pure',
                'duration' => '7:20',
                'seconds'  => 440,
                'engine'   => 'meditasi_528_crystal'
            ],
            [
                'id'       => 'meditasi-4',
                'title'    => 'Jeda Kesadaran Napas (Lonceng Zen)',
                'desc'     => 'Ruang hening dengan dentang lonceng Zen berkala sebagai jangkar perhatian saat ini.',
                'source'   => 'Sora Sanctuary • keisu zen bell & hening',
                'tag'      => 'Zen Mindfulness',
                'duration' => '8:00',
                'seconds'  => 480,
                'engine'   => 'meditasi_zen_bell'
            ],
        ],
    ],
    'piano' => [
        'title'       => 'Piano',
        'subtitle'    => 'Enam komposisi solo piano akustik dengan melodi dan tangga nada berbeda untuk refleksi diri.',
        'cover'       => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=900&q=80',
        'gradient'    => 'from-stone-900 via-amber-950 to-stone-800',
        'tracks'      => [
            [
                'id'       => 'piano-1',
                'title'    => 'Piano Senja di Ruang Baca (C Mayor)',
                'desc'     => 'Melodi piano liris di atas iringan broken chord lembut bernuansa hangat dan intim.',
                'source'   => 'Sora Acoustic • solo piano dalam C mayor',
                'tag'      => 'Lyrical Piano',
                'duration' => '4:45',
                'seconds'  => 285,
                'engine'   => 'piano_1_cmaj'
            ],
            [
                'id'       => 'piano-2',
                'title'    => 'Cahaya Pagi di Atas Tuts (G Mayor)',
                'desc'     => 'Arpeggio piano cerah bertempo mengalir untuk menyambut pagi dengan hati ringan.',
                'source'   => 'Sora Acoustic • solo piano dalam G mayor',
                'tag'      => 'Morning Keys',
                'duration' => '4:30',
                'seconds'  => 270,
                'engine'   => 'piano_2_gmaj'
            ],
            [
                'id'       => 'piano-3',
                'title'    => 'Gerimis Tipis & Nada Reflektif (D Minor)',
                'desc'     => 'Felt-piano berkarakter lembut ditemani rintik gerimis tipis untuk menulis jurnal.',
                'source'   => 'Sora Acoustic • felt piano dalam D minor',
                'tag'      => 'Felt Piano',
                'duration' => '5:10',
                'seconds'  => 310,
                'engine'   => 'piano_3_dmin'
            ],
            [
                'id'       => 'piano-4',
                'title'    => 'Langkah Kecil Hari Ini (F Mayor)',
                'desc'     => 'Ostinato piano minimalis yang menumbuhkan rasa tenang dan apresiasi diri.',
                'source'   => 'Sora Acoustic • solo piano dalam F mayor',
                'tag'      => 'Minimalist Piano',
                'duration' => '4:20',
                'seconds'  => 260,
                'engine'   => 'piano_4_fmaj'
            ],
            [
                'id'       => 'piano-5',
                'title'    => 'Bayangan Daun di Meja Kayu (E Minor)',
                'desc'     => 'Dentingan piano kontemplatif dengan gema ruang luas yang memperlambat pikiran.',
                'source'   => 'Sora Acoustic • solo piano dalam E minor',
                'tag'      => 'Contemplative',
                'duration' => '4:55',
                'seconds'  => 295,
                'engine'   => 'piano_5_emin'
            ],
            [
                'id'       => 'piano-6',
                'title'    => 'Melodi Pengantar Istirahat Sore (Bb Mayor)',
                'desc'     => 'Balada piano lambat berirama 3/4 untuk menutup aktivitas hari dengan damai.',
                'source'   => 'Sora Acoustic • balada piano dalam Bb mayor',
                'tag'      => 'Evening Waltz',
                'duration' => '5:15',
                'seconds'  => 315,
                'engine'   => 'piano_6_bbmaj'
            ],
        ],
    ],
    'relaksasi' => [
        'title'       => 'Relaksasi',
        'subtitle'    => 'Alunan lounge hangat, riak danau senja, dan petikan lembut untuk melepas lelah.',
        'cover'       => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=900&q=80',
        'gradient'    => 'from-orange-950 via-amber-900 to-stone-900',
        'tracks'      => [
            [
                'id'       => 'relaksasi-1',
                'title'    => 'Sofa Hangat & Secangkir Teh',
                'desc'     => 'Akor electric piano lembut berpadu melodi kalimba kayu yang menenangkan.',
                'source'   => 'Sora Lounge • warm rhodes & kalimba',
                'tag'      => 'Cozy Lounge',
                'duration' => '5:30',
                'seconds'  => 330,
                'engine'   => 'relax_tea_kalimba'
            ],
            [
                'id'       => 'relaksasi-2',
                'title'    => 'Senja Jingga di Tepi Danau',
                'desc'     => 'Alunan synth pad hangat di atas riak air danau yang tenang menjelang malam.',
                'source'   => 'Sora Lounge • sunset pad & riak danau',
                'tag'      => 'Lakeside Sunset',
                'duration' => '6:00',
                'seconds'  => 360,
                'engine'   => 'relax_lake_sunset'
            ],
            [
                'id'       => 'relaksasi-3',
                'title'    => 'Lepaskan Beban Hari Ini',
                'desc'     => 'Harmonik gitar akustik lembut dan tiupan seruling kayu untuk mengistirahatkan bahu.',
                'source'   => 'Sora Lounge • gitar harmonik & seruling',
                'tag'      => 'Acoustic Unwind',
                'duration' => '5:45',
                'seconds'  => 345,
                'engine'   => 'relax_guitar_flute'
            ],
        ],
    ],
    'tidur' => [
        'title'       => 'Tidur',
        'subtitle'    => 'Alunan piano hujan malam, kotak musik pengantar tidur, dan petikan harpa lembut untuk tidur lelap.',
        'cover'       => 'https://images.unsplash.com/photo-1511295742362-92c96b1cf484?auto=format&fit=crop&w=900&q=80',
        'gradient'    => 'from-indigo-950 via-slate-950 to-stone-900',
        'tracks'      => [
            [
                'id'       => 'tidur-1',
                'title'    => 'Hujan Malam & Piano Pengantar Tidur',
                'desc'     => 'Alunan felt-piano sangat pelan berpadu rintik hujan malam di jendela kamar untuk memandu mata terpejam.',
                'source'   => 'Sora Nocturne • felt piano & hujan malam',
                'tag'      => 'Rain & Piano',
                'duration' => '8:30',
                'seconds'  => 510,
                'engine'   => 'tidur_rain_piano'
            ],
            [
                'id'       => 'tidur-2',
                'title'    => 'Malam Sunyi & Kotak Musik Lullaby',
                'desc'     => 'Melodi celesta pengantar tidur super pelan berpadu suasana malam yang damai.',
                'source'   => 'Sora Nocturne • celesta lullaby & malam sunyi',
                'tag'      => 'Night Lullaby',
                'duration' => '8:45',
                'seconds'  => 525,
                'engine'   => 'tidur_musicbox_night'
            ],
            [
                'id'       => 'tidur-3',
                'title'    => 'Ninna Nanna Petikan Harpa & Angin Malam',
                'desc'     => 'Petikan harpa akustik lembut dan bisikan angin malam yang menenangkan detak jantung sebelum tidur.',
                'source'   => 'Sora Nocturne • harpa pengantar tidur & angin malam',
                'tag'      => 'Sleep Harp',
                'duration' => '9:15',
                'seconds'  => 555,
                'engine'   => 'tidur_harp_lullaby'
            ],
        ],
    ],
];
?>

<style>
    /* Skala Tipografi Seragam Lintas Menu */
    .page-kicker {
        display: block;
        font-size: 0.6875rem;
        line-height: 1.4;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.14em;
    }
    @media (min-width: 640px) {
        .page-kicker { font-size: 0.75rem; }
    }

    .page-title {
        font-size: 1.5rem;
        line-height: 1.22;
        font-weight: 800;
        letter-spacing: -0.022em;
    }
    @media (min-width: 640px) {
        .page-title { font-size: 1.75rem; }
    }
    @media (min-width: 768px) {
        .page-title { font-size: 1.875rem; }
    }

    .page-subtitle {
        font-size: 0.8125rem;
        line-height: 1.6;
        font-weight: 400;
    }
    @media (min-width: 640px) {
        .page-subtitle { font-size: 0.875rem; }
    }

    .section-title {
        font-size: 1.125rem;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -0.015em;
    }
    @media (min-width: 640px) {
        .section-title { font-size: 1.25rem; }
    }

    .section-subtitle {
        font-size: 0.78125rem;
        line-height: 1.55;
        font-weight: 400;
    }
    @media (min-width: 640px) {
        .section-subtitle { font-size: 0.8125rem; }
    }

    /* Kustomisasi Slider Track & Thumb putih bulat bersih */
    input[type="range"].suasana-slider {
        -webkit-appearance: none;
        appearance: none;
        height: 5px;
        border-radius: 9999px;
        background: #E5E7EB;
        outline: none;
        cursor: pointer;
    }
    input[type="range"].suasana-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 1px solid rgba(0, 0, 0, 0.08);
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        cursor: pointer;
        transition: transform 0.15s ease;
    }
    input[type="range"].suasana-slider::-webkit-slider-thumb:hover {
        transform: scale(1.12);
    }
    input[type="range"].suasana-slider::-moz-range-thumb {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 1px solid rgba(0, 0, 0, 0.08);
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        cursor: pointer;
    }
</style>

<section id="tab-musik" class="tab-content hidden space-y-5 sm:space-y-6 transition-all">
    <!-- Probe Warna Tema Aktif -->
    <span id="musik-theme-probe" class="hidden bg-terracotta-500"></span>

    <!-- HERO BANNER SERAGAM DENGAN MASKOT SORA DI KANAN -->
    <div id="musik-hero-banner"
         class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-terracotta-50/90 via-ivory-50/95 to-white border border-terracotta-200/70 px-5 py-6 sm:px-9 sm:py-8 shadow-[0_2px_14px_rgba(0,0,0,0.02)]">
        <div class="pointer-events-none absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-terracotta-500/[0.07] blur-2xl"></div>
        <div class="pointer-events-none absolute -left-12 -top-12 w-64 h-64 rounded-full bg-sage-500/[0.05] blur-2xl"></div>

        <div class="relative z-10 flex flex-col-reverse md:flex-row items-center justify-between gap-5 md:gap-8">
            <!-- KOLOM KIRI: JUDUL & DESKRIPSI -->
            <div class="flex-1 min-w-0 space-y-2 text-center md:text-left">
                <span class="page-kicker text-terracotta-600">
                    DENGARKAN YANG KAMU BUTUHKAN
                </span>
                <h1 class="page-title text-stone-900">
                    Musik Relaksasi
                </h1>
                <p class="page-subtitle text-stone-600 max-w-2xl">
                    Pilih ritme yang menemanimu bernapas, fokus, atau beristirahat sejenak.
                </p>
            </div>

            <!-- KOLOM KANAN: MASKOT SORA 3D (Tanpa Terpotong Lingkaran) -->
                <div class="flex-shrink-0 flex items-center justify-center relative py-1">
                    <div class="relative w-32 h-32 sm:w-44 sm:h-44 flex items-center justify-center">
                        <div aria-hidden="true"
                            class="absolute inset-2 sm:inset-2.5 rounded-full bg-gradient-to-br from-terracotta-100/85 via-amber-50/90 to-white border border-white/90 shadow-inner"></div>
                        <img src="assets/sora_3d_music.png"
                            onerror="this.onerror=null;this.src='assets/sora_3d_music.jpg';"
                            alt="Sora Musik Relaksasi"
                            class="relative z-10 w-full h-full object-contain scale-105 animate-float drop-shadow-[0_12px_18px_rgba(217,93,57,0.22)] select-none">
                    </div>
                </div>
        </div>
    </div>

    <!-- SUB-HEADER FOLDER SUASANA -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2.5 pt-0.5">
        <div class="space-y-0.5">
            <h2 class="section-title text-stone-800">
                Jelajahi suasana
            </h2>
            <p class="section-subtitle text-stone-500">
                Pilih kategori yang cocok dengan kebutuhanmu saat ini.
            </p>
        </div>

        <button type="button"
                id="btn-back-all-folders"
                onclick="closeMusicFolder()"
                class="hidden self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-stone-200 hover:border-terracotta-500 text-xs font-extrabold text-stone-700 hover:text-terracotta-500 shadow-2xs transition cursor-pointer min-h-0">
            <span>← Semua Suasana</span>
        </button>
    </div>

    <!-- GRID 8 FOLDER SUASANA (2 Kolom di HP, 4 Kolom di Desktop) -->
    <div id="music-folders-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
        <?php foreach ($musicCategories as $slug => $cat): ?>
            <?php $trackCount = count($cat['tracks']); ?>
            <button type="button"
                    onclick="openMusicFolder('<?= htmlspecialchars($slug) ?>')"
                    data-folder-card="<?= htmlspecialchars($slug) ?>"
                    class="music-folder-card group relative h-32 sm:h-44 rounded-2xl sm:rounded-[22px] overflow-hidden text-left shadow-sm hover:shadow-xl active:scale-[0.98] transition-all duration-300 cursor-pointer focus:outline-none bg-gradient-to-br <?= htmlspecialchars($cat['gradient']) ?>">

                <!-- Gambar Latar Suasana -->
                <img src="<?= htmlspecialchars($cat['cover']) ?>"
                     onerror="this.style.display='none';"
                     alt="<?= htmlspecialchars($cat['title']) ?>"
                     loading="lazy"
                     class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">

                <!-- Overlay Gradasi Gelap agar Teks Putih Tajam -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/10 group-hover:from-black/85 transition-colors"></div>

                <!-- Konten Kartu Folder -->
                <div class="relative z-10 h-full p-3.5 sm:p-5 flex flex-col justify-end">
                    <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-semibold text-white/90">
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-white/90 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13"/>
                            <circle cx="6" cy="18" r="3"/>
                            <circle cx="18" cy="16" r="3"/>
                        </svg>
                        <span><?= $trackCount ?> Lagu</span>
                    </span>
                    <h3 class="text-base sm:text-xl font-extrabold text-white tracking-tight mt-0.5 leading-snug truncate">
                        <?= htmlspecialchars($cat['title']) ?>
                    </h3>
                </div>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- PANEL ISI FOLDER YANG DIPILIH -->
    <div id="music-folder-detail" class="hidden surface-card rounded-3xl p-4 sm:p-7 space-y-4 sm:space-y-5 animate-modal">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 pb-4 border-b border-stone-200/70">
            <div class="flex items-start sm:items-center gap-3 min-w-0">
                <img id="folder-detail-thumb"
                     src=""
                     alt=""
                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover bg-stone-200 flex-shrink-0 shadow-xs">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span id="folder-detail-count" class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-terracotta-50 text-terracotta-600 border border-terracotta-100">
                            3 LAGU
                        </span>
                        <span class="text-[11px] font-semibold text-stone-400">Folder Suasana</span>
                    </div>
                    <h3 id="folder-detail-title" class="section-title text-stone-800 mt-1">
                        Alam
                    </h3>
                    <p id="folder-detail-subtitle" class="section-subtitle text-stone-500 mt-0.5">
                        Suara hujan, aliran sungai, dan angin pegunungan.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="button"
                        onclick="playCurrentFolderAll()"
                        class="flex-1 sm:flex-initial justify-center inline-flex items-center gap-2 bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white font-bold text-xs px-5 py-2.5 rounded-full shadow-xs transition cursor-pointer min-h-0">
                    <span>▶ Putar Semua</span>
                </button>
                <button type="button"
                        onclick="closeMusicFolder()"
                        class="px-4 py-2.5 rounded-full border border-stone-200 hover:bg-stone-50 text-xs font-bold text-stone-600 transition cursor-pointer min-h-0">
                    Tutup
                </button>
            </div>
        </div>

        <!-- Daftar Lagu dalam Folder -->
        <div id="folder-tracks-list" class="space-y-2.5"></div>
    </div>
</section>

<!-- BOTTOM MUSIC PLAYER BAR (DOCKED FIXED & RINGKAS DI MOBILE) -->
<div id="suasana-player-bar"
     class="hidden fixed bottom-16 md:bottom-0 left-0 md:left-64 lg:left-72 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-stone-200/90 shadow-[0_-6px_24px_rgba(0,0,0,0.05)] pl-3.5 sm:pl-6 lg:pl-8 pr-3.5 sm:pr-6 md:pr-24 py-2 sm:py-3 transition-all">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-2 sm:gap-3 md:gap-5">

        <!-- KIRI: Cover Persegi Rounded + Judul + Kategori + Keterangan Sumber -->
        <div class="flex items-center gap-2.5 sm:gap-3.5 min-w-0 w-full md:w-[270px] lg:w-[320px] flex-shrink-0">
            <img id="sp-cover"
                 src=""
                 alt="Cover Lagu"
                 class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl object-cover bg-stone-200 flex-shrink-0 shadow-2xs">
            <div class="min-w-0 flex-1">
                <h4 id="sp-title" class="text-xs sm:text-sm font-extrabold text-stone-800 truncate leading-snug">
                    Hujan Rintik & Guntur Jauh
                </h4>
                <p id="sp-category-text" class="text-[11px] sm:text-xs font-semibold text-stone-600 truncate leading-tight mt-0.5">
                    Alam
                </p>
                <p id="sp-source-text" class="hidden sm:block text-[11px] text-stone-400 truncate leading-tight mt-0.5">
                    Sora Soundscape • hujan hutan
                </p>
            </div>

            <!-- Tombol Tutup Khusus Mobile -->
            <button type="button"
                    onclick="stopSuasanaPlayback()"
                    aria-label="Tutup Pemutar"
                    class="md:hidden text-stone-500 hover:text-stone-800 bg-stone-100 p-1.5 rounded-full min-h-0 flex-shrink-0 cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- TENGAH: Kontrol (Shuffle, Prev, Play/Pause Bulat, Next, Repeat) + Progress Scrubber -->
        <div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-5 flex-1 w-full max-w-2xl">
            <!-- 5 Tombol Transport -->
            <div class="flex items-center justify-center gap-3 sm:gap-4 flex-shrink-0">
                <!-- Shuffle -->
                <button type="button"
                        id="sp-shuffle-btn"
                        onclick="toggleShuffleSuasana()"
                        title="Acak Lagu (Shuffle)"
                        class="text-stone-500 hover:text-stone-800 p-1 sm:p-1.5 rounded-full transition min-h-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="16 3 21 3 21 8"/>
                        <line x1="4" y1="20" x2="21" y2="3"/>
                        <polyline points="21 16 21 21 16 21"/>
                        <line x1="15" y1="15" x2="21" y2="21"/>
                        <line x1="4" y1="4" x2="9" y2="9"/>
                    </svg>
                </button>

                <!-- Previous -->
                <button type="button"
                        onclick="playPrevSuasanaTrack()"
                        title="Sebelumnya"
                        class="text-stone-700 hover:text-stone-900 p-1 sm:p-1.5 rounded-full transition min-h-0 cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <line x1="6" y1="5" x2="6" y2="19" stroke-linecap="round"/>
                        <polygon points="18 5 8 12 18 19 18 5" stroke-linejoin="round"/>
                    </svg>
                </button>

                <!-- Play / Pause Bulat -->
                <button type="button"
                        id="sp-toggle-btn"
                        onclick="toggleSuasanaPlayback()"
                        title="Putar / Jeda"
                        class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white shadow-md flex items-center justify-center transition min-h-0 cursor-pointer">
                    <svg id="sp-icon-pause" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                        <rect x="6" y="5" width="4" height="14" rx="1"/>
                        <rect x="14" y="5" width="4" height="14" rx="1"/>
                    </svg>
                    <svg id="sp-icon-play" class="hidden w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="currentColor">
                        <polygon points="6 4 20 12 6 20 6 4"/>
                    </svg>
                </button>

                <!-- Next -->
                <button type="button"
                        onclick="playNextSuasanaTrack()"
                        title="Berikutnya"
                        class="text-stone-700 hover:text-stone-900 p-1 sm:p-1.5 rounded-full transition min-h-0 cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <polygon points="6 5 16 12 6 19 6 5" stroke-linejoin="round"/>
                        <line x1="18" y1="5" x2="18" y2="19" stroke-linecap="round"/>
                    </svg>
                </button>

                <!-- Repeat -->
                <button type="button"
                        id="sp-repeat-btn"
                        onclick="toggleRepeatSuasana()"
                        title="Ulangi Lagu (Repeat)"
                        class="text-stone-500 hover:text-stone-800 p-1 sm:p-1.5 rounded-full transition min-h-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="17 1 21 5 17 9"/>
                        <path d="M3 11V9a4 4 0 0 1 4-4h14"/>
                        <polyline points="7 23 3 19 7 15"/>
                        <path d="M21 13v2a4 4 0 0 1-4 4H3"/>
                    </svg>
                </button>
            </div>

            <!-- Bar Durasi & Scrubber -->
            <div class="flex items-center gap-2 sm:gap-2.5 w-full flex-1">
                <span id="sp-current-time" class="text-[11px] sm:text-xs font-medium text-stone-500 tabular-nums w-9 sm:w-10 text-right flex-shrink-0">
                    0:00
                </span>
                <input type="range"
                       id="sp-progress-slider"
                       min="0"
                       max="100"
                       value="0"
                       oninput="seekSuasanaTrack(this.value)"
                       aria-label="Progres Lagu"
                       class="suasana-slider w-full flex-1">
                <span id="sp-total-time" class="text-[11px] sm:text-xs font-medium text-stone-500 tabular-nums w-9 sm:w-10 flex-shrink-0">
                    5:20
                </span>
            </div>
        </div>

        <!-- KANAN: Speaker + Volume Slider + Tombol Tutup (X) -->
        <div class="hidden md:flex items-center justify-end gap-3 flex-shrink-0">
            <button type="button"
                    id="sp-mute-btn"
                    onclick="toggleMuteSuasana()"
                    title="Bisukan / Suarakan"
                    class="text-stone-500 hover:text-stone-800 p-1 min-h-0 cursor-pointer">
                <svg id="sp-vol-icon-on" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" stroke-linejoin="round"/>
                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07" stroke-linecap="round"/>
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14" stroke-linecap="round"/>
                </svg>
                <svg id="sp-vol-icon-off" class="hidden w-4 h-4 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" stroke-linejoin="round"/>
                    <line x1="23" y1="9" x2="17" y2="15" stroke-linecap="round"/>
                    <line x1="17" y1="9" x2="23" y2="15" stroke-linecap="round"/>
                </svg>
            </button>

            <input type="range"
                   id="sp-volume"
                   min="0"
                   max="100"
                   value="70"
                   oninput="setSuasanaVolume(this.value)"
                   aria-label="Volume"
                   class="suasana-slider w-24">

            <button type="button"
                    onclick="stopSuasanaPlayback()"
                    title="Tutup Pemutar"
                    aria-label="Tutup Pemutar"
                    class="text-stone-500 hover:text-stone-900 bg-stone-100/80 hover:bg-stone-200/80 p-2 ml-1 rounded-full transition min-h-0 cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

    </div>
</div>

<script>
(function () {
    const MUSIC_CATALOG = <?= json_encode($musicCategories, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    let activeFolderSlug = null;
    let activeTrackId    = null;
    let isPlaying        = false;
    let isShuffle        = false;
    let isRepeat         = false;
    let isMuted          = false;
    let elapsedSeconds   = 0;
    let clockInterval    = null;
    let masterVolume     = 0.70;
    let previousVolume   = 0.70;

    // Web Audio Studio Engine (Reverb + Warm Mastering + 28 Komposisi Unik)
    let audioCtx         = null;
    let masterGain       = null;
    let dryBus           = null;
    let reverbBus        = null;
    let reverbConvolver  = null;
    let activeNodes      = [];
    let activeTimers     = [];
    let elevatedWidgets  = [];

    // Angkat widget mengambang (maskot rubah pojok kanan bawah) agar tidak bertabrakan dengan player bar
    function syncFloatingWidgetsWithPlayer(isPlayerOpen) {
        const tabSection = document.getElementById('tab-musik');
        if (tabSection) {
            tabSection.classList.toggle('pb-28', isPlayerOpen);
        }

        if (!isPlayerOpen) {
            elevatedWidgets.forEach(item => {
                item.el.style.transform = item.origTransform || '';
            });
            elevatedWidgets = [];
            return;
        }

        const bar = document.getElementById('suasana-player-bar');
        const vw  = window.innerWidth;
        const vh  = window.innerHeight;
        const offsetPx = vw < 768 ? 118 : 84;

        document.querySelectorAll('body *').forEach(el => {
            if (!el || el === bar || bar?.contains(el)) return;
            const style = window.getComputedStyle(el);
            if (style.position !== 'fixed') return;

            const rect = el.getBoundingClientRect();
            if (rect.width === 0 || rect.height === 0 || rect.width > 220 || rect.height > 220) return;

            const distBottom = vh - rect.bottom;
            const distRight  = vw - rect.right;
            if (distBottom >= -10 && distBottom <= 95 && distRight >= -10 && distRight <= 95) {
                if (!elevatedWidgets.some(w => w.el === el)) {
                    elevatedWidgets.push({ el, origTransform: el.style.transform });
                    el.style.transition = 'transform 0.25s ease';
                    el.style.transform = `translateY(-${offsetPx}px)`;
                }
            }
        });
    }

    function getThemePrimaryColor() {
        const probe = document.getElementById('musik-theme-probe');
        if (!probe) return 'rgb(217, 93, 57)';
        const bg = window.getComputedStyle(probe).backgroundColor;
        return (bg && bg !== 'rgba(0, 0, 0, 0)' && bg !== 'transparent') ? bg : 'rgb(217, 93, 57)';
    }

    function paintSliderTrack(sliderEl, percent) {
        if (!sliderEl) return;
        const pct = Math.max(0, Math.min(100, Number(percent) || 0));
        const activeColor = getThemePrimaryColor();
        sliderEl.style.background = `linear-gradient(to right, ${activeColor} 0%, ${activeColor} ${pct}%, #E5E7EB ${pct}%, #E5E7EB 100%)`;
    }

    function refreshAllSlidersColor() {
        const progSlider = document.getElementById('sp-progress-slider');
        const volSlider  = document.getElementById('sp-volume');
        if (progSlider) paintSliderTrack(progSlider, progSlider.value);
        if (volSlider)  paintSliderTrack(volSlider, volSlider.value);
    }

    function cleanupAudioEngine() {
        activeTimers.forEach(id => clearInterval(id));
        activeTimers = [];

        activeNodes.forEach(node => {
            try { if (typeof node.stop === 'function') node.stop(); } catch (e) {}
            try { if (typeof node.disconnect === 'function') node.disconnect(); } catch (e) {}
        });
        activeNodes = [];
    }

    function buildStudioReverb(ctx) {
        const length = Math.floor(ctx.sampleRate * 2.6);
        const impulse = ctx.createBuffer(2, length, ctx.sampleRate);
        for (let ch = 0; ch < 2; ch++) {
            const data = impulse.getChannelData(ch);
            for (let i = 0; i < length; i++) {
                const decay = Math.pow(1 - i / length, 2.4);
                data[i] = (Math.random() * 2 - 1) * decay;
            }
        }
        const conv = ctx.createConvolver();
        conv.buffer = impulse;
        return conv;
    }

    function createNoiseBuffer(ctx, color) {
        const bufferSize = ctx.sampleRate * 4;
        const buffer = ctx.createBuffer(2, bufferSize, ctx.sampleRate);
        for (let ch = 0; ch < 2; ch++) {
            const output = buffer.getChannelData(ch);
            if (color === 'brown') {
                let lastOut = 0.0;
                for (let i = 0; i < bufferSize; i++) {
                    const white = Math.random() * 2 - 1;
                    output[i] = (lastOut + 0.02 * white) / 1.02;
                    lastOut = output[i];
                    output[i] *= 2.6;
                }
            } else {
                let b0 = 0, b1 = 0, b2 = 0, b3 = 0, b4 = 0, b5 = 0, b6 = 0;
                for (let i = 0; i < bufferSize; i++) {
                    const white = Math.random() * 2 - 1;
                    b0 = 0.99886 * b0 + white * 0.0555179;
                    b1 = 0.99332 * b1 + white * 0.0750759;
                    b2 = 0.96900 * b2 + white * 0.1538520;
                    b3 = 0.86650 * b3 + white * 0.3104856;
                    b4 = 0.55000 * b4 + white * 0.5329522;
                    b5 = -0.7616 * b5 - white * 0.0168980;
                    output[i] = (b0 + b1 + b2 + b3 + b4 + b5 + b6 + white * 0.5362) * 0.08;
                    b6 = white * 0.115926;
                }
            }
        }
        return buffer;
    }

    function playWarmPiano(freq, duration, velocity, wetness, panVal) {
        if (!audioCtx || !dryBus) return;
        const now = audioCtx.currentTime;
        const vel = Math.max(0.005, Math.min(0.35, velocity || 0.12));

        const filter = audioCtx.createBiquadFilter();
        filter.type = 'lowpass';
        filter.frequency.setValueAtTime(Math.min(2600, freq * 5.2), now);
        filter.frequency.exponentialRampToValueAtTime(Math.max(320, freq * 1.6), now + duration);

        const env = audioCtx.createGain();
        env.gain.setValueAtTime(0.0001, now);
        env.gain.linearRampToValueAtTime(vel, now + 0.025);
        env.gain.exponentialRampToValueAtTime(vel * 0.42, now + 0.45);
        env.gain.exponentialRampToValueAtTime(0.0001, now + duration);

        const panner = audioCtx.createStereoPanner ? audioCtx.createStereoPanner() : null;
        if (panner) panner.pan.setValueAtTime(panVal || 0, now);

        const osc1 = audioCtx.createOscillator();
        const osc2 = audioCtx.createOscillator();
        const g2   = audioCtx.createGain();
        osc1.type = 'triangle';
        osc1.frequency.setValueAtTime(freq, now);
        osc2.type = 'sine';
        osc2.frequency.setValueAtTime(freq * 2, now);
        g2.gain.setValueAtTime(0.22, now);

        osc1.connect(filter);
        osc2.connect(g2);
        g2.connect(filter);
        filter.connect(env);

        if (panner) {
            env.connect(panner);
            panner.connect(dryBus);
            if (reverbBus && wetness > 0) {
                const wetSend = audioCtx.createGain();
                wetSend.gain.setValueAtTime(wetness, now);
                panner.connect(wetSend);
                wetSend.connect(reverbBus);
                activeNodes.push(wetSend);
            }
            activeNodes.push(panner);
        } else {
            env.connect(dryBus);
        }

        osc1.start(now);
        osc2.start(now);
        osc1.stop(now + duration + 0.08);
        osc2.stop(now + duration + 0.08);
        activeNodes.push(osc1, osc2, g2, filter, env);
    }

    function playLegatoPad(freqs, duration, gainVal, cutoffHz, waveType) {
        if (!audioCtx || !dryBus) return;
        const now = audioCtx.currentTime;
        const attack = Math.min(1.6, duration * 0.32);
        const release = Math.min(2.2, duration * 0.42);

        freqs.forEach((f, idx) => {
            [-4, 4].forEach((detuneCents, side) => {
                const osc = audioCtx.createOscillator();
                const filter = audioCtx.createBiquadFilter();
                const env = audioCtx.createGain();
                const pan = audioCtx.createStereoPanner ? audioCtx.createStereoPanner() : null;

                osc.type = waveType || 'sawtooth';
                osc.frequency.setValueAtTime(f, now);
                osc.detune.setValueAtTime(detuneCents + (idx * 1.5), now);

                filter.type = 'lowpass';
                filter.frequency.setValueAtTime(cutoffHz || 620, now);

                const peak = (gainVal || 0.04) / freqs.length;
                env.gain.setValueAtTime(0.0001, now);
                env.gain.linearRampToValueAtTime(peak, now + attack);
                env.gain.setValueAtTime(peak * 0.9, now + Math.max(attack, duration - release));
                env.gain.exponentialRampToValueAtTime(0.0001, now + duration);

                osc.connect(filter);
                filter.connect(env);
                if (pan) {
                    pan.pan.setValueAtTime(side === 0 ? -0.35 : 0.35, now);
                    env.connect(pan);
                    pan.connect(dryBus);
                    if (reverbBus) pan.connect(reverbBus);
                    activeNodes.push(pan);
                } else {
                    env.connect(dryBus);
                }

                osc.start(now);
                osc.stop(now + duration + 0.1);
                activeNodes.push(osc, filter, env);
            });
        });
    }

    function playBellOrPluck(freq, duration, gainVal, overtoneRatio, overtoneGain) {
        if (!audioCtx || !dryBus) return;
        const now = audioCtx.currentTime;

        const oscMain = audioCtx.createOscillator();
        const envMain = audioCtx.createGain();
        oscMain.type = 'sine';
        oscMain.frequency.setValueAtTime(freq, now);

        envMain.gain.setValueAtTime(0.0001, now);
        envMain.gain.linearRampToValueAtTime(gainVal, now + 0.018);
        envMain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

        oscMain.connect(envMain);
        envMain.connect(dryBus);
        if (reverbBus) envMain.connect(reverbBus);

        oscMain.start(now);
        oscMain.stop(now + duration + 0.05);
        activeNodes.push(oscMain, envMain);

        if (overtoneRatio) {
            const oscOver = audioCtx.createOscillator();
            const envOver = audioCtx.createGain();
            oscOver.type = 'sine';
            oscOver.frequency.setValueAtTime(freq * overtoneRatio, now);
            envOver.gain.setValueAtTime(0.0001, now);
            envOver.gain.linearRampToValueAtTime(overtoneGain || gainVal * 0.25, now + 0.015);
            envOver.gain.exponentialRampToValueAtTime(0.0001, now + duration * 0.65);
            oscOver.connect(envOver);
            envOver.connect(dryBus);
            if (reverbBus) envOver.connect(reverbBus);
            oscOver.start(now);
            oscOver.stop(now + duration * 0.7);
            activeNodes.push(oscOver, envOver);
        }
    }

    function attachNatureLayer(mode, level) {
        if (!audioCtx || !dryBus) return;
        const src = audioCtx.createBufferSource();
        src.buffer = createNoiseBuffer(audioCtx, (mode === 'ocean' || mode === 'brown') ? 'brown' : 'pink');
        src.loop = true;

        const filter = audioCtx.createBiquadFilter();
        const gain   = audioCtx.createGain();
        gain.gain.value = level || 0.25;

        if (mode === 'rain') {
            filter.type = 'bandpass';
            filter.frequency.value = 1350;
            filter.Q.value = 0.55;
        } else if (mode === 'river') {
            filter.type = 'bandpass';
            filter.frequency.value = 680;
            filter.Q.value = 0.85;
            const lfo = audioCtx.createOscillator();
            const lfoG = audioCtx.createGain();
            lfo.frequency.value = 0.35;
            lfoG.gain.value = 170;
            lfo.connect(lfoG);
            lfoG.connect(filter.frequency);
            lfo.start();
            activeNodes.push(lfo, lfoG);
        } else if (mode === 'ocean') {
            filter.type = 'lowpass';
            filter.frequency.value = 460;
            gain.gain.value = level * 0.65;
            const waveLfo = audioCtx.createOscillator();
            const waveGain = audioCtx.createGain();
            waveLfo.frequency.value = 0.11;
            waveGain.gain.value = level * 0.55;
            waveLfo.connect(waveGain);
            waveGain.connect(gain.gain);
            waveLfo.start();
            activeNodes.push(waveLfo, waveGain);
        } else if (mode === 'brown') {
            filter.type = 'lowpass';
            filter.frequency.value = 260;
        } else {
            filter.type = 'lowpass';
            filter.frequency.value = 520;
        }

        src.connect(filter);
        filter.connect(gain);
        gain.connect(dryBus);
        src.start();
        activeNodes.push(src, filter, gain);
    }

    function startTrackEngine(engineId) {
        cleanupAudioEngine();

        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return;

        if (!audioCtx) {
            audioCtx = new AudioContextClass();
            reverbConvolver = buildStudioReverb(audioCtx);
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }

        masterGain = audioCtx.createGain();
        const effectiveVol = isMuted ? 0 : masterVolume;
        masterGain.gain.setValueAtTime(effectiveVol * 0.68, audioCtx.currentTime);
        masterGain.connect(audioCtx.destination);

        dryBus = audioCtx.createGain();
        dryBus.gain.setValueAtTime(0.85, audioCtx.currentTime);
        dryBus.connect(masterGain);

        reverbBus = audioCtx.createGain();
        reverbBus.gain.setValueAtTime(0.45, audioCtx.currentTime);
        reverbBus.connect(reverbConvolver);
        reverbConvolver.connect(masterGain);

        activeNodes.push(masterGain, dryBus, reverbBus);

        // 1. ALAM
        if (engineId === 'alam_rain_thunder') {
            attachNatureLayer('rain', 0.34);
            attachNatureLayer('brown', 0.14);
            let tick = 0;
            const t = setInterval(() => {
                if (!isPlaying) return;
                tick++;
                if (Math.random() > 0.3) playBellOrPluck(1100 + Math.random() * 900, 0.25, 0.025, 1.5, 0.01);
                if (tick % 18 === 0) playLegatoPad([55, 73.42], 5.5, 0.14, 160, 'sawtooth');
            }, 600);
            activeTimers.push(t);

        } else if (engineId === 'alam_river_birds') {
            attachNatureLayer('river', 0.36);
            const birdMotifs = [
                [1318.5, 1567.98, 1760],
                [1567.98, 1396.91, 1174.66],
                [1760, 1975.53, 1567.98]
            ];
            let idx = 0;
            const t = setInterval(() => {
                if (!isPlaying) return;
                const motif = birdMotifs[idx % birdMotifs.length];
                idx++;
                motif.forEach((f, i) => {
                    setTimeout(() => {
                        if (isPlaying) playBellOrPluck(f, 0.32, 0.028, 2.0, 0.008);
                    }, i * 190);
                });
            }, 3400);
            activeTimers.push(t);

        } else if (engineId === 'alam_ocean_breeze') {
            attachNatureLayer('ocean', 0.46);
            const windNotes = [392.00, 440.00, 523.25, 587.33, 659.25];
            const t = setInterval(() => {
                if (!isPlaying) return;
                const f = windNotes[Math.floor(Math.random() * windNotes.length)];
                playBellOrPluck(f, 3.4, 0.035, 2.4, 0.012);
            }, 2900);
            activeTimers.push(t);

        // 2. FOKUS
        } else if (engineId === 'fokus_alpha_keys') {
            if (audioCtx.createStereoPanner) {
                [200, 210].forEach((freq, i) => {
                    const osc = audioCtx.createOscillator();
                    const g   = audioCtx.createGain();
                    const pan = audioCtx.createStereoPanner();
                    osc.type = 'sine';
                    osc.frequency.value = freq;
                    g.gain.value = 0.045;
                    pan.pan.value = i === 0 ? -0.85 : 0.85;
                    osc.connect(g);
                    g.connect(pan);
                    pan.connect(dryBus);
                    osc.start();
                    activeNodes.push(osc, g, pan);
                });
            }
            const chords = [
                [174.61, 220.00, 261.63, 329.63],
                [164.81, 196.00, 246.94, 293.66],
                [146.83, 174.61, 220.00, 261.63],
                [130.81, 196.00, 246.94, 329.63]
            ];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                playLegatoPad(chords[step % chords.length], 4.6, 0.075, 720, 'triangle');
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 4400));

        } else if (engineId === 'fokus_study_rain') {
            attachNatureLayer('rain', 0.14);
            const pattern = [293.66, 349.23, 440.00, 523.25, 440.00, 349.23, 329.63, 440.00];
            const bass    = [146.83, 130.81, 110.00, 130.81];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 4 === 0) playWarmPiano(bass[(step / 4) % bass.length], 3.2, 0.11, 0.4, -0.25);
                playWarmPiano(pattern[step % pattern.length], 1.8, 0.085, 0.45, 0.2);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 750));

        } else if (engineId === 'fokus_deep_brown') {
            attachNatureLayer('brown', 0.48);
            playLegatoPad([65.41, 98.00, 146.83], 999, 0.055, 240, 'sine');

        // 3. KELOLA STRES
        } else if (engineId === 'stres_432_breath') {
            const breathChords = [
                [152.22, 228.33, 304.44, 383.57],
                [128.00, 192.00, 256.00, 383.57]
            ];
            let cycle = 0;
            const run = () => {
                if (!isPlaying) return;
                const ch = breathChords[cycle % breathChords.length];
                cycle++;
                playLegatoPad(ch, 9.6, 0.11, 560, 'sine');
                ch.forEach((f, i) => {
                    setTimeout(() => {
                        if (isPlaying) playBellOrPluck(f * 2, 3.0, 0.035, 2.0, 0.008);
                    }, i * 550);
                });
            };
            run();
            activeTimers.push(setInterval(run, 10000));

        } else if (engineId === 'stres_harp_leaves') {
            attachNatureLayer('soft', 0.12);
            const harpArps = [
                [196.00, 246.94, 293.66, 369.99, 440.00, 369.99, 293.66, 246.94],
                [123.47, 185.00, 246.94, 293.66, 369.99, 293.66, 246.94, 185.00],
                [130.81, 196.00, 246.94, 329.63, 392.00, 329.63, 246.94, 196.00],
                [146.83, 220.00, 293.66, 369.99, 440.00, 369.99, 293.66, 220.00]
            ];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                const bar = harpArps[Math.floor(step / 8) % harpArps.length];
                playBellOrPluck(bar[step % 8], 2.8, 0.075, 2.0, 0.015);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 540));

        } else if (engineId === 'stres_cello_pad') {
            const celloNotes = [174.61, 196.00, 220.00, 261.63, 233.08, 220.00, 196.00, 174.61];
            const padChords  = [
                [87.31, 130.81, 174.61],
                [116.54, 174.61, 220.00]
            ];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 4 === 0) playLegatoPad(padChords[(step / 4) % padChords.length], 8.2, 0.08, 450, 'sine');
                playLegatoPad([celloNotes[step % celloNotes.length]], 2.3, 0.075, 580, 'sawtooth');
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 2100));

        // 4. KLASIK
        } else if (engineId === 'klasik_adagio_dm') {
            const chords = [
                [73.42, 146.83, 220.00, 293.66],
                [116.54, 174.61, 233.08, 293.66],
                [87.31, 174.61, 220.00, 261.63],
                [65.41, 130.81, 196.00, 261.63]
            ];
            const violinLead = [587.33, 659.25, 698.46, 587.33, 523.25, 440.00, 523.25, 587.33];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 2 === 0) playLegatoPad(chords[(step / 2) % chords.length], 4.8, 0.085, 680, 'sawtooth');
                playLegatoPad([violinLead[step % violinLead.length]], 2.5, 0.055, 1150, 'sawtooth');
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 2300));

        } else if (engineId === 'klasik_nocturne_g') {
            const waltzChords = [
                [98.00, 196.00, 246.94, 293.66],
                [82.41, 164.81, 196.00, 246.94],
                [65.41, 130.81, 196.00, 261.63],
                [73.42, 146.83, 220.00, 293.66]
            ];
            const melody = [392.00, 493.88, 587.33, 659.25, 587.33, 493.88, 440.00, 392.00];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 2 === 0) playLegatoPad(waltzChords[(step / 2) % waltzChords.length], 4.2, 0.08, 720, 'sawtooth');
                playWarmPiano(melody[step % melody.length], 2.4, 0.075, 0.55, 0.15);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 1900));

        } else if (engineId === 'klasik_harp_elegy') {
            const arpNotes = [220.00, 261.63, 329.63, 440.00, 392.00, 329.63, 261.63, 246.94];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 8 === 0) {
                    const isAm = (step / 8) % 2 === 0;
                    playLegatoPad(isAm ? [110, 164.81, 220] : [87.31, 130.81, 174.61], 5.2, 0.07, 560, 'sawtooth');
                }
                playBellOrPluck(arpNotes[step % arpNotes.length], 2.5, 0.07, 2.0, 0.015);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 620));

        // 5. MEDITASI
        } else if (engineId === 'meditasi_tibetan_bowl') {
            playLegatoPad([136.10, 204.15], 999, 0.08, 340, 'sine');
            const bowls = [272.20, 408.30, 544.40];
            let idx = 0;
            const strike = () => {
                if (!isPlaying) return;
                playBellOrPluck(bowls[idx % bowls.length], 6.5, 0.12, 2.756, 0.032);
                idx++;
            };
            strike();
            activeTimers.push(setInterval(strike, 6200));

        } else if (engineId === 'meditasi_rain_chimes') {
            attachNatureLayer('rain', 0.22);
            playLegatoPad([82.41, 164.81, 246.94], 999, 0.06, 360, 'sine');
            const chimes = [493.88, 587.33, 659.25, 739.99, 987.77];
            const run = () => {
                if (!isPlaying) return;
                playBellOrPluck(chimes[Math.floor(Math.random() * chimes.length)], 4.5, 0.055, 3.0, 0.012);
            };
            run();
            activeTimers.push(setInterval(run, 3600));

        } else if (engineId === 'meditasi_528_crystal') {
            playLegatoPad([132.00, 264.00, 528.00], 999, 0.075, 650, 'sine');
            const shimmer = [528.00, 660.00, 792.00, 1056.00];
            let idx = 0;
            const run = () => {
                if (!isPlaying) return;
                playBellOrPluck(shimmer[idx % shimmer.length], 5.2, 0.05, 2.0, 0.01);
                idx++;
            };
            run();
            activeTimers.push(setInterval(run, 4200));

        } else if (engineId === 'meditasi_zen_bell') {
            attachNatureLayer('soft', 0.09);
            const strikeZen = () => {
                if (!isPlaying) return;
                playBellOrPluck(329.63, 9.0, 0.13, 2.52, 0.035);
            };
            strikeZen();
            activeTimers.push(setInterval(strikeZen, 14000));

        // 6. PIANO
        } else if (engineId === 'piano_1_cmaj') {
            const bassSeq = [130.81, 110.00, 87.31, 98.00];
            const arpSeq  = [
                [261.63, 329.63, 392.00, 329.63],
                [220.00, 261.63, 329.63, 261.63],
                [174.61, 220.00, 261.63, 220.00],
                [196.00, 246.94, 293.66, 246.94]
            ];
            const lead = [659.25, 0, 587.33, 523.25, 493.88, 0, 523.25, 587.33, 523.25, 0, 440.00, 392.00, 440.00, 0, 493.88, 0];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                const bar = Math.floor(step / 4) % 4;
                if (step % 4 === 0) playWarmPiano(bassSeq[bar], 3.4, 0.12, 0.45, -0.3);
                playWarmPiano(arpSeq[bar][step % 4], 2.0, 0.075, 0.5, -0.1);
                const mel = lead[step % lead.length];
                if (mel > 0) playWarmPiano(mel, 2.8, 0.115, 0.55, 0.25);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 680));

        } else if (engineId === 'piano_2_gmaj') {
            const bars = [
                [196.00, 293.66, 392.00, 493.88, 587.33, 493.88],
                [164.81, 246.94, 329.63, 392.00, 493.88, 392.00],
                [130.81, 196.00, 261.63, 329.63, 440.00, 329.63],
                [146.83, 220.00, 293.66, 369.99, 440.00, 369.99]
            ];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                const bar = bars[Math.floor(step / 6) % bars.length];
                const pos = step % 6;
                playWarmPiano(bar[pos], pos === 0 ? 3.5 : 2.1, pos === 0 ? 0.12 : 0.09, 0.5, (pos - 2.5) * 0.12);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 560));

        } else if (engineId === 'piano_3_dmin') {
            attachNatureLayer('rain', 0.12);
            const chords = [
                [146.83, 220.00, 261.63, 349.23],
                [116.54, 174.61, 233.08, 293.66],
                [98.00,  146.83, 196.00, 233.08],
                [110.00, 164.81, 220.00, 277.18]
            ];
            const melody = [523.25, 440.00, 392.00, 349.23, 329.63, 349.23, 440.00, 293.66];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 2 === 0) {
                    const ch = chords[(step / 2) % chords.length];
                    ch.forEach((f, i) => playWarmPiano(f, 3.8, 0.065, 0.6, -0.2 + i * 0.1));
                }
                playWarmPiano(melody[step % melody.length], 3.0, 0.10, 0.65, 0.25);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 1450));

        } else if (engineId === 'piano_4_fmaj') {
            const ostinato = [349.23, 440.00, 523.25, 440.00, 392.00, 440.00, 523.25, 587.33];
            const basses   = [87.31, 110.00, 116.54, 130.81];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 8 === 0) playWarmPiano(basses[(step / 8) % basses.length], 4.2, 0.13, 0.45, -0.35);
                playWarmPiano(ostinato[step % ostinato.length], 1.7, 0.085, 0.5, 0.15);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 520));

        } else if (engineId === 'piano_5_emin') {
            const phrases = [
                [164.81, 246.94, 329.63, 493.88],
                [130.81, 196.00, 329.63, 392.00],
                [146.83, 220.00, 293.66, 369.99],
                [123.47, 185.00, 246.94, 329.63]
            ];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                const p = phrases[step % phrases.length];
                p.forEach((f, idx) => {
                    setTimeout(() => {
                        if (isPlaying) playWarmPiano(f, 4.2, 0.09, 0.7, -0.2 + idx * 0.15);
                    }, idx * 420);
                });
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 3600));

        } else if (engineId === 'piano_6_bbmaj') {
            const waltz = [
                [116.54, 233.08, 293.66],
                [98.00,  196.00, 233.08],
                [77.78,  155.56, 233.08],
                [87.31,  174.61, 261.63]
            ];
            const topNotes = [466.16, 440.00, 392.00, 349.23, 392.00, 466.16, 523.25, 466.16];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                const bar = waltz[Math.floor(step / 3) % waltz.length];
                const beat = step % 3;
                playWarmPiano(bar[beat], beat === 0 ? 3.2 : 1.8, beat === 0 ? 0.115 : 0.07, 0.55, -0.2);
                if (beat === 0) playWarmPiano(topNotes[Math.floor(step / 3) % topNotes.length], 2.9, 0.105, 0.6, 0.25);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 760));

        // 7. RELAKSASI
        } else if (engineId === 'relax_tea_kalimba') {
            const chords = [
                [155.56, 233.08, 311.13, 392.00],
                [130.81, 196.00, 261.63, 311.13],
                [103.83, 155.56, 207.65, 261.63],
                [116.54, 174.61, 233.08, 293.66]
            ];
            const kalimba = [466.16, 523.25, 622.25, 466.16, 392.00, 466.16, 523.25, 392.00];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 4 === 0) playLegatoPad(chords[(step / 4) % chords.length], 4.6, 0.075, 580, 'triangle');
                playBellOrPluck(kalimba[step % kalimba.length], 1.6, 0.07, 3.0, 0.01);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 1050));

        } else if (engineId === 'relax_lake_sunset') {
            attachNatureLayer('river', 0.16);
            const sunsetChords = [
                [174.61, 220.00, 261.63, 329.63],
                [196.00, 246.94, 293.66, 329.63],
                [164.81, 196.00, 246.94, 293.66],
                [110.00, 164.81, 220.00, 261.63]
            ];
            let idx = 0;
            const run = () => {
                if (!isPlaying) return;
                playLegatoPad(sunsetChords[idx % sunsetChords.length], 6.4, 0.095, 520, 'sine');
                idx++;
            };
            run();
            activeTimers.push(setInterval(run, 6000));

        } else if (engineId === 'relax_guitar_flute') {
            const fluteNotes = [440.00, 493.88, 587.33, 659.25, 587.33, 493.88, 440.00, 369.99];
            const harpBase   = [146.83, 220.00, 293.66, 369.99];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                playBellOrPluck(harpBase[step % harpBase.length], 2.4, 0.06, 2.0, 0.01);
                if (step % 2 === 0) playLegatoPad([fluteNotes[(step / 2) % fluteNotes.length]], 2.2, 0.05, 760, 'sine');
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 1100));

        // 8. TIDUR (3 LAGU PENGANTAR TIDUR MUSIKAL)
        } else if (engineId === 'tidur_rain_piano') {
            attachNatureLayer('rain', 0.17);
            const sleepChords = [
                [174.61, 261.63, 349.23],
                [146.83, 220.00, 293.66],
                [116.54, 174.61, 261.63],
                [130.81, 196.00, 261.63]
            ];
            const softMelody = [440.00, 0, 392.00, 349.23, 329.63, 0, 293.66, 349.23, 392.00, 0, 349.23, 261.63, 293.66, 0, 261.63, 0];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                if (step % 4 === 0) {
                    const ch = sleepChords[(step / 4) % sleepChords.length];
                    ch.forEach((f, idx) => {
                        setTimeout(() => {
                            if (isPlaying) playWarmPiano(f, 5.2, 0.068, 0.72, -0.25 + idx * 0.2);
                        }, idx * 240);
                    });
                }
                const note = softMelody[step % softMelody.length];
                if (note > 0) playWarmPiano(note, 3.8, 0.082, 0.75, 0.22);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 1600));

        } else if (engineId === 'tidur_musicbox_night') {
            attachNatureLayer('soft', 0.10);
            const lullaby = [392.00, 392.00, 587.33, 587.33, 659.25, 659.25, 587.33, 0, 523.25, 523.25, 493.88, 493.88, 440.00, 440.00, 392.00, 0];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                const n = lullaby[step % lullaby.length];
                if (n > 0) playBellOrPluck(n, 3.2, 0.055, 2.0, 0.008);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 1350));

        } else {
            attachNatureLayer('soft', 0.11);
            const harpLullaby = [
                [261.63, 329.63, 392.00, 493.88, 392.00, 329.63],
                [220.00, 261.63, 329.63, 392.00, 329.63, 261.63],
                [174.61, 220.00, 261.63, 329.63, 261.63, 220.00],
                [196.00, 246.94, 293.66, 329.63, 293.66, 246.94]
            ];
            let step = 0;
            const run = () => {
                if (!isPlaying) return;
                const bar = harpLullaby[Math.floor(step / 6) % harpLullaby.length];
                const pos = step % 6;
                playBellOrPluck(bar[pos], pos === 0 ? 4.6 : 3.4, pos === 0 ? 0.085 : 0.062, 2.0, 0.012);
                step++;
            };
            run();
            activeTimers.push(setInterval(run, 1150));
        }
    }

    function formatShortTime(sec) {
        const s = Math.max(0, Math.floor(sec));
        const mins = Math.floor(s / 60);
        const secs = String(s % 60).padStart(2, '0');
        return mins + ':' + secs;
    }

    function findTrackById(trackId) {
        for (const slug of Object.keys(MUSIC_CATALOG)) {
            const cat = MUSIC_CATALOG[slug];
            const idx = cat.tracks.findIndex(t => t.id === trackId);
            if (idx !== -1) {
                return { slug, cat, track: cat.tracks[idx], index: idx };
            }
        }
        return null;
    }

    function renderFolderTracks() {
        const listEl = document.getElementById('folder-tracks-list');
        if (!listEl || !activeFolderSlug || !MUSIC_CATALOG[activeFolderSlug]) return;

        const cat = MUSIC_CATALOG[activeFolderSlug];
        listEl.innerHTML = cat.tracks.map((tr, i) => {
            const isCurrent = (tr.id === activeTrackId);
            const activeCardCls = isCurrent
                ? 'bg-terracotta-50/75 border-terracotta-500/40'
                : 'bg-ivory-50/80 hover:bg-terracotta-50/40 border-stone-200/70';

            return `
                <div onclick="playSuasanaTrack('${tr.id}')"
                     class="group flex items-center justify-between gap-3 p-3.5 sm:p-4 rounded-2xl border transition cursor-pointer ${activeCardCls}">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl ${isCurrent ? 'bg-terracotta-500 text-white' : 'bg-white border border-stone-200/80 text-stone-700 group-hover:bg-terracotta-500 group-hover:text-white'} font-extrabold text-xs flex items-center justify-center flex-shrink-0 transition">
                            ${isCurrent && isPlaying ? '❚❚' : (isCurrent ? '▶' : (i + 1))}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                <h4 class="text-xs sm:text-sm font-extrabold ${isCurrent ? 'text-terracotta-600' : 'text-stone-800'} line-clamp-1">
                                    ${tr.title}
                                </h4>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-white border border-stone-200/80 text-stone-500 flex-shrink-0">
                                    ${tr.tag}
                                </span>
                            </div>
                            <p class="text-[11px] sm:text-xs text-stone-500 mt-0.5 line-clamp-1">
                                ${tr.desc}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 flex-shrink-0">
                        <span class="text-xs font-bold text-stone-400 hidden sm:inline tabular-nums">
                            ${tr.duration}
                        </span>
                        <span class="px-3 py-1.5 rounded-full text-[11px] sm:text-xs font-extrabold ${isCurrent && isPlaying ? 'bg-stone-800 text-white' : 'bg-white border border-stone-200 text-stone-700 group-hover:border-terracotta-500 group-hover:text-terracotta-500'} transition">
                            ${isCurrent && isPlaying ? 'Diputar' : 'Putar'}
                        </span>
                    </div>
                </div>
            `;
        }).join('');
    }

    function updatePlayerBarUI() {
        const bar  = document.getElementById('suasana-player-bar');
        const info = findTrackById(activeTrackId);
        if (!bar || !info) return;

        document.getElementById('global-music-player')?.classList.add('hidden');
        bar.classList.remove('hidden');
        syncFloatingWidgetsWithPlayer(true);

        document.getElementById('sp-cover').src = info.cat.cover;
        document.getElementById('sp-title').textContent = info.track.title;
        document.getElementById('sp-category-text').textContent = info.cat.title;
        document.getElementById('sp-source-text').textContent = info.track.source || ('Sora Soundscape • ' + info.cat.title.toLowerCase());

        const iconPause = document.getElementById('sp-icon-pause');
        const iconPlay  = document.getElementById('sp-icon-play');
        if (iconPause && iconPlay) {
            iconPause.classList.toggle('hidden', !isPlaying);
            iconPlay.classList.toggle('hidden', isPlaying);
        }

        const totalSec = info.track.seconds || 300;
        const pct = Math.min(100, Math.round((elapsedSeconds / totalSec) * 100));

        document.getElementById('sp-current-time').textContent = formatShortTime(elapsedSeconds);
        document.getElementById('sp-total-time').textContent   = info.track.duration;

        const progSlider = document.getElementById('sp-progress-slider');
        if (progSlider) {
            progSlider.value = pct;
            paintSliderTrack(progSlider, pct);
        }

        const volSlider = document.getElementById('sp-volume');
        if (volSlider) {
            const volPct = isMuted ? 0 : Math.round(masterVolume * 100);
            volSlider.value = volPct;
            paintSliderTrack(volSlider, volPct);
        }
    }

    window.openMusicFolder = function (slug) {
        const cat = MUSIC_CATALOG[slug];
        if (!cat) return;

        activeFolderSlug = slug;

        document.querySelectorAll('.music-folder-card').forEach(card => {
            if (card.dataset.folderCard === slug) {
                card.classList.add('ring-4', 'ring-terracotta-500/50', 'scale-[1.01]');
            } else {
                card.classList.remove('ring-4', 'ring-terracotta-500/50', 'scale-[1.01]');
            }
        });

        const detailPanel = document.getElementById('music-folder-detail');
        const backBtn     = document.getElementById('btn-back-all-folders');

        document.getElementById('folder-detail-thumb').src = cat.cover;
        document.getElementById('folder-detail-count').textContent = cat.tracks.length + ' LAGU';
        document.getElementById('folder-detail-title').textContent = cat.title;
        document.getElementById('folder-detail-subtitle').textContent = cat.subtitle;

        if (detailPanel) detailPanel.classList.remove('hidden');
        if (backBtn)     backBtn.classList.remove('hidden');

        renderFolderTracks();

        if (detailPanel) {
            detailPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    };

    window.closeMusicFolder = function () {
        activeFolderSlug = null;
        document.querySelectorAll('.music-folder-card').forEach(card => {
            card.classList.remove('ring-4', 'ring-terracotta-500/50', 'scale-[1.01]');
        });
        document.getElementById('music-folder-detail')?.classList.add('hidden');
        document.getElementById('btn-back-all-folders')?.classList.add('hidden');
    };

    window.playSuasanaTrack = function (trackId) {
        const info = findTrackById(trackId);
        if (!info) return;

        if (activeTrackId === trackId && isPlaying) {
            window.toggleSuasanaPlayback();
            return;
        }

        activeTrackId  = trackId;
        elapsedSeconds = 0;
        isPlaying      = true;

        clearInterval(clockInterval);
        startTrackEngine(info.track.engine);

        clockInterval = setInterval(() => {
            if (!isPlaying) return;
            elapsedSeconds++;
            if (elapsedSeconds >= info.track.seconds) {
                if (isRepeat) {
                    elapsedSeconds = 0;
                    updatePlayerBarUI();
                } else {
                    window.playNextSuasanaTrack();
                }
                return;
            }
            updatePlayerBarUI();
        }, 1000);

        renderFolderTracks();
        updatePlayerBarUI();
    };

    window.playCurrentFolderAll = function () {
        if (!activeFolderSlug || !MUSIC_CATALOG[activeFolderSlug]) return;
        const firstTrack = MUSIC_CATALOG[activeFolderSlug].tracks[0];
        if (firstTrack) {
            window.playSuasanaTrack(firstTrack.id);
        }
    };

    window.toggleSuasanaPlayback = function () {
        const info = findTrackById(activeTrackId);
        if (!info) return;

        if (isPlaying) {
            isPlaying = false;
            cleanupAudioEngine();
        } else {
            isPlaying = true;
            startTrackEngine(info.track.engine);
        }

        renderFolderTracks();
        updatePlayerBarUI();
    };

    window.playNextSuasanaTrack = function () {
        const info = findTrackById(activeTrackId);
        if (!info) return;
        const tracks = info.cat.tracks;
        let nextIdx;

        if (isShuffle && tracks.length > 1) {
            do {
                nextIdx = Math.floor(Math.random() * tracks.length);
            } while (nextIdx === info.index);
        } else {
            nextIdx = (info.index + 1) % tracks.length;
        }

        window.playSuasanaTrack(tracks[nextIdx].id);
    };

    window.playPrevSuasanaTrack = function () {
        const info = findTrackById(activeTrackId);
        if (!info) return;

        if (elapsedSeconds > 4) {
            elapsedSeconds = 0;
            updatePlayerBarUI();
            return;
        }

        const tracks = info.cat.tracks;
        const prevIdx = (info.index - 1 + tracks.length) % tracks.length;
        window.playSuasanaTrack(tracks[prevIdx].id);
    };

    window.toggleShuffleSuasana = function () {
        isShuffle = !isShuffle;
        const btn = document.getElementById('sp-shuffle-btn');
        if (btn) {
            btn.classList.toggle('text-terracotta-500', isShuffle);
            btn.classList.toggle('text-stone-500', !isShuffle);
        }
    };

    window.toggleRepeatSuasana = function () {
        isRepeat = !isRepeat;
        const btn = document.getElementById('sp-repeat-btn');
        if (btn) {
            btn.classList.toggle('text-terracotta-500', isRepeat);
            btn.classList.toggle('text-stone-500', !isRepeat);
        }
    };

    window.seekSuasanaTrack = function (val) {
        const info = findTrackById(activeTrackId);
        if (!info) return;
        const pct = Math.max(0, Math.min(100, Number(val) || 0));
        elapsedSeconds = Math.floor((pct / 100) * info.track.seconds);
        updatePlayerBarUI();
    };

    window.setSuasanaVolume = function (val) {
        const num = Math.max(0, Math.min(100, Number(val) || 0));
        masterVolume = num / 100;
        isMuted = (num === 0);

        if (masterVolume > 0) {
            previousVolume = masterVolume;
        }

        const iconOn  = document.getElementById('sp-vol-icon-on');
        const iconOff = document.getElementById('sp-vol-icon-off');
        if (iconOn && iconOff) {
            iconOn.classList.toggle('hidden', isMuted);
            iconOff.classList.toggle('hidden', !isMuted);
        }

        if (masterGain && audioCtx) {
            masterGain.gain.setValueAtTime(masterVolume * 0.68, audioCtx.currentTime);
        }

        paintSliderTrack(document.getElementById('sp-volume'), num);
    };

    window.toggleMuteSuasana = function () {
        if (isMuted) {
            isMuted = false;
            masterVolume = previousVolume > 0 ? previousVolume : 0.70;
            window.setSuasanaVolume(Math.round(masterVolume * 100));
        } else {
            previousVolume = masterVolume > 0 ? masterVolume : 0.70;
            window.setSuasanaVolume(0);
        }
    };

    window.stopSuasanaPlayback = function () {
        isPlaying      = false;
        activeTrackId  = null;
        elapsedSeconds = 0;
        clearInterval(clockInterval);
        cleanupAudioEngine();

        document.getElementById('suasana-player-bar')?.classList.add('hidden');
        syncFloatingWidgetsWithPlayer(false);
        renderFolderTracks();
    };

    if (document.body) {
        const obs = new MutationObserver(refreshAllSlidersColor);
        obs.observe(document.body, { attributes: true, attributeFilter: ['data-theme'] });
    }
})();
</script>