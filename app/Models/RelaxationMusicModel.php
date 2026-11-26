<?php

namespace App\Models;

use CodeIgniter\Model;

class RelaxationMusicModel extends Model
{
    protected $table = 'relaxation_music';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    protected $allowedFields = ['title', 'artist', 'category', 'duration', 'audio_url'];
    protected $useTimestamps = false;
}
