<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamsModel extends Model
{
    protected $table            = 'exams';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'user_id',
        'title',
        'subject',
        'grade_level',
    ];
}
