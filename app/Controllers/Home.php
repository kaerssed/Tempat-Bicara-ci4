<?php

namespace App\Controllers;

use App\Models\UserModel;

class Home extends BaseController
{
    public function index()
    {
        $user = $this->currentUser();
        if (!$user) return redirect()->to(site_url('login.php'));
        $db = $this->db();
        try { $db->query("SET time_zone = '+07:00'"); } catch (\Throwable $e) {}
        $userId = (int) $user['id'];
        $today = date('Y-m-d');

        $isNewRegistration = (bool) session()->get('show_onboarding_tutorial');
        if ($isNewRegistration) session()->remove('show_onboarding_tutorial');

        $usedQuota = (int) $db->query("SELECT COUNT(*) AS total FROM chat_messages cm JOIN chat_sessions cs ON cs.id=cm.session_id WHERE cs.user_id=? AND cm.sender='user' AND DATE(cm.created_at)=?", [$userId,$today])->getRow()->total;
        $maxQuota = (int) ($user['max_chat_quota'] ?? 20);
        $user['chat_quota'] = max(0, $maxQuota - $usedQuota);

        $themeCatalog = getThemeCatalog();
        $userLevel = (int) ($user['level'] ?? 1);
        $userExp = (int) ($user['exp'] ?? 0);
        $activeTheme = $user['active_theme'] ?? 'default';
        if (!isset($themeCatalog[$activeTheme]) || !isThemeUnlocked($themeCatalog[$activeTheme], $userLevel, $userExp)) $activeTheme = 'default';

        $initialMissionState = syncAndGetDailyMissions($db, $userId, $today);
        $moodCatalog = getMoodCatalog();
        $todayMood = $db->table('mood_logs')->where(['user_id'=>$userId,'logged_date'=>$today])->orderBy('id','DESC')->get(1)->getRowArray();
        $moodHistoryMap = [];
        foreach ($db->table('mood_logs')->select('logged_date,mood_type,created_at')->where('user_id',$userId)->orderBy('id','ASC')->get()->getResultArray() as $mRow) {
            $moodHistoryMap[$mRow['logged_date']] = ['mood'=>$mRow['mood_type'],'time'=>!empty($mRow['created_at'])?date('H:i',strtotime($mRow['created_at'])):''];
        }

        $journals = $db->table('journals')->where('user_id',$userId)->orderBy('created_at','DESC')->limit(6)->get()->getResultArray();
        $screenings = $db->table('screenings')->where('user_id',$userId)->orderBy('created_at','DESC')->limit(4)->get()->getResultArray();
        $chatSessions = $db->table('chat_sessions')->where(['user_id'=>$userId,'is_trashed'=>0])->orderBy('is_favorite','DESC')->orderBy('created_at','DESC')->limit(10)->get()->getResultArray();
        $musicList = $db->table('relaxation_music')->orderBy('id','ASC')->get()->getResultArray();
        $communityPosts = $db->table('community_posts')->orderBy('created_at','DESC')->limit(10)->get()->getResultArray();
        $articles = $db->table('articles')->orderBy('id','ASC')->get()->getResultArray();
        $playlistData = buildPlaylistData($musicList);

        // Susun riwayat aktivitas EXP agar selalu sinkron dengan $userExp
        $expActivityLogs = [];
        $accountCreatedAt = $user['created_at'] ?? ($today . ' 00:00:00');

        foreach ($db->table('chat_sessions')->select('created_at')->where('user_id',$userId)->orderBy('created_at','DESC')->limit(15)->get()->getResultArray() as $row) {
            $expActivityLogs[] = [
                'category'  => 'chat',
                'title'     => 'Melakukan chat dengan AI',
                'xp'        => 10,
                'timestamp' => $row['created_at'],
                'date'      => substr($row['created_at'], 0, 10)
            ];
        }

        foreach ($db->table('journals')->select('title,created_at')->where('user_id',$userId)->orderBy('created_at','DESC')->limit(15)->get()->getResultArray() as $row) {
            if (strcasecmp(trim((string) ($row['title'] ?? '')), 'Hari Pertama di Tempat Bicara') === 0) {
                $expActivityLogs[] = [
                    'category'  => 'misi',
                    'title'     => 'Login Hari Pertama',
                    'xp'        => 15,
                    'timestamp' => $row['created_at'],
                    'date'      => substr($row['created_at'], 0, 10)
                ];
                continue;
            }
            $expActivityLogs[] = [
                'category'  => 'jurnal',
                'title'     => 'Menulis Jurnal: ' . $row['title'],
                'xp'        => 15,
                'timestamp' => $row['created_at'],
                'date'      => substr($row['created_at'], 0, 10)
            ];
        }

        foreach ($db->table('screenings')->select('test_type,created_at')->where('user_id',$userId)->orderBy('created_at','DESC')->limit(10)->get()->getResultArray() as $row) {
            $expActivityLogs[] = [
                'category'  => 'skrining',
                'title'     => 'Menyelesaikan Skrining ' . $row['test_type'],
                'xp'        => 20,
                'timestamp' => $row['created_at'],
                'date'      => substr($row['created_at'], 0, 10)
            ];
        }

        foreach ($initialMissionState['missions'] ?? [] as $mItem) {
            if (!empty($mItem['is_claimed'])) {
                $expActivityLogs[] = [
                    'category'  => 'misi',
                    'title'     => 'Misi Harian: ' . $mItem['title'],
                    'xp'        => (int) ($mItem['xp'] ?? 10),
                    'timestamp' => $today . ' ' . date('H:i:s'),
                    'date'      => $today
                ];
            }
        }

        // Hitung selisih dengan $userExp agar check-in mood tanpa klaim tidak terhitung ganda
        $currentLoggedSum = array_sum(array_map(static fn($item) => (int) ($item['xp'] ?? 0), $expActivityLogs));
        if ($userExp > $currentLoggedSum) {
            foreach ($db->table('mood_logs')->select('mood_type,created_at')->where('user_id',$userId)->orderBy('created_at','DESC')->limit(15)->get()->getResultArray() as $row) {
                if (($userExp - $currentLoggedSum) < 15) break;
                $mLabel = $moodCatalog[$row['mood_type']]['label'] ?? 'Bahagia';
                $expActivityLogs[] = [
                    'category'  => 'mood',
                    'title'     => 'Check-in Mood: ' . $mLabel,
                    'xp'        => 15,
                    'timestamp' => $row['created_at'],
                    'date'      => substr($row['created_at'], 0, 10)
                ];
                $currentLoggedSum += 15;
            }
        }

        usort($expActivityLogs, static fn($a, $b) => strcmp($b['timestamp'] ?? '', $a['timestamp'] ?? ''));

        // Penyesuaian akhir agar total riwayat 100% sama dengan $userExp
        $finalSum = array_sum(array_map(static fn($item) => (int) ($item['xp'] ?? 0), $expActivityLogs));
        if ($userExp > $finalSum) {
            $expActivityLogs[] = [
                'category'  => 'misi',
                'title'     => 'Akumulasi Misi & Aktivitas Sebelumnya',
                'xp'        => $userExp - $finalSum,
                'timestamp' => $accountCreatedAt,
                'date'      => substr($accountCreatedAt, 0, 10)
            ];
        } elseif ($finalSum > $userExp) {
            $adjusted = [];
            $running = 0;
            foreach ($expActivityLogs as $item) {
                $itemXp = (int) ($item['xp'] ?? 0);
                if ($running + $itemXp <= $userExp) {
                    $adjusted[] = $item;
                    $running += $itemXp;
                }
            }
            $expActivityLogs = $adjusted;
        }

        $hasAvatar = !empty($user['avatar']) && is_file(FCPATH . $user['avatar']);
        $userInitial = mb_strtoupper(mb_substr((string)($user['nama']??''),0,1));

        return view('dashboard/index', compact('user','userId','today','isNewRegistration','maxQuota','usedQuota','themeCatalog','userLevel','userExp','activeTheme','initialMissionState','moodCatalog','todayMood','moodHistoryMap','journals','screenings','chatSessions','musicList','communityPosts','articles','playlistData','expActivityLogs','hasAvatar','userInitial'));
    }

    public function checkin()
    {
        $user = $this->currentUser();
        if (!$user) return redirect()->to(site_url('login.php'));
        if (strtolower((string)$this->request->getMethod()) === 'post') {
            $allowedMoods = ['senang','tenang','biasa','lelah','cemas','sedih'];
            $allowedEnergy = ['rendah','sedang','tinggi'];
            $mood = $this->request->getPost('mood_type');
            $energy = $this->request->getPost('energy_level');
            $mood = in_array($mood,$allowedMoods,true)?$mood:'senang';
            $energy = in_array($energy,$allowedEnergy,true)?$energy:'sedang';
            $sleep = max(0,min(24,(float)($this->request->getPost('sleep_hours')??7)));
            $today = date('Y-m-d'); $db=$this->db(); $uid=(int)$user['id'];
            $db->table('mood_logs')->insert(['user_id'=>$uid,'mood_type'=>$mood,'logged_date'=>$today]);
            $db->table('sleep_logs')->insert(['user_id'=>$uid,'sleep_hours'=>$sleep,'energy_level'=>$energy,'logged_date'=>$today]);
            addExp($db,$uid,15);
            return redirect()->to(site_url('/'));
        }
        $moods = [['senang','😊','Senang'],['tenang','😌','Tenang'],['biasa','😐','Biasa'],['lelah','😮‍💨','Lelah'],['cemas','😟','Cemas'],['sedih','😢','Sedih']];
        return view('checkin/index',compact('user','moods'));
    }
}