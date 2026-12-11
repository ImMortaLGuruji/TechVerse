<?php

namespace App\Controllers\Api\V1;

use App\Models\ArticleModel;
use App\Models\CommentModel;
use CodeIgniter\RESTful\ResourceController;

class CommentsController extends ResourceController
{
    protected $modelName = CommentModel::class;
    protected $format    = 'json';

    public function index($articleId = null)
    {
        $article = (new ArticleModel())->find((int) $articleId);
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        return $this->respond([
            'status' => 'ok',
            'data'   => $this->model->getApprovedByArticle((int) $articleId),
        ], 200);
    }

    public function create($articleId = null)
    {
        $article = (new ArticleModel())->find((int) $articleId);
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $authorName = trim((string) ($payload['author_name'] ?? ''));
        $body = trim((string) ($payload['body'] ?? ''));

        $errors = [];
        if (strlen($authorName) < 2) {
            $errors['author_name'] = 'Author name must be at least 2 characters.';
        }
        if (strlen($body) < 3) {
            $errors['body'] = 'Comment body must be at least 3 characters.';
        }
        if (!empty($errors)) {
            return $this->failValidationErrors($errors);
        }

        $now = date('Y-m-d H:i:s');
        $newId = $this->model->insert([
            'article_id'  => (int) $articleId,
            'user_id'     => null,
            'author_name' => $authorName,
            'body'        => $body,
            'status'      => 'approved',
            'created_at'  => $now,
        ]);

        return $this->respondCreated([
            'status'  => 'ok',
            'message' => 'Comment posted.',
            'data'    => $this->model->find($newId),
        ]);
    }
}
