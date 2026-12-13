<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class AddUniqueUsernameIndex extends Migration
{
    public function up()
    {
        $indexes = $this->db->getIndexData('users');
        if (isset($indexes['users_username_unique'])) {
            return;
        }

        $duplicate = $this->db->query(
            'SELECT LOWER(username) AS normalized_username FROM users GROUP BY LOWER(username) HAVING COUNT(*) > 1 LIMIT 1',
        )->getRowArray();

        if ($duplicate !== null) {
            throw new RuntimeException('Duplicate usernames must be resolved before applying the unique username index.');
        }

        $this->forge->addKey('username', false, true, 'users_username_unique');
        $this->forge->processIndexes('users');
    }

    public function down()
    {
        throw new RuntimeException('The unique username index is retained to protect account integrity.');
    }
}
