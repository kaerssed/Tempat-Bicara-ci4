<?php

namespace App\Controllers;

class DashboardAjax extends BaseController
{
    public function handle()
    {
        if (strtolower((string)$this->request->getMethod()) !== 'post') {
            return $this->json(['status' => 'error', 'message' => 'Metode tidak diizinkan.'], 405);
        }

        $user = $this->currentUser();
        if (!$user) {
            return $this->json(['status' => 'error', 'message' => 'Sesi login berakhir. Silakan login kembali.'], 401);
        }

        $db     = $this->db();
        $userId = (int)$user['id'];
        $today  = date('Y-m-d');
        $action = (string)($this->request->getPost('ajax_action') ?? $this->request->getPost('action') ?? '');

        if ($action === 'set_theme') {
            $key    = (string)($this->request->getPost('theme_key') ?? 'default');
            $themes = getThemeCatalog();
            if (!isset($themes[$key])) {
                return $this->json(['status' => 'error', 'message' => 'Tema tidak ditemukan.'], 400);
            }
            $meta = $themes[$key];
            if (!isThemeUnlocked($meta, (int)($user['level'] ?? 1), (int)($user['exp'] ?? 0))) {
                return $this->json(['status' => 'error', 'message' => "Tema {$meta['name']} terkunci! Capai Level {$meta['min_level']} ({$meta['min_exp']} EXP) untuk membukanya."]);
            }
            $db->table('users')->where('id', $userId)->update(['active_theme' => $key]);
            return $this->json(['status' => 'success', 'active_theme' => $key, 'message' => "Tema {$meta['name']} berhasil diterapkan!"]);
        }

        if ($action === 'track_mission') {
            $key     = (string)($this->request->getPost('mission_key') ?? '');
            $catalog = getDailyMissionCatalog();
            if (!isset($catalog[$key])) {
                return $this->json(['status' => 'error', 'message' => 'Misi tidak dikenal.'], 400);
            }
            $target = (int)$catalog[$key]['target'];
            $row    = $db->table('daily_missions')->where(['user_id' => $userId, 'mission_date' => $today, 'mission_key' => $key])->get()->getRowArray();
            if (!$row) {
                $db->table('daily_missions')->insert(['user_id' => $userId, 'mission_date' => $today, 'mission_key' => $key, 'progress' => 1, 'is_claimed' => 0]);
            } else {
                $db->table('daily_missions')->where('id', $row['id'])->update(['progress' => min($target, (int)$row['progress'] + 1)]);
            }
            $state = syncAndGetDailyMissions($db, $userId, $today);
            return $this->json(['status' => 'success', 'mission_state' => $state]);
        }

        if ($action === 'claim_mission') {
            $key     = (string)($this->request->getPost('mission_key') ?? '');
            $catalog = getDailyMissionCatalog();
            if (!isset($catalog[$key])) {
                return $this->json(['status' => 'error', 'message' => 'Misi tidak ditemukan.'], 400);
            }
            syncAndGetDailyMissions($db, $userId, $today);
            $row  = $db->table('daily_missions')->where(['user_id' => $userId, 'mission_date' => $today, 'mission_key' => $key])->get()->getRowArray();
            $meta = $catalog[$key];
            if (!$row || (int)$row['progress'] < (int)$meta['target']) {
                return $this->json(['status' => 'error', 'message' => 'Selesaikan misi ini terlebih dahulu untuk mengklaim hadiah.']);
            }
            if ((int)$row['is_claimed'] === 1) {
                return $this->json(['status' => 'error', 'message' => 'Hadiah misi ini sudah diklaim hari ini.']);
            }
            $db->table('daily_missions')->where('id', $row['id'])->update(['is_claimed' => 1, 'claimed_at' => date('Y-m-d H:i:s')]);
            $progress = addExp($db, $userId, (int)$meta['xp']);
            $state    = syncAndGetDailyMissions($db, $userId, $today);
            return $this->json(['status' => 'success', 'message' => 'Berhasil klaim +' . (int)$meta['xp'] . ' EXP!', 'progress' => $progress, 'mission_state' => $state]);
        }

        if ($action === 'update_profile') {
            return $this->updateProfile($db, $user, $userId);
        }

        if ($action === 'save_mood') {
            $allowed = ['bahagia', 'netral', 'sedih', 'kecewa', 'marah', 'menangis'];
            $raw     = (string)($this->request->getPost('mood_type') ?? 'bahagia');
            $mood    = in_array($raw, $allowed, true) ? $raw : 'bahagia';
            $now     = date('Y-m-d H:i:s');
            try {
                $db->table('mood_logs')->insert(['user_id' => $userId, 'mood_type' => $mood, 'logged_date' => $today, 'created_at' => $now]);
                $progress = addExp($db, $userId, 15);
                $state    = syncAndGetDailyMissions($db, $userId, $today);
                return $this->json(['status' => 'success', 'mood_type' => $mood, 'time' => date('H:i'), 'message' => 'Perasaanmu hari ini tercatat (+15 EXP).', 'progress' => $progress, 'mission_state' => $state]);
            } catch (\Throwable $e) {
                return $this->json(['status' => 'error', 'message' => 'Gagal menyimpan mood.'], 500);
            }
        }

        if ($action === 'update_journal') {
            return $this->updateJournal($db, $userId);
        }

        if ($action === 'delete_journal') {
            return $this->deleteJournal($db, $userId);
        }

        return $this->json(['status' => 'error', 'message' => 'Aksi tidak dikenal.'], 400);
    }

    private function resolveJournalSchema($db): ?array
    {
        $candidates = ['journals', 'journal_entries', 'user_journals', 'jurnal'];
        $tableName  = null;

        foreach ($candidates as $tbl) {
            if ($db->tableExists($tbl)) {
                $tableName = $tbl;
                break;
            }
        }

        if ($tableName === null) {
            return null;
        }

        $fields     = $db->getFieldNames($tableName);
        $contentCol = in_array('content', $fields, true) ? 'content' : (in_array('body', $fields, true) ? 'body' : null);

        return [
            'table'      => $tableName,
            'hasId'      => in_array('id', $fields, true),
            'hasUserId'  => in_array('user_id', $fields, true),
            'hasTitle'   => in_array('title', $fields, true),
            'hasMood'    => in_array('mood', $fields, true),
            'contentCol' => $contentCol,
            'hasCreated' => in_array('created_at', $fields, true),
            'hasUpdated' => in_array('updated_at', $fields, true),
        ];
    }

    private function updateJournal($db, int $userId)
    {
        $schema = $this->resolveJournalSchema($db);
        if (!$schema || !$schema['contentCol']) {
            return $this->json(['status' => 'error', 'message' => 'Tabel jurnal tidak ditemukan di database.'], 500);
        }

        $id        = (int)($this->request->getPost('id') ?? $this->request->getPost('journal_id') ?? 0);
        $origTitle = trim((string)($this->request->getPost('orig_title') ?? ''));
        $origDate  = trim((string)($this->request->getPost('orig_created_at') ?? ''));
        $title     = trim((string)($this->request->getPost('title') ?? ''));
        $mood      = trim((string)($this->request->getPost('mood') ?? 'Tenang'));
        $content   = trim((string)($this->request->getPost('content') ?? ''));

        if ($title === '' || $content === '') {
            return $this->json(['status' => 'error', 'message' => 'Judul dan isi jurnal wajib diisi.'], 400);
        }

        try {
            $builder = $db->table($schema['table']);
            if ($schema['hasUserId']) {
                $builder->where('user_id', $userId);
            }

            if ($id > 0 && $schema['hasId']) {
                $builder->where('id', $id);
            } elseif ($origTitle !== '' && $schema['hasTitle']) {
                $builder->where('title', $origTitle);
                if ($origDate !== '' && $schema['hasCreated']) {
                    $builder->where('created_at', $origDate);
                }
            } else {
                return $this->json(['status' => 'error', 'message' => 'Data jurnal tidak dikenali untuk diperbarui.'], 400);
            }

            $existing = $builder->get()->getRowArray();
            if (!$existing) {
                return $this->json(['status' => 'error', 'message' => 'Catatan jurnal tidak ditemukan.'], 404);
            }

            $updateData = [
                $schema['contentCol'] => $content,
            ];
            if ($schema['hasTitle']) {
                $updateData['title'] = $title;
            }
            if ($schema['hasMood']) {
                $updateData['mood'] = $mood;
            }
            if ($schema['hasUpdated']) {
                $updateData['updated_at'] = date('Y-m-d H:i:s');
            }

            $updBuilder = $db->table($schema['table']);
            if ($schema['hasUserId']) {
                $updBuilder->where('user_id', $userId);
            }
            if ($schema['hasId'] && isset($existing['id'])) {
                $updBuilder->where('id', (int)$existing['id']);
            } else {
                if ($schema['hasTitle']) {
                    $updBuilder->where('title', $origTitle);
                }
                if ($origDate !== '' && $schema['hasCreated']) {
                    $updBuilder->where('created_at', $origDate);
                }
            }

            $updBuilder->update($updateData);

            return $this->json([
                'status'  => 'success',
                'message' => 'Catatan jurnal berhasil diperbarui.',
                'id'      => (int)($existing['id'] ?? $id),
            ]);
        } catch (\Throwable $e) {
            return $this->json(['status' => 'error', 'message' => 'Gagal memperbarui catatan jurnal.'], 500);
        }
    }

    private function deleteJournal($db, int $userId)
    {
        $schema = $this->resolveJournalSchema($db);
        if (!$schema) {
            return $this->json(['status' => 'error', 'message' => 'Tabel jurnal tidak ditemukan di database.'], 500);
        }

        $id      = (int)($this->request->getPost('id') ?? $this->request->getPost('journal_id') ?? 0);
        $title   = trim((string)($this->request->getPost('title') ?? ''));
        $rawDate = trim((string)($this->request->getPost('created_at') ?? ''));

        try {
            $builder = $db->table($schema['table']);
            if ($schema['hasUserId']) {
                $builder->where('user_id', $userId);
            }

            if ($id > 0 && $schema['hasId']) {
                $builder->where('id', $id);
            } elseif ($title !== '' && $schema['hasTitle']) {
                $builder->where('title', $title);
                if ($rawDate !== '' && $schema['hasCreated']) {
                    $builder->where('created_at', $rawDate);
                }
            } else {
                return $this->json(['status' => 'error', 'message' => 'Data jurnal tidak dikenali untuk dihapus.'], 400);
            }

            $builder->delete();

            return $this->json([
                'status'  => 'success',
                'message' => 'Catatan jurnal berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            return $this->json(['status' => 'error', 'message' => 'Gagal menghapus catatan jurnal.'], 500);
        }
    }

    private function updateProfile($db, array $user, int $userId)
    {
        $nama  = trim((string)$this->request->getPost('nama'));
        $email = trim((string)$this->request->getPost('email'));
        if ($nama === '' || $email === '') {
            return $this->json(['status' => 'error', 'message' => 'Nama lengkap dan email wajib diisi.']);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json(['status' => 'error', 'message' => 'Format email tidak valid.']);
        }
        $duplicate = $db->table('users')->where('email', $email)->where('id !=', $userId)->countAllResults();
        if ($duplicate) {
            return $this->json(['status' => 'error', 'message' => 'Email sudah digunakan oleh akun lain.']);
        }

        $avatarPath = $user['avatar'] ?? null;
        $file       = $this->request->getFile('avatar');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->hasMoved()) {
                return $this->json(['status' => 'error', 'message' => 'Gagal mengunggah file foto.']);
            }
            if ($file->getSize() > 3 * 1024 * 1024) {
                return $this->json(['status' => 'error', 'message' => 'Ukuran foto maksimal 3 MB.']);
            }
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            $mime    = $file->getMimeType();
            if (!isset($allowed[$mime])) {
                return $this->json(['status' => 'error', 'message' => 'Format foto harus JPG, PNG, WEBP, atau GIF.']);
            }
            $folder = FCPATH . 'uploads/avatars';
            if (!is_dir($folder) && !mkdir($folder, 0755, true) && !is_dir($folder)) {
                return $this->json(['status' => 'error', 'message' => 'Folder upload tidak tersedia.'], 500);
            }
            $filename = 'avatar_' . $userId . '_' . time() . '.' . $allowed[$mime];
            try {
                $file->move($folder, $filename);
            } catch (\Throwable $e) {
                return $this->json(['status' => 'error', 'message' => 'Gagal menyimpan file foto ke server.'], 500);
            }
            if ($avatarPath && str_starts_with($avatarPath, 'uploads/avatars/')) {
                $old = FCPATH . $avatarPath;
                if (is_file($old)) {
                    @unlink($old);
                }
            }
            $avatarPath = 'uploads/avatars/' . $filename;
        }

        $db->table('users')->where('id', $userId)->update(['nama' => $nama, 'email' => $email, 'avatar' => $avatarPath]);
        return $this->json(['status' => 'success', 'message' => 'Profil berhasil diperbarui.', 'nama' => $nama, 'email' => $email, 'avatar' => $avatarPath]);
    }
}