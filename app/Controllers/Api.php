<?php

namespace App\Controllers;

class Api extends BaseController
{
    public function handle()
    {
        $user = $this->currentUser();
        if (!$user) return $this->json(['status'=>'error','message'=>'Sesi login berakhir. Silakan login kembali.'],401);
        $db = $this->db();
        try { $db->query("SET time_zone = '+07:00'"); } catch (\Throwable $e) {}
        $userId = (int)$user['id'];
        $action = (string)($this->request->getPost('action') ?? $this->request->getGet('action') ?? '');

        switch ($action) {
            case 'send_chat':
                return $this->sendChat($db,$user,$userId);
            case 'load_session':
                $sessionId=(int)$this->request->getGet('session_id');
                $owned=$db->table('chat_sessions')->where(['id'=>$sessionId,'user_id'=>$userId,'is_trashed'=>0])->countAllResults();
                if (!$owned) return $this->json(['status'=>'error','message'=>'Sesi tidak ditemukan.'],404);
                $messages=$db->query("SELECT sender,message,DATE_FORMAT(created_at,'%H:%i WIB') AS created_at FROM chat_messages WHERE session_id=? ORDER BY id ASC",[$sessionId])->getResultArray();
                return $this->json(['status'=>'success','messages'=>$messages]);
            case 'toggle_favorite':
                $sessionId=(int)$this->request->getPost('session_id');
                if ($sessionId<=0) return $this->json(['status'=>'error','message'=>'Sesi tidak valid.'],400);
                $db->query('UPDATE chat_sessions SET is_favorite=1-is_favorite WHERE id=? AND user_id=?',[$sessionId,$userId]);
                $row=$db->table('chat_sessions')->select('is_favorite')->where(['id'=>$sessionId,'user_id'=>$userId])->get()->getRowArray();
                if (!$row) return $this->json(['status'=>'error','message'=>'Sesi tidak ditemukan.'],404);
                return $this->json(['status'=>'success','is_favorite'=>(int)$row['is_favorite']]);
            case 'delete_session':
                $sessionId=(int)$this->request->getPost('session_id');
                if ($sessionId<=0) return $this->json(['status'=>'error','message'=>'Sesi tidak valid.'],400);
                $db->table('chat_sessions')->where(['id'=>$sessionId,'user_id'=>$userId])->update(['is_trashed'=>1]);
                return $this->json(['status'=>'success','message'=>'Sesi berhasil dihapus.']);
            case 'save_screening':
                return $this->saveScreening($db,$userId);
            case 'save_journal':
                return $this->saveJournal($db,$userId);
            case 'post_community':
                return $this->postCommunity($db,$userId);
            case 'hug_post':
                $postId=(int)$this->request->getPost('post_id');
                if ($postId<=0) return $this->json(['status'=>'error','message'=>'Postingan tidak valid.'],400);
                $exists=$db->table('community_posts')->where('id',$postId)->countAllResults();
                if (!$exists) return $this->json(['status'=>'error','message'=>'Postingan tidak ditemukan.'],404);
                $db->query('UPDATE community_posts SET hug_count=hug_count+1 WHERE id=?',[$postId]);
                $row=$db->table('community_posts')->select('hug_count')->where('id',$postId)->get()->getRowArray();
                return $this->json(['status'=>'success','hug_count'=>(int)$row['hug_count']]);
            case 'change_password':
                $old=(string)$this->request->getPost('old_password');
                $new=(string)$this->request->getPost('new_password');
                if (strlen($new)<6) return $this->json(['status'=>'error','message'=>'Password baru minimal 6 karakter.']);
                if (!password_verify($old,(string)($user['password_hash']??''))) return $this->json(['status'=>'error','message'=>'Password saat ini tidak sesuai.']);
                $db->table('users')->where('id',$userId)->update(['password_hash'=>password_hash($new,PASSWORD_DEFAULT)]);
                return $this->json(['status'=>'success','message'=>'Password berhasil diperbarui.']);
            default:
                return $this->json(['status'=>'error','message'=>'Aksi tidak dikenali.'],400);
        }
    }

    private function sendChat($db,array $user,int $userId)
    {
        $message=trim((string)$this->request->getPost('message'));
        $sessionId=(int)$this->request->getPost('session_id');
        if ($message==='') return $this->json(['status'=>'error','message'=>'Pesan tidak boleh kosong.']);
        $maxQuota=(int)($user['max_chat_quota']??20); $today=date('Y-m-d'); $now=date('Y-m-d H:i:s');
        $used=(int)$db->query("SELECT COUNT(*) AS total FROM chat_messages cm JOIN chat_sessions cs ON cs.id=cm.session_id WHERE cs.user_id=? AND cm.sender='user' AND DATE(cm.created_at)=?",[$userId,$today])->getRow()->total;
        $quota=max(0,$maxQuota-$used);
        if ($quota<=0) return $this->json(['status'=>'error','message'=>'Kuota chat harian kamu sudah habis. Silakan kembali besok ya!']);

        $isNewSession=false; $sessionTitle='';
        if ($sessionId>0) {
            $existing=$db->table('chat_sessions')->select('id,title')->where(['id'=>$sessionId,'user_id'=>$userId,'is_trashed'=>0])->get()->getRowArray();
            if ($existing) $sessionTitle=(string)($existing['title']??''); else $sessionId=0;
        }
        if ($sessionId===0) {
            $isNewSession=true; $sessionTitle=mb_substr($message,0,45);
            if (mb_strlen($message)>45) $sessionTitle.='...';
            $db->table('chat_sessions')->insert(['user_id'=>$userId,'title'=>$sessionTitle,'is_favorite'=>0,'is_trashed'=>0,'created_at'=>$now]);
            $sessionId=(int)$db->insertID();
        }
        $db->table('chat_messages')->insert(['session_id'=>$sessionId,'sender'=>'user','message'=>$message,'created_at'=>$now]);
        $history=$db->table('chat_messages')->select('sender,message')->where('session_id',$sessionId)->orderBy('id','DESC')->limit(10)->get()->getResultArray();
        $history=array_reverse($history); $contents=[];
        foreach ($history as $row) $contents[]=['role'=>$row['sender']==='user'?'user':'model','parts'=>[['text'=>$row['message']]]];
        $userName=$user['nama']??'Teman';
        $prompt="Kamu adalah Sora, pendamping cerita yang hangat, empatik, dan berbasis CBT ringan di platform kesehatan mental 'Tempat Bicara'. Nama pengguna saat ini adalah {$userName}. Gunakan bahasa Indonesia yang natural, lembut, memvalidasi perasaan tanpa menghakimi, dan sesuaikan jawaban langsung dengan konteks obrolan pengguna. Jangan pernah mengulang-ulang kalimat pembuka template yang sama. Berikan respons ringkas (2-3 paragraf pendek) yang menenangkan dan ajak refleksi ringan.";
        $ai=$this->askSora($contents,$prompt);
        if (!$ai['ok']) return $this->json(['status'=>'error','message'=>'Gagal terhubung ke AI: '.$ai['error']]);
        $aiReply=$ai['reply'];
        $db->table('chat_messages')->insert(['session_id'=>$sessionId,'sender'=>'ai','message'=>$aiReply,'created_at'=>date('Y-m-d H:i:s')]);
        $progress=grantUserExp($db,$userId,10);
        return $this->json(['status'=>'success','session_id'=>$sessionId,'session_title'=>$sessionTitle,'session_time'=>date('d M, H:i'),'is_new_session'=>$isNewSession,'ai_reply'=>$aiReply,'chat_quota'=>max(0,$quota-1),'max_chat_quota'=>$maxQuota,'progress'=>$progress]);
    }

    private function askSora(array $contents,string $systemPrompt): array
    {
        $apiKey=trim((string)env('GROQ_API_KEY',''));
        if ($apiKey==='') return ['ok'=>false,'reply'=>'','error'=>'Kunci API AI belum diatur. Isi GROQ_API_KEY pada file .env.'];
        if (!function_exists('curl_init')) return ['ok'=>false,'reply'=>'','error'=>'Ekstensi cURL PHP belum aktif.'];
        $messages=[['role'=>'system','content'=>$systemPrompt]];
        foreach ($contents as $item) $messages[]=['role'=>($item['role']==='model'?'assistant':'user'),'content'=>$item['parts'][0]['text']??''];
        $payload=['model'=>(string)env('GROQ_CHAT_MODEL','openai/gpt-oss-20b'),'messages'=>$messages,'temperature'=>0.7,'max_tokens'=>500];
        $ch=curl_init('https://api.groq.com/openai/v1/chat/completions');
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$apiKey],CURLOPT_POSTFIELDS=>json_encode($payload,JSON_UNESCAPED_UNICODE),CURLOPT_TIMEOUT=>35,CURLOPT_CONNECTTIMEOUT=>15,CURLOPT_IPRESOLVE=>CURL_IPRESOLVE_V4,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2]);
        $raw=curl_exec($ch); $code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE); $err=curl_error($ch); curl_close($ch);
        if ($raw===false) return ['ok'=>false,'reply'=>'','error'=>'Jaringan: '.$err];
        $data=json_decode($raw,true);
        if ($code<200||$code>=300) return ['ok'=>false,'reply'=>'','error'=>$data['error']['message']??('HTTP '.$code)];
        $reply=trim((string)($data['choices'][0]['message']['content']??''));
        return $reply===''?['ok'=>false,'reply'=>'','error'=>'AI tidak mengirim balasan.']:['ok'=>true,'reply'=>$reply,'error'=>''];
    }

    private function saveScreening($db,int $userId)
    {
        $type=$this->request->getPost('test_type')==='GAD-7'?'GAD-7':'PHQ-9';
        $max=$type==='PHQ-9'?27:21; $score=max(0,min($max,(int)$this->request->getPost('total_score')));
        if ($type==='PHQ-9') {
            if ($score<=4) $severity='Minimal / Sehat'; elseif ($score<=9) $severity='Gejala Depresi Ringan'; elseif ($score<=14) $severity='Gejala Depresi Sedang'; elseif ($score<=19) $severity='Gejala Depresi Cukup Berat'; else $severity='Gejala Depresi Berat (Disarankan Konsultasi Profesional)';
        } else {
            if ($score<=4) $severity='Kecemasan Minimal'; elseif ($score<=9) $severity='Kecemasan Ringan'; elseif ($score<=14) $severity='Kecemasan Sedang'; else $severity='Kecemasan Berat (Disarankan Konsultasi Profesional)';
        }
        try {
            $db->table('screenings')->insert(['user_id'=>$userId,'test_type'=>$type,'total_score'=>$score,'severity_label'=>$severity,'created_at'=>date('Y-m-d H:i:s')]);
            $progress=grantUserExp($db,$userId,20);
            return $this->json(['status'=>'success','message'=>'Hasil skrining berhasil disimpan (+20 EXP).','test_type'=>$type,'total_score'=>$score,'severity_label'=>$severity,'progress'=>$progress]);
        } catch (\Throwable $e) { return $this->json(['status'=>'error','message'=>'Gagal menyimpan skrining.'],500); }
    }

    private function saveJournal($db,int $userId)
    {
        $title=trim((string)$this->request->getPost('title')); $content=trim((string)$this->request->getPost('content'));
        $allowed=['bahagia','netral','sedih','kecewa','marah','menangis']; $raw=trim((string)$this->request->getPost('mood') ?? 'netral');
        $mood=in_array($raw,$allowed,true)?$raw:'netral';
        if ($title===''||$content==='') return $this->json(['status'=>'error','message'=>'Judul dan isi jurnal wajib diisi.']);
        try {
            $db->table('journals')->insert(['user_id'=>$userId,'title'=>$title,'mood'=>$mood,'content'=>$content,'created_at'=>date('Y-m-d H:i:s')]);
            $progress=grantUserExp($db,$userId,15);
            return $this->json(['status'=>'success','message'=>'Jurnal refleksi tersimpan (+15 EXP).','progress'=>$progress]);
        } catch (\Throwable $e) { return $this->json(['status'=>'error','message'=>'Gagal menyimpan jurnal.'],500); }
    }

    private function postCommunity($db,int $userId)
    {
        $category=trim((string)$this->request->getPost('category') ?? 'Cerita Hari Ini');
        $content=trim((string)$this->request->getPost('content'));
        $allowed=['Cerita Hari Ini','Butuh Semangat','Pencapaian Kecil'];
        if (!in_array($category,$allowed,true)) $category='Cerita Hari Ini';
        if ($content==='') return $this->json(['status'=>'error','message'=>'Tuliskan cerita singkat terlebih dahulu.']);
        $animals=['Rubah Hangat','Kucing Teduh','Rusa Pagi','Burung Senja','Beruang Tenang','Kelinci Awan'];
        $alias=$animals[array_rand($animals)].' #'.random_int(100,999);
        try {
            $db->table('community_posts')->insert(['user_id'=>$userId,'alias_name'=>$alias,'category'=>$category,'content'=>$content,'hug_count'=>0,'created_at'=>date('Y-m-d H:i:s')]);
            $progress=grantUserExp($db,$userId,10);
            return $this->json(['status'=>'success','message'=>'Cerita anonim berhasil dibagikan (+10 EXP).','progress'=>$progress]);
        } catch (\Throwable $e) { return $this->json(['status'=>'error','message'=>'Gagal membagikan cerita. Periksa skema database.'],500); }
    }
}
