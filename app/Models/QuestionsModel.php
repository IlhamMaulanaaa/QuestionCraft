<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionsModel extends Model
{
    protected $table            = 'questions';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'user_id',
        'question',
        'options',
        'answer',
        'explanation',
        'subject',
        'topic',
        'difficulty',
        'type',
        'status',
    ];
}
