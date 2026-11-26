<?php

namespace App\Models;

use CodeIgniter\Model;

class DailyMissionModel extends Model
{
    protected $table = 'daily_missions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'mission_date', 'mission_key', 'progress', 'is_claimed', 'claimed_at'];
    protected $useTimestamps = false;
}
