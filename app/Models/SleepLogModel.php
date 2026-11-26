<?php

namespace App\Models;

use CodeIgniter\Model;

class SleepLogModel extends Model
{
    protected $table = 'sleep_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'sleep_hours', 'energy_level', 'logged_date', 'created_at'];
    protected $useTimestamps = false;
}
