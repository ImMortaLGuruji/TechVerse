<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNewsSchema extends Migration
{
    public function up()
    {
        // 1. Topics table
        if (!$this->db->tableExists('topics')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'auto_increment' => true],
                'name'        => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
                'slug'        => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
                'description' => ['type' => 'TEXT', 'null' => true],
                'created_at'  => ['type' => 'DATETIME', 'null' => false],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('topics', true);
        }

        // 2. Users table
        if (!$this->db->tableExists('users')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'auto_increment' => true],
                'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
                'email'         => ['type' => 'VARCHAR', 'constraint' => 160, 'unique' => true],
                'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
                'role'          => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'reader'],
                'created_at'    => ['type' => 'DATETIME', 'null' => false],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('users', true);
        }

        // 3. Articles table
        if (!$this->db->tableExists('articles')) {
            $this->forge->addField([
                'id'                => ['type' => 'INT', 'auto_increment' => true],
                'topic_id'          => ['type' => 'INT'],
                'user_id'           => ['type' => 'INT', 'null' => true],
                'title'             => ['type' => 'VARCHAR', 'constraint' => 240],
                'slug'              => ['type' => 'VARCHAR', 'constraint' => 260, 'unique' => true],
                'excerpt'           => ['type' => 'TEXT'],
                'content'           => ['type' => 'TEXT'],
                'author'            => ['type' => 'VARCHAR', 'constraint' => 120],
                'source'            => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'TechVerse'],
                'image_url'         => ['type' => 'TEXT', 'null' => true],
                'read_time_minutes' => ['type' => 'INT', 'default' => 5],
                'published'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'status'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'published'],
                'published_at'      => ['type' => 'DATETIME', 'null' => false],
                'created_at'        => ['type' => 'DATETIME', 'null' => false],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addForeignKey('topic_id', 'topics', 'id', 'CASCADE', 'RESTRICT');
            $this->forge->createTable('articles', true);
        } else {
            // Backward-compatible upgrade for existing v1/v2 database
            if (!$this->db->fieldExists('user_id', 'articles')) {
                $this->forge->addColumn('articles', [
                    'user_id' => ['type' => 'INT', 'null' => true, 'after' => 'topic_id'],
                ]);
            }
            if (!$this->db->fieldExists('status', 'articles')) {
                $this->forge->addColumn('articles', [
                    'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'published', 'after' => 'published'],
                ]);
            }
        }

        // 4. Comments table (with moderation status)
        if (!$this->db->tableExists('comments')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'auto_increment' => true],
                'article_id'  => ['type' => 'INT'],
                'user_id'     => ['type' => 'INT', 'null' => true],
                'author_name' => ['type' => 'VARCHAR', 'constraint' => 120],
                'body'        => ['type' => 'TEXT'],
                'status'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
                'created_at'  => ['type' => 'DATETIME', 'null' => false],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('article_id');
            $this->forge->addForeignKey('article_id', 'articles', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('comments', true);
        }

        // 5. API Tokens table (for stateless Bearer authentication)
        if (!$this->db->tableExists('api_tokens')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'auto_increment' => true],
                'user_id'    => ['type' => 'INT'],
                'token_hash' => ['type' => 'VARCHAR', 'constraint' => 64, 'unique' => true],
                'expires_at' => ['type' => 'DATETIME'],
                'created_at' => ['type' => 'DATETIME', 'null' => false],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('api_tokens', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('api_tokens', true);
        $this->forge->dropTable('comments', true);
    }
}
