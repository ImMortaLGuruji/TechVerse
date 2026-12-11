<?php

namespace App\Controllers\Api\V1;

use App\Models\ArticleModel;
use App\Models\CommentModel;
use CodeIgniter\RESTful\ResourceController;

class ArticlesController extends ResourceController
{
    protected $modelName = ArticleModel::class;
    protected $format    = 'json';

    public function index()
    {
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $limit = min(50, max(1, (int) ($this->request->getGet('limit') ?? 6)));
        $category = trim((string) $this->request->getGet('category'));
        $search = trim((string) $this->request->getGet('search'));

        $builder = $this->model
            ->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
            ->join('topics', 'topics.id = articles.topic_id')
            ->where('articles.published', 1);

        if ($category !== '') {
            $builder->where('topics.slug', $category);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('articles.title', $search)
                ->orLike('articles.excerpt', $search)
                ->orLike('articles.author', $search)
                ->groupEnd();
        }

        $total = $builder->countAllResults(false);
        $offset = ($page - 1) * $limit;
        $articles = $builder->orderBy('articles.published_at', 'DESC')->findAll($limit, $offset);

        return $this->respond([
            'status' => 'ok',
            'data'   => $articles,
            'meta'   => [
                'page'        => $page,
                'limit'       => $limit,
                'total'       => $total,
                'total_pages' => (int) ceil($total / $limit),
            ],
        ], 200);
    }

    public function show($idOrSlug = null)
    {
        $article = is_numeric($idOrSlug)
            ? $this->model->getArticleDetail((int) $idOrSlug, null)
            : $this->model->getArticleDetail(null, (string) $idOrSlug);

        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        $comments = (new CommentModel())->getApprovedByArticle((int) $article['id']);
        $article['comments'] = $comments;

        return $this->respond([
            'status' => 'ok',
            'data'   => $article,
        ], 200);
    }

    public function create()
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $errors = $this->validateArticlePayload($payload);
        if (!empty($errors)) {
            return $this->failValidationErrors($errors);
        }

        $user = $this->request->apiUser;
        $title = trim((string) $payload['title']);
        $slug = !empty($payload['slug']) ? slugify((string) $payload['slug']) : slugify($title);
        if ($this->model->where('slug', $slug)->countAllResults() > 0) {
            $slug .= '-' . time();
        }

        $published = ($user['role'] === 'reporter') ? 0 : (int) ($payload['published'] ?? 1);
        $now = date('Y-m-d H:i:s');

        $newId = $this->model->insert([
            'topic_id'          => (int) $payload['topic_id'],
            'user_id'           => $user['id'],
            'title'             => $title,
            'slug'              => $slug,
            'excerpt'           => trim((string) $payload['excerpt']),
            'content'           => trim((string) $payload['content']),
            'author'            => trim((string) ($payload['author'] ?? $user['name'])),
            'source'            => trim((string) ($payload['source'] ?? 'TechVerse')),
            'image_url'         => trim((string) ($payload['image_url'] ?? '/assets/images/tech-hero.svg')),
            'read_time_minutes' => max(1, (int) ($payload['read_time_minutes'] ?? 5)),
            'published'         => $published,
            'status'            => $published ? 'published' : 'draft',
            'published_at'      => $now,
            'created_at'        => $now,
        ]);

        return $this->respondCreated([
            'status'  => 'ok',
            'message' => 'Article created.',
            'data'    => $this->model->find($newId),
        ]);
    }

    public function update($id = null)
    {
        $article = $this->model->find((int) $id);
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        $user = $this->request->apiUser;
        if ($user['role'] === 'reporter' && (int) ($article['user_id'] ?? 0) !== (int) $user['id']) {
            return $this->failForbidden('Reporters can only update their own articles.');
        }

        $payload = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $merged = array_merge($article, $payload);
        $errors = $this->validateArticlePayload($merged);
        if (!empty($errors)) {
            return $this->failValidationErrors($errors);
        }

        $published = ($user['role'] === 'reporter')
            ? (int) $article['published']
            : (int) ($merged['published'] ?? $article['published']);

        $this->model->update((int) $id, [
            'topic_id'          => (int) $merged['topic_id'],
            'title'             => trim((string) $merged['title']),
            'excerpt'           => trim((string) $merged['excerpt']),
            'content'           => trim((string) $merged['content']),
            'author'            => trim((string) $merged['author']),
            'source'            => trim((string) ($merged['source'] ?? 'TechVerse')),
            'image_url'         => trim((string) ($merged['image_url'] ?? $article['image_url'])),
            'read_time_minutes' => max(1, (int) ($merged['read_time_minutes'] ?? 5)),
            'published'         => $published,
            'status'            => $published ? 'published' : 'draft',
        ]);

        return $this->respond([
            'status'  => 'ok',
            'message' => 'Article updated.',
            'data'    => $this->model->find((int) $id),
        ], 200);
    }

    public function delete($id = null)
    {
        $article = $this->model->find((int) $id);
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        $user = $this->request->apiUser;
        if ($user['role'] === 'reporter' && (int) ($article['user_id'] ?? 0) !== (int) $user['id']) {
            return $this->failForbidden('Reporters can only delete their own articles.');
        }

        $this->model->delete((int) $id);

        return $this->respondDeleted([
            'status'  => 'ok',
            'message' => 'Article deleted.',
        ]);
    }

    private function validateArticlePayload(array $payload): array
    {
        $errors = [];
        if (empty($payload['title']) || strlen(trim((string) $payload['title'])) < 5) {
            $errors['title'] = 'Title must be at least 5 characters.';
        }
        if (empty($payload['topic_id']) || (int) $payload['topic_id'] <= 0) {
            $errors['topic_id'] = 'Valid topic_id is required.';
        }
        if (empty($payload['excerpt']) || strlen(trim((string) $payload['excerpt'])) < 10) {
            $errors['excerpt'] = 'Excerpt must be at least 10 characters.';
        }
        if (empty($payload['content']) || strlen(trim((string) $payload['content'])) < 20) {
            $errors['content'] = 'Content must be at least 20 characters.';
        }
        return $errors;
    }
}
