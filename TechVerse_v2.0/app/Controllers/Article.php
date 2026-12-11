<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CommentModel;

class Article extends BaseController
{
    protected ArticleModel $articleModel;
    protected CommentModel $commentModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
        $this->commentModel = new CommentModel();
    }

    public function index($param = null): string
    {
        $id = $this->request->getGet('id') ?? (is_numeric($param) ? (int) $param : null);
        $slug = $this->request->getGet('slug') ?? (!is_numeric($param) && !empty($param) ? $param : null);

        $article = $this->articleModel->getArticleDetail($id, $slug);

        $title = $article['title'] ?? 'Article Not Found';
        $paragraphs = !empty($article['content']) ? explode("\n\n", $article['content']) : [$article['excerpt'] ?? ''];
        $comments = !empty($article['id']) ? $this->commentModel->getApprovedByArticle((int) $article['id']) : [];

        $data = [
            'pageTitle'       => e($title) . ' - TechVerse',
            'metaDescription' => e($article['excerpt'] ?? ''),
            'activeNav'       => '',
            'article'         => $article,
            'paragraphs'      => $paragraphs,
            'comments'        => $comments,
            'flashSuccess'    => session()->getFlashdata('flash_success'),
            'flashError'      => session()->getFlashdata('flash_error'),
        ];

        return view('article', $data);
    }

    public function comment($articleId)
    {
        $articleId = (int) $articleId;
        $article = $this->articleModel->find($articleId);
        if (!$article) {
            return redirect()->to('/');
        }

        $user = current_user();
        $authorName = trim((string) ($user['name'] ?? $this->request->getPost('author_name')));
        $body = trim((string) $this->request->getPost('body'));

        if (strlen($authorName) < 2 || strlen($body) < 3) {
            session()->setFlashdata('flash_error', 'Please provide your name and a comment of at least 3 characters.');
            return redirect()->to('/article.php?id=' . $articleId . '#comments');
        }

        $status = $user ? 'approved' : 'pending';
        $this->commentModel->insert([
            'article_id'  => $articleId,
            'user_id'     => $user['id'] ?? null,
            'author_name' => $authorName,
            'body'        => $body,
            'status'      => $status,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        $msg = $status === 'approved'
            ? 'Your comment has been published.'
            : 'Your comment was submitted and is awaiting editor moderation.';
        session()->setFlashdata('flash_success', $msg);

        return redirect()->to('/article.php?id=' . $articleId . '#comments');
    }
}
