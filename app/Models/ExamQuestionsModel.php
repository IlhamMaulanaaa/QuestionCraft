<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamQuestionsModel extends Model
{
    protected $table            = 'examquestions';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'exam_id',
        'question_id',
    ];
}
