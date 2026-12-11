<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CommentModel;
use App\Models\TopicModel;

class Admin extends BaseController
{
    protected ArticleModel $articleModel;
    protected TopicModel $topicModel;
    protected CommentModel $commentModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
        $this->topicModel = new TopicModel();
        $this->commentModel = new CommentModel();
    }

    /**
     * Admin Articles Dashboard (with role scoping & CI4 pagination)
     */
    public function articles(): string
    {
        $search = trim((string) $this->request->getGet('search'));
        $topicId = $this->request->getGet('topic_id') ? (int) $this->request->getGet('topic_id') : null;
        $status = $this->request->getGet('status');
        $user = current_user();
        $onlyUserId = ($user && ($user['role'] ?? '') === 'reporter') ? (int) $user['id'] : null;

        $kpis = $this->articleModel->getKpiMetrics();
        $topics = $this->topicModel->getTopicsList();
        $articles = $this->articleModel->getAdminArticles($search ?: null, $topicId, $status, $onlyUserId, 10);
        $pager = $this->articleModel->pager;

        // Generate or ensure session CSRF token for delete actions
        if (!session()->get('csrf_token')) {
            session()->set('csrf_token', bin2hex(random_bytes(32)));
        }

        $data = [
            'pageTitle'      => 'TechVerse - Admin Articles Dashboard',
            'isAdminSection' => true,
            'kpis'           => $kpis,
            'topicsList'     => $topics,
            'articles'       => $articles,
            'pager'          => $pager,
            'searchTitle'    => $search,
            'filterTopic'    => $topicId,
            'filterStatus'   => $status,
            'userRole'       => $user['role'] ?? 'admin',
            'csrf_token'     => session()->get('csrf_token'),
            'flashSuccess'   => session()->getFlashdata('flash_success'),
            'flashError'     => session()->getFlashdata('flash_error'),
        ];

        return view('admin/articles', $data);
    }

    /**
     * Create / Edit Article Form
     */
    public function form($id = null)
    {
        $id = $id ?? $this->request->getGet('id');
        $isEdit = !empty($id);
        $topics = $this->topicModel->getTopicsList();
        $errors = [];

        $article = [
            'id'                => null,
            'title'             => '',
            'slug'              => '',
            'topic_id'          => $topics[0]['id'] ?? 1,
            'excerpt'           => '',
            'content'           => '',
            'author'            => current_user()['name'] ?? 'Editorial Desk',
            'source'            => 'TechVerse',
            'image_url'         => '/assets/images/tech-hero.svg',
            'read_time_minutes' => 5,
            'published'         => 1,
            'published_at'      => date('Y-m-d\TH:i'),
        ];

        if ($isEdit) {
            $existing = $this->articleModel->find((int) $id);
            if (!$existing) {
                session()->setFlashdata('flash_error', "Article #{$id} not found.");
                return redirect()->to('/admin-articles.php');
            }
            $user = current_user();
            if (($user['role'] ?? '') === 'reporter' && (int) ($existing['user_id'] ?? 0) !== (int) ($user['id'] ?? 0)) {
                session()->setFlashdata('flash_error', 'Access denied: reporters can only edit their own articles.');
                return redirect()->to('/admin-articles.php');
            }
            $article = $existing;
            $article['published_at'] = date('Y-m-d\TH:i', strtotime($existing['published_at'] ?? 'now'));
        }

        if ($this->request->is('post')) {
            $title = trim((string) $this->request->getPost('title'));
            $slug = trim((string) $this->request->getPost('slug'));
            $topicId = (int) $this->request->getPost('topic_id');
            $excerpt = trim((string) $this->request->getPost('excerpt'));
            $content = trim((string) $this->request->getPost('content'));
            $author = trim((string) $this->request->getPost('author'));
            $source = trim((string) $this->request->getPost('source')) ?: 'TechVerse';
            $readTime = (int) $this->request->getPost('read_time_minutes') ?: 5;
            $published = $this->request->getPost('published') ? 1 : 0;
            $imageUrl = trim((string) ($this->request->getPost('image_url') ?? $article['image_url']));

            // Validation
            if (empty($title) || strlen($title) < 5) {
                $errors['title'] = 'Title is required and must be at least 5 characters.';
            }

            if (empty($slug)) {
                $slug = slugify($title);
            }

            // Slug uniqueness check
            $slugQuery = $this->articleModel->where('slug', $slug);
            if ($isEdit) {
                $slugQuery->where('id !=', (int) $id);
            }
            if ($slugQuery->countAllResults() > 0) {
                $slug .= '-' . time();
            }

            if (empty($topicId)) {
                $errors['topic_id'] = 'Please select a valid topic / category.';
            }
            if (empty($excerpt) || strlen($excerpt) < 10) {
                $errors['excerpt'] = 'Summary / Excerpt must be at least 10 characters.';
            }
            if (empty($content) || strlen($content) < 20) {
                $errors['content'] = 'Full article body must be at least 20 characters.';
            }
            if (empty($author)) {
                $errors['author'] = 'Author name is required.';
            }

            // File upload handling (extension + size + MIME type verification)
            $imageFile = $this->request->getFile('image_file');
            if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
                $ext = strtolower($imageFile->getExtension());
                $mime = $imageFile->getMimeType();
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($ext, $allowed, true) || !in_array($mime, $allowedMimes, true)) {
                    $errors['image_file'] = 'Invalid image format or MIME type. Allowed: JPG, PNG, WEBP, GIF.';
                } elseif ($imageFile->getSize() > 5 * 1024 * 1024) {
                    $errors['image_file'] = 'Uploaded image exceeds the 5MB file size limit.';
                } else {
                    $uploadDir = FCPATH . 'uploads';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $newName = 'art_' . uniqid() . '.' . $ext;
                    $imageFile->move($uploadDir, $newName);
                    $imageUrl = 'uploads/' . $newName;
                }
            }

            $user = current_user();
            $role = $user['role'] ?? 'admin';
            if ($role === 'reporter') {
                // Reporters submit drafts; editors/admins publish
                $published = 0;
            }

            $articleData = [
                'topic_id'          => $topicId,
                'user_id'           => $isEdit ? ($article['user_id'] ?? $user['id'] ?? null) : ($user['id'] ?? null),
                'title'             => $title,
                'slug'              => $slug,
                'excerpt'           => $excerpt,
                'content'           => $content,
                'author'            => $author,
                'source'            => $source,
                'image_url'         => $imageUrl ?: '/assets/images/tech-hero.svg',
                'read_time_minutes' => $readTime,
                'published'         => $published,
                'status'            => $published ? 'published' : 'draft',
            ];

            if (empty($errors)) {
                if ($isEdit) {
                    $this->articleModel->update((int) $id, $articleData);
                    session()->setFlashdata('flash_success', "Article \"{$title}\" updated successfully.");
                } else {
                    $articleData['published_at'] = date('Y-m-d H:i:s');
                    $this->articleModel->insert($articleData);
                    session()->setFlashdata('flash_success', "New story \"{$title}\" created successfully!");
                }
                return redirect()->to('/admin-articles.php');
            }

            // Repopulate for form view
            $article = array_merge($article, $articleData);
        }

        $data = [
            'pageTitle'      => $isEdit ? 'Edit Article - TechVerse Admin' : 'Create Article - TechVerse Admin',
            'isAdminSection' => true,
            'bodyClass'      => 'bg-light text-dark',
            'isEdit'         => $isEdit,
            'editId'         => $id,
            'article'        => $article,
            'topics'         => $topics,
            'errors'         => $errors,
        ];

        return view('admin/article_form', $data);
    }

    /**
     * Delete Article Endpoint with CSRF Token
     */
    public function delete($id = null)
    {
        $id = $id ?? (int) $this->request->getGet('id');
        $token = (string) $this->request->getGet('token');
        $sessionToken = (string) session()->get('csrf_token');

        // Security check: verify token
        if (empty($token) || empty($sessionToken) || !hash_equals($sessionToken, $token)) {
            session()->setFlashdata('flash_error', 'Invalid request security token.');
            return redirect()->to('/admin-articles.php');
        }

        if ($id > 0) {
            $art = $this->articleModel->find($id);
            $user = current_user();
            if ($art && ($user['role'] ?? '') === 'reporter' && (int) ($art['user_id'] ?? 0) !== (int) ($user['id'] ?? 0)) {
                session()->setFlashdata('flash_error', 'Access denied: reporters can only delete their own articles.');
                return redirect()->to('/admin-articles.php');
            }
            $title = $art['title'] ?? "#{$id}";
            $this->articleModel->delete($id);
            session()->setFlashdata('flash_success', "Article \"{$title}\" was permanently deleted.");
        } else {
            session()->setFlashdata('flash_error', 'Invalid article ID specified.');
        }

        return redirect()->to('/admin-articles.php');
    }

    /**
     * Comment Moderation Queue (Editor & Admin)
     */
    public function comments(): string
    {
        return view('admin/comments', [
            'pageTitle'      => 'TechVerse - Comment Moderation',
            'isAdminSection' => true,
            'comments'       => $this->commentModel->getAllForModeration(),
            'flashSuccess'   => session()->getFlashdata('flash_success'),
            'flashError'     => session()->getFlashdata('flash_error'),
        ]);
    }

    public function moderateComment($id)
    {
        $status = (string) $this->request->getPost('status');
        if (!in_array($status, ['approved', 'rejected', 'pending'], true)) {
            session()->setFlashdata('flash_error', 'Invalid moderation status.');
            return redirect()->to('/admin/comments');
        }
        $this->commentModel->update((int) $id, ['status' => $status]);
        session()->setFlashdata('flash_success', "Comment #{$id} marked as {$status}.");
        return redirect()->to('/admin/comments');
    }
}
