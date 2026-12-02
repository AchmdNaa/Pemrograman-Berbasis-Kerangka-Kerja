<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * FR-004 Lupa & reset password.
 * Yang disimpan HASH token (sha256), bukan token aslinya. Kalau DB bocor,
 * token di DB tidak bisa langsung dipakai untuk reset password orang.
 */
class AddPasswordResetToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'reset_token_hash' => ['type' => 'CHAR', 'constraint' => 64, 'null' => true, 'after' => 'status'],
            'reset_expires_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'reset_token_hash'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['reset_token_hash', 'reset_expires_at']);
    }
}
