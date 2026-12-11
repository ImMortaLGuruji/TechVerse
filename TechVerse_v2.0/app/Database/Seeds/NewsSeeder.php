<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Seed 4 Course Roles (admin, editor, reporter, reader) if missing
        $users = [
            [
                'name'          => 'TechVerse Admin',
                'email'         => 'admin@techverse.io',
                'password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
                'role'          => 'admin',
                'created_at'    => $now,
            ],
            [
                'name'          => 'Chief Editor',
                'email'         => 'editor@techverse.io',
                'password_hash' => password_hash('editor123', PASSWORD_BCRYPT),
                'role'          => 'editor',
                'created_at'    => $now,
            ],
            [
                'name'          => 'Staff Reporter',
                'email'         => 'reporter@techverse.io',
                'password_hash' => password_hash('reporter123', PASSWORD_BCRYPT),
                'role'          => 'reporter',
                'created_at'    => $now,
            ],
            [
                'name'          => 'Tech Reader',
                'email'         => 'reader@techverse.io',
                'password_hash' => password_hash('reader123', PASSWORD_BCRYPT),
                'role'          => 'reader',
                'created_at'    => $now,
            ],
        ];

        foreach ($users as $u) {
            $exists = $this->db->table('users')->where('email', $u['email'])->countAllResults();
            if ($exists === 0) {
                $this->db->table('users')->insert($u);
            }
        }

        // Seed initial moderated comments if comments table is empty
        if ($this->db->tableExists('comments') && $this->db->table('comments')->countAllResults() === 0) {
            $firstArticle = $this->db->table('articles')->orderBy('id', 'ASC')->limit(1)->get()->getRowArray();
            if ($firstArticle) {
                $this->db->table('comments')->insertBatch([
                    [
                        'article_id'  => $firstArticle['id'],
                        'user_id'     => null,
                        'author_name' => 'Dev Lead',
                        'body'        => 'Very insightful breakdown. Moving from prompt chains to autonomous planning loops is definitely the biggest architectural shift this year.',
                        'status'      => 'approved',
                        'created_at'  => $now,
                    ],
                    [
                        'article_id'  => $firstArticle['id'],
                        'user_id'     => null,
                        'author_name' => 'Researcher',
                        'body'        => 'State management and deterministic tool verification remain the key production challenges. Looking forward to the follow-up piece!',
                        'status'      => 'approved',
                        'created_at'  => $now,
                    ],
                ]);
            }
        }
    }
}
