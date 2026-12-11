<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table            = 'comments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'article_id',
        'user_id',
        'author_name',
        'body',
        'status',
        'created_at',
    ];

    public function getApprovedByArticle(int $articleId): array
    {
        return $this->where('article_id', $articleId)
            ->where('status', 'approved')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function getAllForModeration(): array
    {
        return $this->select('comments.*, articles.title AS article_title, articles.slug AS article_slug')
            ->join('articles', 'articles.id = comments.article_id', 'left')
            ->orderBy('comments.created_at', 'DESC')
            ->findAll();
    }
}
