<?php
$postsList = is_array($communityPosts ?? null) ? $communityPosts : [];
$articlesData = is_array($articles ?? null) ? $articles : [];
?>

<section id="tab-komunitas" class="tab-content hidden space-y-5 sm:space-y-6">
    <!-- HERO BANNER SERAGAM DENGAN MASKOT SORA DI KANAN -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-terracotta-50/90 via-ivory-50/95 to-white border border-terracotta-200/70 px-5 py-6 sm:px-9 sm:py-8 shadow-[0_2px_14px_rgba(0,0,0,0.02)]">
        <div class="pointer-events-none absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-terracotta-500/[0.07] blur-2xl"></div>
        <div class="pointer-events-none absolute -left-12 -top-12 w-64 h-64 rounded-full bg-sage-500/[0.05] blur-2xl"></div>

        <div class="relative z-10 flex flex-col-reverse md:flex-row items-center justify-between gap-5 md:gap-8">
            <!-- KOLOM KIRI: JUDUL & DESKRIPSI -->
            <div class="flex-1 min-w-0 space-y-2 text-center md:text-left">
                <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">
                    RUANG SALING MENGUATKAN
                </span>
                <h1 class="page-title text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                    Komunitas & Artikel Psikoedukasi
                </h1>
                <p class="page-subtitle text-xs sm:text-sm text-stone-600 max-w-2xl leading-relaxed">
                    Identitasmu otomatis disamarkan menjadi nama alias. Bagikan cerita penguat, kirim peluk virtual untuk sesama, atau baca panduan singkat untuk menenangkan pikiran.
                </p>
            </div>

            <!-- KOLOM KANAN: MASKOT SORA 3D (Tanpa Terpotong Lingkaran) -->
                <div class="flex-shrink-0 flex items-center justify-center relative py-1">
                    <div class="relative w-32 h-32 sm:w-44 sm:h-44 flex items-center justify-center">
                        <div aria-hidden="true"
                            class="absolute inset-2 sm:inset-2.5 rounded-full bg-gradient-to-br from-terracotta-100/85 via-amber-50/90 to-white border border-white/90 shadow-inner"></div>
                        <img src="assets/sora_3d_love.png"
                            onerror="this.onerror=null;this.src='assets/sora_3d_love.jpg';"
                            alt="Sora Ruang Saling Menguatkan"
                            class="relative z-10 w-full h-full object-contain scale-105 animate-float drop-shadow-[0_12px_18px_rgba(217,93,57,0.22)] select-none">
                    </div>
                </div>
        </div>
    </div>

    <!-- DINDING CERITA ANONIM -->
    <div class="surface-card bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-8 space-y-5 sm:space-y-6">
        <div class="space-y-1">
            <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">BERBAGI CERITA ANONIM</span>
            <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Dinding Cerita Anonim</h2>
            <p class="section-subtitle text-xs text-stone-500">
                Identitasmu otomatis disamarkan menjadi nama alias. Bagikan satu kalimat penguat untuk mendapatkan <strong class="font-semibold text-stone-700">+10 EXP</strong>.
            </p>
        </div>

        <!-- Form Kirim Cerita Anonim (Anti-Auto-Zoom Mobile) -->
        <form id="community-form" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <select name="category"
                    aria-label="Kategori cerita"
                    class="h-11 px-4 rounded-2xl bg-ivory-50 border border-stone-200/90 text-base sm:text-[13px] font-bold text-stone-700 focus:outline-none focus:bg-white focus:border-terracotta-500 cursor-pointer flex-shrink-0">
                <option value="Cerita Hari Ini">Cerita Hari Ini</option>
                <option value="Pencapaian Kecil">Pencapaian Kecil</option>
                <option value="Butuh Semangat">Butuh Semangat</option>
                <option value="Saling Menguatkan">Saling Menguatkan</option>
            </select>

            <input type="text"
                   name="content"
                   required
                   maxlength="280"
                   placeholder="Bagikan satu kalimat penguat atau isi hatimu secara anonim..."
                   class="flex-1 h-11 px-4 rounded-2xl bg-ivory-50/80 border border-stone-200/90 text-base sm:text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-terracotta-500 transition">

            <button type="submit"
                    class="w-full sm:w-auto justify-center h-11 px-6 rounded-full bg-terracotta-500 hover:bg-terracotta-600 active:scale-95 text-white text-xs sm:text-[13px] font-extrabold shadow-xs transition cursor-pointer flex-shrink-0">
                Bagikan (+10 EXP)
            </button>
        </form>

        <!-- Daftar Cerita Anonim -->
        <?php if (empty($postsList)): ?>
            <div class="rounded-2xl bg-ivory-50/75 border border-stone-200/70 p-6 text-center">
                <p class="section-subtitle text-xs text-stone-500">Belum ada cerita di dinding hari ini. Jadilah yang pertama membagikan semangat!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 sm:gap-4">
                <?php foreach ($postsList as $post): ?>
                    <?php
                    $postId   = (int) ($post['id'] ?? 0);
                    $alias    = $post['author_name']
                                ?? $post['anonymous_name']
                                ?? $post['alias_name']
                                ?? $post['alias']
                                ?? $post['author_alias']
                                ?? 'Sahabat Anonim';
                    $category = $post['category'] ?? ($post['tag'] ?? 'Cerita Hari Ini');
                    $content  = $post['content'] ?? ($post['message'] ?? '');
                    $hugCount = (int) ($post['hug_count'] ?? 0);
                    ?>
                    <article class="rounded-2xl bg-ivory-50/75 border border-stone-200/75 hover:border-terracotta-200 p-4 sm:p-5 flex flex-col justify-between gap-3.5 transition">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs sm:text-[13.5px] font-extrabold text-stone-800 truncate">
                                    <?= htmlspecialchars((string) $alias) ?>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-white border border-stone-200/80 text-[10px] sm:text-[11px] font-bold text-stone-600 flex-shrink-0">
                                    <?= htmlspecialchars((string) $category) ?>
                                </span>
                            </div>

                            <p class="section-subtitle text-xs sm:text-[13px] text-stone-600 leading-relaxed break-words">
                                “<?= htmlspecialchars((string) $content) ?>”
                            </p>
                        </div>

                        <div class="pt-0.5">
                            <button type="button"
                                    onclick="sendHug(<?= $postId ?>, this)"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white hover:bg-terracotta-50 active:scale-95 border border-stone-200/90 hover:border-terracotta-300 text-xs font-extrabold text-terracotta-600 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-terracotta-500 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                                </svg>
                                <span>Peluk Virtual (<span class="hug-num"><?= $hugCount ?></span>)</span>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- BACAAN SINGKAT PSIKOEDUKASI -->
    <div class="surface-card bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-8 space-y-5 sm:space-y-6">
        <div class="space-y-1">
            <span class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-terracotta-600">LITERASI KESEHATAN MENTAL</span>
            <h2 class="section-title text-lg sm:text-xl font-extrabold text-stone-800">Bacaan Singkat Psikoedukasi</h2>
            <p class="section-subtitle text-xs text-stone-500">Panduan praktis 3–5 menit untuk membantu mengenali emosi dan menenangkan pikiran.</p>
        </div>

        <?php if (empty($articlesData)): ?>
            <div class="rounded-2xl bg-ivory-50/75 border border-stone-200/70 p-6 text-center">
                <p class="section-subtitle text-xs text-stone-500">Belum ada artikel psikoedukasi yang tersedia saat ini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 sm:gap-4">
                <?php foreach ($articlesData as $idx => $art): ?>
                    <?php
                    $artCategory = strtoupper((string) ($art['category'] ?? 'PSIKOEDUKASI'));
                    $readTime    = $art['read_time'] ?? ($art['duration'] ?? '3 MENIT BACA');
                    $artTitle    = $art['title'] ?? 'Artikel Kesehatan Mental';
                    $artSummary  = $art['summary'] ?? ($art['excerpt'] ?? strip_tags((string) ($art['content'] ?? '')));
                    ?>
                    <article onclick="handleOpenEduArticle(<?= (int) $idx ?>)"
                             class="group rounded-2xl bg-ivory-50/70 hover:bg-white active:scale-[0.99] border border-stone-200/80 hover:border-terracotta-300 p-4 sm:p-5 flex flex-col justify-between gap-3.5 transition shadow-2xs hover:shadow-sm cursor-pointer">
                        <div class="space-y-2">
                            <span class="page-kicker text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-sage-600">
                                <?= htmlspecialchars($artCategory) ?> • <?= htmlspecialchars(strtoupper((string) $readTime)) ?>
                            </span>
                            <h3 class="text-sm sm:text-[15px] font-extrabold text-stone-800 group-hover:text-terracotta-600 leading-snug transition">
                                <?= htmlspecialchars((string) $artTitle) ?>
                            </h3>
                            <p class="section-subtitle text-xs text-stone-500 line-clamp-3 leading-relaxed">
                                <?= htmlspecialchars((string) $artSummary) ?>
                            </p>
                        </div>

                        <div class="pt-1">
                            <span class="inline-flex items-center gap-1 text-xs font-extrabold text-terracotta-500 group-hover:translate-x-0.5 transition-transform">
                                Baca Selengkapnya →
                            </span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Modal Cadangan Baca Artikel -->
<div id="fallback-article-modal"
     onclick="if (event.target === this) this.classList.add('hidden')"
     class="hidden fixed inset-0 z-50 bg-stone-900/50 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4">
    <div class="w-full max-w-xl rounded-3xl bg-white border border-stone-200/80 shadow-2xl overflow-hidden animate-modal">
        <div class="p-5 sm:p-7 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div class="space-y-1 min-w-0">
                    <span id="fb-art-kicker" class="page-kicker text-[11px] font-extrabold uppercase tracking-wider text-sage-600">PSIKOEDUKASI</span>
                    <h3 id="fb-art-title" class="section-title text-lg sm:text-xl font-extrabold text-stone-900 leading-snug">Judul Artikel</h3>
                </div>
                <button type="button"
                        onclick="document.getElementById('fallback-article-modal').classList.add('hidden')"
                        aria-label="Tutup artikel"
                        class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs font-extrabold flex items-center justify-center flex-shrink-0 cursor-pointer">
                    ✕
                </button>
            </div>
            <div id="fb-art-body" class="max-h-[65vh] overflow-y-auto text-sm text-stone-600 leading-relaxed space-y-3 pr-1"></div>
        </div>
    </div>
</div>

<script>
function handleOpenEduArticle(index) {
    if (typeof window.openArticleModal === 'function') {
        window.openArticleModal(index);
        return;
    }

    const list = Array.isArray(window.APP_CONFIG?.articlesList) ? window.APP_CONFIG.articlesList : [];
    const art = list[index];
    if (!art) return;

    const modal = document.getElementById('fallback-article-modal');
    if (!modal) return;

    document.getElementById('fb-art-kicker').textContent =
        `${(art.category || 'PSIKOEDUKASI').toUpperCase()} • ${(art.read_time || art.duration || '3 MENIT BACA').toUpperCase()}`;
    document.getElementById('fb-art-title').textContent = art.title || '';

    const bodyEl = document.getElementById('fb-art-body');
    const rawContent = String(art.content || art.summary || '');
    bodyEl.innerHTML = rawContent
        .split(/\n+/)
        .filter(Boolean)
        .map(p => `<p>${p.replace(/&/g, '&').replace(/</g, '<').replace(/>/g, '>')}</p>`)
        .join('');

    modal.classList.remove('hidden');
}
</script>