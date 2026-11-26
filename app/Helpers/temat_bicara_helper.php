<?php

use CodeIgniter\Database\BaseConnection;

function getThemeCatalog(): array
{
    return [
        'default' => [
            'key'       => 'default',
            'name'      => 'Default',
            'subtitle'  => 'Terracotta & Sage',
            'min_level' => 1,
            'min_exp'   => 0,
            'dots'      => ['#D95D39', '#2E6F65', '#F5EFE6'],
        ],
        'ocean' => [
            'key'       => 'ocean',
            'name'      => 'Ocean Calm',
            'subtitle'  => 'Laut tenang',
            'min_level' => 2,
            'min_exp'   => 100,
            'dots'      => ['#0284C7', '#38BDF8', '#BAE6FD'],
        ],
        'forest' => [
            'key'       => 'forest',
            'name'      => 'Forest Zen',
            'subtitle'  => 'Hutan damai',
            'min_level' => 3,
            'min_exp'   => 200,
            'dots'      => ['#16A34A', '#4ADE80', '#BBF7D0'],
        ],
        'sunset' => [
            'key'       => 'sunset',
            'name'      => 'Sunset Warmth',
            'subtitle'  => 'Senja hangat',
            'min_level' => 4,
            'min_exp'   => 300,
            'dots'      => ['#EA580C', '#FB923C', '#FED7AA'],
        ],
    ];
}

function isThemeUnlocked(array $themeMeta, int $level, int $exp): bool
{
    return ($level >= $themeMeta['min_level']) || ($exp >= $themeMeta['min_exp']);
}

function getMoodCatalog(): array
{
    return [
        'bahagia'  => [
            'label' => 'Bahagia',
            'emoji' => '😊',
            'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'tip'   => 'Energi positifmu hari ini bisa jadi langkah awal yang baik untuk menyelesaikan target kecilmu.'
        ],
        'netral'   => [
            'label' => 'Netral',
            'emoji' => '😐',
            'badge' => 'bg-stone-100 text-stone-700 border-stone-200',
            'tip'   => 'Hari yang tenang dan stabil. Nikmati ritme tanpa perlu terburu-buru.'
        ],
        'sedih'    => [
            'label' => 'Sedih',
            'emoji' => '☹️',
            'badge' => 'bg-sky-50 text-sky-800 border-sky-200',
            'tip'   => 'Tidak apa-apa merasa sedih. Coba dengarkan musik relaksasi atau ceritakan pada Sora.'
        ],
        'kecewa'   => [
            'label' => 'Kecewa',
            'emoji' => '😞',
            'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
            'tip'   => 'Rasa kecewa itu wajar saat harapan belum terwujud. Tuliskan di jurnal agar kepalamu lebih lega.'
        ],
        'marah'    => [
            'label' => 'Marah',
            'emoji' => '😠',
            'badge' => 'bg-red-50 text-red-800 border-red-200',
            'tip'   => 'Tarik napas perlahan lewat latihan Grounding 4-4-4 sebelum mengambil keputusan apa pun.'
        ],
        'menangis' => [
            'label' => 'Menangis',
            'emoji' => '😭',
            'badge' => 'bg-purple-50 text-purple-800 border-purple-200',
            'tip'   => 'Menangis adalah cara tubuh melepaskan beban. Ambil segelas air hangat dan beri ruang untuk dirimu.'
        ],
    ];
}

function getDailyMissionCatalog(): array
{
    return [
        'login_harian' => [
            'key'    => 'login_harian',
            'title'  => 'Login Harian',
            'xp'     => 15,
            'target' => 1,
            'tab'    => 'beranda',
            'hint'   => 'Otomatis selesai saat masuk hari ini.'
        ],
        'chat_ai' => [
            'key'    => 'chat_ai',
            'title'  => 'Chat dengan AI',
            'xp'     => 30,
            'target' => 3,
            'tab'    => 'chat',
            'hint'   => 'Kirim 3 pesan cerita ke Sora hari ini.'
        ],
        'baca_artikel' => [
            'key'    => 'baca_artikel',
            'title'  => 'Baca Artikel',
            'xp'     => 20,
            'target' => 1,
            'tab'    => 'komunitas',
            'hint'   => 'Buka dan baca 1 artikel psikoedukasi.'
        ],
        'dengar_musik' => [
            'key'    => 'dengar_musik',
            'title'  => 'Dengarkan Musik',
            'xp'     => 20,
            'target' => 3,
            'tab'    => 'musik',
            'hint'   => 'Putar 3 musik relaksasi atau suara alam.'
        ],
        'tulis_jurnal' => [
            'key'    => 'tulis_jurnal',
            'title'  => 'Tulis Jurnal',
            'xp'     => 40,
            'target' => 1,
            'tab'    => 'jurnal',
            'hint'   => 'Tulis dan simpan 1 jurnal refleksi hari ini.'
        ],
        'checkin_mood' => [
            'key'    => 'checkin_mood',
            'title'  => 'Check-in Mood',
            'xp'     => 15,
            'target' => 1,
            'tab'    => 'mood',
            'hint'   => 'Catat perasaanmu hari ini di Check-in Harian.'
        ],
    ];
}

function buildPlaylistData(array $musicList): array
{
    $extraTracks = [
        [
            'id'        => 101,
            'title'     => 'Gerimis Malam di Kaca',
            'category'  => 'Hujan',
            'artist'    => 'Suara Alam',
            'duration'  => '04:30',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3',
        ],
        [
            'id'        => 102,
            'title'     => 'Ombak Pantai Senja',
            'category'  => 'Alam',
            'artist'    => 'Samudra Tenang',
            'duration'  => '05:15',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3',
        ],
        [
            'id'        => 103,
            'title'     => 'Angin Hutan Pinus',
            'category'  => 'Alam',
            'artist'    => 'Rimba Damai',
            'duration'  => '04:48',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-7.mp3',
        ],
        [
            'id'        => 104,
            'title'     => 'Piano Senja & Embun',
            'category'  => 'Tenang',
            'artist'    => 'Melodi Hati',
            'duration'  => '03:56',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-8.mp3',
        ],
        [
            'id'        => 105,
            'title'     => 'Ruang Belajar Sunyi',
            'category'  => 'Fokus',
            'artist'    => 'Nada Lembut',
            'duration'  => '05:32',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-9.mp3',
        ],
        [
            'id'        => 106,
            'title'     => 'Lelap di Bawah Bintang',
            'category'  => 'Tidur',
            'artist'    => 'Lullaby Studio',
            'duration'  => '06:45',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-10.mp3',
        ],
    ];

    $existingTitles = array_map(
        static fn($item) => mb_strtolower(trim((string)($item['title'] ?? ''))),
        $musicList
    );

    foreach ($extraTracks as $track) {
        if (!in_array(mb_strtolower($track['title']), $existingTitles, true)) {
            $musicList[] = $track;
        }
    }

    $coverThemes = [
        ['bg1' => '#FDE68A', 'bg2' => '#65A30D', 'hill1' => '#3F6212', 'hill2' => '#14532D', 'sun' => '#FEF3C7'],
        ['bg1' => '#BAE6FD', 'bg2' => '#0284C7', 'hill1' => '#0369A1', 'hill2' => '#1E3A8A', 'sun' => '#F0F9FF'],
        ['bg1' => '#FED7AA', 'bg2' => '#D97706', 'hill1' => '#9A3412', 'hill2' => '#431407', 'sun' => '#FFF7ED'],
        ['bg1' => '#DDD6FE', 'bg2' => '#7C3AED', 'hill1' => '#5B21B6', 'hill2' => '#2E1065', 'sun' => '#F5F3FF'],
        ['bg1' => '#CFFAFE', 'bg2' => '#0E7490', 'hill1' => '#155E75', 'hill2' => '#164E63', 'sun' => '#ECFEFF'],
        ['bg1' => '#A7F3D0', 'bg2' => '#059669', 'hill1' => '#065F46', 'hill2' => '#022C22', 'sun' => '#ECFDF5'],
        ['bg1' => '#FECDD3', 'bg2' => '#E11D48', 'hill1' => '#9F1239', 'hill2' => '#4C0519', 'sun' => '#FFF1F2'],
        ['bg1' => '#C7D2FE', 'bg2' => '#4F46E5', 'hill1' => '#3730A3', 'hill2' => '#1E1B4B', 'sun' => '#EEF2FF'],
    ];

    $playlistData = [];
    foreach ($musicList as $idx => $m) {
        $theme = $coverThemes[$idx % count($coverThemes)];
        $svgCover = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120">'
            . '<defs><linearGradient id="g' . $idx . '" x1="0" y1="0" x2="1" y2="1">'
            . '<stop offset="0%" stop-color="' . $theme['bg1'] . '"/><stop offset="100%" stop-color="' . $theme['bg2'] . '"/>'
            . '</linearGradient></defs>'
            . '<rect width="120" height="120" fill="url(#g' . $idx . ')"/>'
            . '<circle cx="62" cy="40" r="22" fill="' . $theme['sun'] . '" opacity="0.85"/>'
            . '<path d="M0 78 Q35 55 72 76 T120 68 L120 120 L0 120 Z" fill="' . $theme['hill1'] . '" opacity="0.85"/>'
            . '<path d="M0 92 Q48 70 92 92 T120 86 L120 120 L0 120 Z" fill="' . $theme['hill2'] . '"/>'
            . '<path d="M54 76 Q62 96 46 120 L66 120 Q74 96 60 76 Z" fill="#E0F2FE" opacity="0.75"/>'
            . '</svg>';
        $coverUri = 'data:image/svg+xml;utf8,' . rawurlencode($svgCover);

        $artistName = trim($m['artist'] ?? '');
        if ($artistName === '') {
            $artistName = 'Kevin MacLeod (incompetech.com)';
        } elseif (stripos($artistName, 'Kevin MacLeod') !== false && stripos($artistName, 'incompetech') === false) {
            $artistName .= ' (incompetech.com)';
        }

        $playlistData[] = [
            'index'     => $idx,
            'id'        => (int)$m['id'],
            'title'     => $m['title'],
            'category'  => $m['category'],
            'artist'    => $artistName,
            'duration'  => $m['duration'],
            'audio_url' => $m['audio_url'],
            'cover'     => $coverUri,
            'sourceUrl' => $m['audio_url'],
        ];
    }

    return $playlistData;
}

function syncAndGetDailyMissions(BaseConnection $db, int $userId, string $today): array
{
    $catalog = getDailyMissionCatalog();
    $realCounts = [
        'login_harian' => 1, 'chat_ai' => 0, 'baca_artikel' => 0,
        'dengar_musik' => 0, 'tulis_jurnal' => 0, 'checkin_mood' => 0,
    ];
    $realCounts['checkin_mood'] = (int) $db->table('mood_logs')->where(['user_id'=>$userId,'logged_date'=>$today])->countAllResults();
    $realCounts['tulis_jurnal'] = (int) $db->query('SELECT COUNT(*) AS total FROM journals WHERE user_id = ? AND DATE(created_at) = ?', [$userId,$today])->getRow()->total;
    $realCounts['chat_ai'] = (int) $db->query("SELECT COUNT(*) AS total FROM chat_messages cm JOIN chat_sessions cs ON cs.id=cm.session_id WHERE cs.user_id=? AND cm.sender='user' AND DATE(cm.created_at)=?", [$userId,$today])->getRow()->total;

    $storedRows = $db->table('daily_missions')->where(['user_id'=>$userId,'mission_date'=>$today])->get()->getResultArray();
    $stored = [];
    foreach ($storedRows as $row) $stored[$row['mission_key']] = $row;

    $result = []; $claimedCount = 0; $claimableCount = 0;
    foreach ($catalog as $key => $meta) {
        $target = (int) $meta['target'];
        $dbProg = isset($stored[$key]) ? (int)$stored[$key]['progress'] : 0;
        $isClaimed = isset($stored[$key]) ? (int)$stored[$key]['is_claimed'] : 0;
        $mergedProg = min($target, max($dbProg, (int)($realCounts[$key] ?? 0)));
        if (!isset($stored[$key])) {
            $db->table('daily_missions')->insert(['user_id'=>$userId,'mission_date'=>$today,'mission_key'=>$key,'progress'=>$mergedProg,'is_claimed'=>0]);
        } elseif ($mergedProg > $dbProg) {
            $db->table('daily_missions')->where('id',$stored[$key]['id'])->update(['progress'=>$mergedProg]);
        }
        $canClaim = ($isClaimed === 0 && $mergedProg >= $target);
        if ($isClaimed === 1) $claimedCount++;
        if ($canClaim) $claimableCount++;
        $result[] = [
            'key'=>$key,'title'=>$meta['title'],'xp'=>$meta['xp'],'progress'=>$mergedProg,
            'target'=>$target,'is_claimed'=>$isClaimed===1,'can_claim'=>$canClaim,
            'tab'=>$meta['tab'],'hint'=>$meta['hint'],
        ];
    }
    return ['missions'=>$result,'claimed_count'=>$claimedCount,'total_count'=>count($result),'claimable_count'=>$claimableCount];
}

function grantUserExp(BaseConnection $db, int $userId, int $xp): array
{
    $user = $db->table('users')->where('id',$userId)->get()->getRowArray();
    if (!$user) return ['exp'=>0,'level'=>1];
    $newExp = (int)$user['exp'] + $xp;
    $newLevel = (int) floor($newExp / 100) + 1;
    $db->table('users')->where('id',$userId)->update(['exp'=>$newExp,'level'=>$newLevel]);
    return ['exp'=>$newExp,'level'=>$newLevel];
}

function addExp(BaseConnection $db, int $userId, int $xp): array
{
    return grantUserExp($db, $userId, $xp);
}

function isAdult(?string $birthDate): bool
{
    if (!$birthDate) return false;
    try { $dob = new DateTime($birthDate); $today = new DateTime('today'); return $dob <= $today && $dob->diff($today)->y >= 18; }
    catch (Throwable $e) { return false; }
}
