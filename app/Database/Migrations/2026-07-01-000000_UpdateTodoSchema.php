<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class UpdateTodoSchema extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('updated_at', 'todos')) {
            $this->forge->addColumn('todos', [
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }

        foreach ($this->db->getIndexData('todos') as $index) {
            if (in_array('user_id', $index->fields, true)) {
                return;
            }
        }

        $this->forge->addKey('user_id', false, false, 'todos_user_id_index');
        $this->forge->processIndexes('todos');
    }

    public function down()
    {
        throw new RuntimeException('Task schema changes are retained to preserve user data.');
    }
}
