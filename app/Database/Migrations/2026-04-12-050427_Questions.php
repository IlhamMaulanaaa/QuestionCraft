<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Questions extends Migration
{
    public function up()
    {
        // questions
        // - id (PK)
        // - user_id (FK → users.id)
        // - question (text)
        // - options (json)
        // - answer (string)
        // - explanation (text)
        // - subject (string)
        // - topic (string)
        // - difficulty (enum: easy, medium, hard)
        // - type (enum: mcq, essay)
        // - status (enum: draft, approved)
        // - created_at
        // - updated_at
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'question' => [
                'type' => 'TEXT',
            ],
            'options' => [
                'type' => 'JSON',
            ],
            'answer' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'explanation' => [
                'type' => 'TEXT',
            ],
            'subject' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'topic' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'difficulty' => [
                'type' => 'ENUM',
                'constraint' => ['easy', 'medium', 'hard'],
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['multiple choice', 'essay'],
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['draft', 'approved'],
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('questions');
    }

    public function down()
    {
        $this->forge->dropTable('questions');
    }
}
