<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    protected $allowedFields = ['nama', 'email', 'whatsapp', 'password_hash', 'birth_date', 'level', 'exp', 'chat_quota', 'max_chat_quota', 'remember_token', 'avatar', 'coins', 'active_theme', 'reset_otp', 'reset_otp_expires'];
    protected $useTimestamps = false;
}
