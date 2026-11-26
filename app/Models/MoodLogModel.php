<?php

namespace App\Models;

use CodeIgniter\Model;

class MoodLogModel extends Model
{
    protected $table = 'mood_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'mood_type', 'note', 'logged_date', 'created_at'];
    protected $useTimestamps = false;
}
