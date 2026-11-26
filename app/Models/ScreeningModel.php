<?php

namespace App\Models;

use CodeIgniter\Model;

class ScreeningModel extends Model
{
    protected $table = 'screenings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'test_type', 'total_score', 'severity_label', 'created_at'];
    protected $useTimestamps = false;
}
