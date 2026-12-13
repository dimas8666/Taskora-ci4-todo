<?php

namespace App\Models;

use CodeIgniter\Model;

class TodoModel extends Model
{
    protected $table = 'todos';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'task',
        'priority',
        'status',
        'created_at',
        'updated_at',
        'due_date',
        'completed_at',
    ];

    protected $useTimestamps = false;
}