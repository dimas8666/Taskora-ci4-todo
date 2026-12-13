<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class AddTaskScheduling extends Migration
{
    public function up()
    {
        $fields = [];

        if (! $this->db->fieldExists('due_date', 'todos')) {
            $fields['due_date'] = [
                'type' => 'DATE',
                'null' => true,
            ];
        }

        if (! $this->db->fieldExists('completed_at', 'todos')) {
            $fields['completed_at'] = [
                'type' => 'DATETIME',
                'null' => true,
            ];
        }

        if ($fields !== []) {
            $this->forge->addColumn('todos', $fields);
        }
    }

    public function down()
    {
        throw new RuntimeException('Task scheduling data is retained to preserve user data.');
    }
}
