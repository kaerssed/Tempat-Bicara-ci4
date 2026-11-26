<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Email\Email;

class Auth extends BaseController
{
    public function login()
    {
        if ($this->request->getMethod() === 'POST' && $this->request->getPost('form_type') === 'email_reset_ajax') {
            return $this->handleEmailReset();
        }

        if ($this->request->getMethod() === 'POST' && $this->request->getPost('form_type') === 'login') {
            $email     = trim((string)$this->request->getPost('email'));
            $password  = (string)$this->request->getPost('password');
            $birthDate = trim((string)$this->request->getPost('birth_date'));
            $remember  = (bool)$this->request->getPost('remember_me');
            $error     = '';

            if (!isAdult($birthDate)) {
                $error = 'Akses ditolak. Usia minimal untuk mengakses Tempat Bicara adalah 18 tahun.';
            } else {
                $users = new UserModel();
                $user  = $users->where('email', $email)->first();

                if ($user && password_verify($password, (string)$user['password_hash'])) {
                    if (!empty($user['birth_date']) && !isAdult($user['birth_date'])) {
                        $error = 'Akun ini belum memenuhi syarat usia minimal 18 tahun.';
                    } elseif (!empty($user['birth_date']) && $user['birth_date'] !== $birthDate) {
                        $error = 'Tanggal lahir tidak sesuai dengan data akun yang terdaftar.';
                    } else {
                        if (empty($user['birth_date'])) {
                            $users->update($user['id'], ['birth_date' => $birthDate]);
                        }
                        session()->regenerate(true);
                        session()->set('user_id', (int)$user['id']);

                        if ($remember) {
                            $rawToken = bin2hex(random_bytes(32));
                            $users->update($user['id'], ['remember_token' => hash('sha256', $rawToken)]);
                            setcookie('tb_remember', $rawToken, [
                                'expires'  => time() + 86400 * 30,
                                'path'     => '/',
                                'secure'   => false,
                                'httponly' => true,
                                'samesite' => 'Lax',
                            ]);
                        }
                        return redirect()->to(site_url('/'));
                    }
                } else {
                    $error = 'Email atau password yang kamu masukkan belum sesuai.';
                }
            }
        } else {
            $user = $this->currentUser();
            if ($user) {
                return redirect()->to(site_url('/'));
            }
            $error = $this->request->getGet('error') === 'underage'
                ? 'Akses dibatasi. Kamu harus berusia minimal 18 tahun untuk menggunakan Tempat Bicara.'
                : '';
        }

        $maxBirthDate = date('Y-m-d', strtotime('-18 years'));
        $success      = '';

        return view('auth/login', compact('maxBirthDate', 'error', 'success'));
    }

    public function register()
    {
        $error        = '';
        $maxBirthDate = date('Y-m-d', strtotime('-18 years'));

        if ($this->request->getMethod() === 'POST') {
            $nama      = trim((string)$this->request->getPost('nama'));
            $email     = trim((string)$this->request->getPost('email'));
            $birthDate = trim((string)$this->request->getPost('birth_date'));
            $password  = (string)$this->request->getPost('password');
            $confirm   = (string)$this->request->getPost('confirm_password');

            if ($nama === '' || $email === '' || $birthDate === '' || strlen($password) < 6) {
                $error = 'Semua kolom wajib diisi dan password minimal 6 karakter.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Format email tidak valid.';
            } elseif (!isAdult($birthDate)) {
                $error = 'Pendaftaran ditolak. Pengguna harus berusia minimal 18 tahun.';
            } elseif ($password !== $confirm) {
                $error = 'Konfirmasi password tidak cocok.';
            } else {
                $users = new UserModel();
                if ($users->where('email', $email)->first()) {
                    $error = 'Email ini sudah terdaftar. Silakan login.';
                } else {
                    $db = $this->db();
                    $db->transBegin();
                    try {
                        $users->insert([
                            'nama'           => $nama,
                            'email'          => $email,
                            'password_hash'  => password_hash($password, PASSWORD_DEFAULT),
                            'birth_date'     => $birthDate,
                            'level'          => 1,
                            'exp'            => 0,
                            'chat_quota'     => 20,
                            'max_chat_quota' => 20,
                        ]);
                        $newUserId = (int)$users->getInsertID();
                        $db->table('journals')->insert([
                            'user_id' => $newUserId,
                            'title'   => 'Hari Pertama di Tempat Bicara',
                            'content' => 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.',
                            'mood'    => 'tenang',
                        ]);
                        $db->transCommit();
                        session()->regenerate(true);
                        session()->set([
                            'user_id'                  => $newUserId,
                            'show_onboarding_tutorial' => true,
                        ]);
                        return redirect()->to(site_url('/'));
                    } catch (\Throwable $e) {
                        $db->transRollback();
                        $error = 'Pendaftaran belum berhasil. Periksa koneksi database dan coba kembali.';
                    }
                }
            }
        }

        return view('auth/register', compact('error', 'maxBirthDate'));
    }

    public function resetEmail()
    {
        return $this->handleEmailReset();
    }

    public function logout()
    {
        $userId = session()->get('user_id');
        if ($userId) {
            $this->db()->table('users')->where('id', (int)$userId)->update(['remember_token' => null]);
        }
        setcookie('tb_remember', '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        session()->destroy();
        return redirect()->to(site_url('login.php'));
    }

    private function ensureOtpColumns($db): void
    {
        try {
            $fields = $db->getFieldNames('users');
            if (!in_array('reset_otp', $fields, true)) {
                $db->query("ALTER TABLE users ADD COLUMN reset_otp VARCHAR(10) NULL");
            }
            if (!in_array('reset_otp_expires', $fields, true)) {
                $db->query("ALTER TABLE users ADD COLUMN reset_otp_expires DATETIME NULL");
            }
        } catch (\Throwable $e) {
            // Abaikan jika kolom sudah ada
        }
    }

    private function handleEmailReset()
    {
        $step  = trim((string)$this->request->getPost('reset_step'));
        $email = strtolower(trim((string)$this->request->getPost('email')));
        $db    = $this->db();

        $this->ensureOtpColumns($db);

        if ($step === 'send_otp') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->json(['ok' => false, 'message' => 'Masukkan alamat email yang valid (contoh: nama@email.com).']);
            }

            $target = $db->table('users')
                ->select('id, nama, email')
                ->where('LOWER(email)', $email)
                ->get()
                ->getRowArray();

            if (!$target) {
                return $this->json(['ok' => false, 'message' => 'Email tersebut belum terdaftar pada akun mana pun.']);
            }

            $otp     = (string)random_int(100000, 999999);
            $expires = date('Y-m-d H:i:s', strtotime('+5 minutes'));

            $db->table('users')->where('id', $target['id'])->update([
                'reset_otp'         => $otp,
                'reset_otp_expires' => $expires,
            ]);

            $send = $this->sendEmailOtpGateway($target['email'], (string)$target['nama'], $otp);

            if (empty($send['ok'])) {
                return $this->json([
                    'ok'      => false,
                    'message' => 'Gagal mengirim OTP ke email: ' . ($send['error'] ?? 'Periksa konfigurasi SMTP di file .env.'),
                ]);
            }

            if (!empty($send['simulated'])) {
                return $this->json([
                    'ok'      => true,
                    'message' => 'Mode Simulasi Localhost: Kode OTP kamu adalah ' . $otp . ' (isi SMTP Gmail di .env untuk kirim ke inbox asli).',
                ]);
            }

            return $this->json([
                'ok'      => true,
                'message' => 'Kode OTP 6 digit telah dikirim ke ' . $target['email'] . ' (berlaku 5 menit). Cek Inbox atau folder Spam.',
            ]);
        }

        if ($step === 'verify_reset') {
            $otpInput = trim((string)$this->request->getPost('otp_code'));
            $newPass  = (string)$this->request->getPost('new_password');

            if ($otpInput === '' || strlen($newPass) < 6) {
                return $this->json(['ok' => false, 'message' => 'Kode OTP wajib diisi dan password baru minimal 6 karakter.']);
            }

            $target = $db->table('users')
                ->select('id, reset_otp, reset_otp_expires')
                ->where('LOWER(email)', $email)
                ->get()
                ->getRowArray();

            if (!$target || empty($target['reset_otp'])) {
                return $this->json(['ok' => false, 'message' => 'Permintaan OTP tidak ditemukan. Silakan kirim ulang kode OTP.']);
            }

            if (!empty($target['reset_otp_expires']) && strtotime((string)$target['reset_otp_expires']) < time()) {
                return $this->json(['ok' => false, 'message' => 'Kode OTP sudah kedaluwarsa (lebih dari 5 menit). Silakan minta kode baru.']);
            }

            if (!hash_equals((string)$target['reset_otp'], $otpInput)) {
                return $this->json(['ok' => false, 'message' => 'Kode OTP tidak sesuai. Periksa kembali email kamu.']);
            }

            $db->table('users')->where('id', $target['id'])->update([
                'password_hash'     => password_hash($newPass, PASSWORD_DEFAULT),
                'remember_token'    => null,
                'reset_otp'         => null,
                'reset_otp_expires' => null,
            ]);

            return $this->json([
                'ok'      => true,
                'message' => 'Password berhasil diperbarui! Silakan login dengan password barumu.',
            ]);
        }

        return $this->json(['ok' => false, 'message' => 'Langkah verifikasi tidak dikenali.']);
    }

    private function sendEmailOtpGateway(string $toEmail, string $userName, string $otp): array
    {
        $smtpUser = trim((string)env('email.SMTPUser', ''));
        $smtpPass = preg_replace('/\s+/', '', (string)env('email.SMTPPass', ''));

        if ($smtpUser === '' || $smtpPass === '' || $smtpPass === '16_digit_app_password_gmail') {
            return ['ok' => true, 'simulated' => true];
        }

        if (!extension_loaded('openssl')) {
            return ['ok' => false, 'error' => 'Ekstensi PHP OpenSSL belum aktif di php.ini XAMPP.'];
        }

        $fromEmail = trim((string)env('email.fromEmail', $smtpUser));
        $fromName  = trim((string)env('email.fromName', 'Tempat Bicara'));
        $safeName  = htmlspecialchars($userName, ENT_QUOTES, 'UTF-8');

        $htmlBody = '
            <div style="font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; padding: 24px; background-color: #FAF7F2; border-radius: 16px; border: 1px solid #E7E5E4;">
                <h2 style="color: #D95D39; margin: 0 0 8px 0;">Tempat Bicara</h2>
                <p style="color: #44403C; font-size: 14px; line-height: 1.6;">Halo <strong>' . $safeName . '</strong>,</p>
                <p style="color: #44403C; font-size: 14px; line-height: 1.6;">Kami menerima permintaan untuk mengatur ulang password akunmu. Gunakan kode OTP berikut:</p>
                <div style="background: #FFFFFF; border: 2px dashed #D95D39; border-radius: 12px; padding: 16px; text-align: center; margin: 20px 0;">
                    <span style="font-size: 28px; font-weight: 800; letter-spacing: 6px; color: #1C1917;">' . $otp . '</span>
                </div>
                <p style="color: #78716C; font-size: 12px; line-height: 1.5;">Kode ini berlaku selama <strong>5 menit</strong>. Demi keamanan akunmu, jangan bagikan kode ini kepada siapa pun.</p>
            </div>
        ';

        // Coba konfigurasi utama (.env) lalu fallback otomatis ke port 465 SSL jika gagal
        $attempts = [
            [
                'port'   => (int)env('email.SMTPPort', 587),
                'crypto' => (string)env('email.SMTPCrypto', 'tls'),
            ],
            [
                'port'   => 465,
                'crypto' => 'ssl',
            ],
        ];

        $lastError = 'SMTP gagal mengirim.';

        foreach ($attempts as $idx => $cfg) {
            if ($idx > 0 && $cfg['port'] === $attempts[0]['port'] && $cfg['crypto'] === $attempts[0]['crypto']) {
                continue;
            }

            try {
                $mailer = new Email();
                $mailer->initialize([
                    'protocol'    => 'smtp',
                    'SMTPHost'    => (string)env('email.SMTPHost', 'smtp.gmail.com'),
                    'SMTPUser'    => $smtpUser,
                    'SMTPPass'    => $smtpPass,
                    'SMTPPort'    => $cfg['port'],
                    'SMTPCrypto'  => $cfg['crypto'],
                    'SMTPTimeout' => 20,
                    'mailType'    => 'html',
                    'charset'     => 'UTF-8',
                    'validate'    => false,
                    'newline'     => "\r\n",
                    'CRLF'        => "\r\n",
                ]);

                $mailer->setFrom($fromEmail, $fromName);
                $mailer->setTo($toEmail);
                $mailer->setSubject('Kode OTP Reset Password (' . $otp . ') — Tempat Bicara');
                $mailer->setMessage($htmlBody);

                if ($mailer->send(false)) {
                    return ['ok' => true, 'simulated' => false];
                }

                $rawDebug  = strip_tags($mailer->printDebugger(['headers']));
                $lastError = trim(preg_replace('/\s+/', ' ', $rawDebug));

                // Jika errornya karena password/username ditolak Gmail (535), tidak perlu retry port lain
                if (str_contains($lastError, '535') || stripos($lastError, 'Username and Password not accepted') !== false) {
                    return [
                        'ok'    => false,
                        'error' => 'Username/App Password Gmail ditolak (535). Buat ulang App Password 16 huruf baru untuk ' . $smtpUser . '.',
                    ];
                }
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
            }
        }

        return [
            'ok'    => false,
            'error' => mb_substr($lastError, 0, 220),
        ];
    }
}