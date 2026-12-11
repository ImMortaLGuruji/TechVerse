<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'topic_id',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'author',
        'source',
        'image_url',
        'read_time_minutes',
        'published',
        'status',
        'published_at',
        'created_at',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = false;

    /**
     * Get Featured Hero Story
     */
    public function getHeroStory(): ?array
    {
        return $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
            ->join('topics', 'topics.id = articles.topic_id')
            ->where('articles.published', 1)
            ->orderBy('articles.published_at', 'DESC')
            ->first();
    }

    /**
     * Get Top News stories (excluding hero)
     */
    public function getTopNews(int $excludeId = 0, int $limit = 3): array
    {
        $builder = $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
            ->join('topics', 'topics.id = articles.topic_id')
            ->where('articles.published', 1);

        if ($excludeId > 0) {
            $builder->where('articles.id !=', $excludeId);
        }

        return $builder->orderBy('articles.published_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * Get Latest News stories (excluding hero and top news)
     */
    public function getLatestNews(array $excludeIds = [], int $limit = 6): array
    {
        $builder = $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
            ->join('topics', 'topics.id = articles.topic_id')
            ->where('articles.published', 1);

        $excludeIds = array_filter(array_map('intval', $excludeIds));
        if (!empty($excludeIds)) {
            $builder->whereNotIn('articles.id', $excludeIds);
        }

        $results = $builder->orderBy('articles.published_at', 'DESC')->findAll($limit);

        // Fallback if not enough stories outside hero/top
        if (empty($results)) {
            return $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
                ->join('topics', 'topics.id = articles.topic_id')
                ->where('articles.published', 1)
                ->orderBy('articles.published_at', 'DESC')
                ->findAll(3);
        }

        return $results;
    }

    /**
     * Get articles filtered by topic slug or all
     */
    public function getFilteredArticles(?string $topicSlug = null, int $limit = 8): array
    {
        $builder = $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
            ->join('topics', 'topics.id = articles.topic_id')
            ->where('articles.published', 1);

        if (!empty($topicSlug)) {
            $builder->where('topics.slug', $topicSlug);
        }

        return $builder->orderBy('articles.published_at', 'DESC')->findAll($limit);
    }

    /**
     * Get Popular Right Now stories
     */
    public function getPopularArticles(int $limit = 3): array
    {
        return $this->select('id, title, published_at')
            ->where('published', 1)
            ->orderBy('published_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * Get Article Detail with Topic info (by ID or Slug)
     */
    public function getArticleDetail($id = null, ?string $slug = null): ?array
    {
        $builder = $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
            ->join('topics', 'topics.id = articles.topic_id');

        if (!empty($slug)) {
            $builder->where('articles.slug', $slug);
        } elseif (!empty($id)) {
            $builder->where('articles.id', (int) $id);
        } else {
            return null;
        }

        $art = $builder->first();

        // Fallback to latest published article if not found
        if (!$art) {
            $art = $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
                ->join('topics', 'topics.id = articles.topic_id')
                ->where('articles.published', 1)
                ->orderBy('articles.published_at', 'DESC')
                ->first();
        }

        return $art;
    }

    /**
     * Search articles with active tab filtering
     */
    public function searchArticles(string $query, string $tab = 'all'): array
    {
        if (empty($query)) {
            return $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
                ->join('topics', 'topics.id = articles.topic_id')
                ->where('articles.published', 1)
                ->orderBy('articles.published_at', 'DESC')
                ->findAll(4);
        }

        $builder = $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
            ->join('topics', 'topics.id = articles.topic_id')
            ->where('articles.published', 1);

        if ($tab === 'articles') {
            $builder->groupStart()
                ->like('articles.title', $query)
                ->orLike('articles.excerpt', $query)
                ->groupEnd();
        } elseif ($tab === 'authors') {
            $builder->like('articles.author', $query);
        } elseif ($tab === 'topics') {
            $builder->groupStart()
                ->like('topics.name', $query)
                ->orLike('topics.description', $query)
                ->groupEnd();
        } else {
            $builder->groupStart()
                ->like('articles.title', $query)
                ->orLike('articles.excerpt', $query)
                ->orLike('articles.author', $query)
                ->orLike('topics.name', $query)
                ->groupEnd();
        }

        return $builder->orderBy('articles.published_at', 'DESC')->findAll();
    }

    /**
     * Get search counters for tabs
     */
    public function getSearchCounts(string $query): array
    {
        if (empty($query)) {
            $total = $this->where('published', 1)->countAllResults();
            return [
                'total'    => $total,
                'articles' => $total,
                'authors'  => 1,
                'topics'   => 0,
            ];
        }

        // Articles count
        $artCount = $this->where('published', 1)
            ->groupStart()
            ->like('title', $query)
            ->orLike('excerpt', $query)
            ->groupEnd()
            ->countAllResults();

        // Authors count
        $authCount = $this->where('published', 1)
            ->like('author', $query)
            ->select('author')
            ->distinct()
            ->countAllResults();

        // Topics count
        $db = \Config\Database::connect();
        $topCount = $db->table('topics')
            ->like('name', $query)
            ->orLike('description', $query)
            ->countAllResults();

        // Total count
        $totalCount = $this->select('articles.id')
            ->join('topics', 'topics.id = articles.topic_id')
            ->where('articles.published', 1)
            ->groupStart()
            ->like('articles.title', $query)
            ->orLike('articles.excerpt', $query)
            ->orLike('articles.author', $query)
            ->orLike('topics.name', $query)
            ->groupEnd()
            ->countAllResults();

        return [
            'total'    => $totalCount,
            'articles' => $artCount,
            'authors'  => $authCount,
            'topics'   => $topCount,
        ];
    }

    /**
     * Get Articles for Admin Dashboard (with optional reporter scoping & pagination)
     */
    public function getAdminArticles(?string $search = null, ?int $topicId = null, ?string $status = null, ?int $onlyUserId = null, ?int $perPage = null): array
    {
        $builder = $this->select('articles.*, topics.name AS topic_name, topics.slug AS topic_slug')
            ->join('topics', 'topics.id = articles.topic_id');

        if ($onlyUserId !== null) {
            $builder->where('articles.user_id', $onlyUserId);
        }

        if (!empty($search)) {
            $builder->like('articles.title', $search);
        }

        if (!empty($topicId)) {
            $builder->where('articles.topic_id', $topicId);
        }

        if ($status === 'published') {
            $builder->where('articles.published', 1);
        } elseif ($status === 'draft') {
            $builder->where('articles.published', 0);
        }

        $builder->orderBy('articles.created_at', 'DESC');

        if ($perPage !== null) {
            return $builder->paginate($perPage);
        }

        return $builder->findAll();
    }

    /**
     * Get KPI Metrics for Admin Dashboard
     */
    public function getKpiMetrics(): array
    {
        $total = $this->countAllResults(false);
        $published = $this->where('published', 1)->countAllResults(false);
        $drafts = $this->where('published', 0)->countAllResults(true);

        return [
            'total'        => $total,
            'published'    => $published,
            'drafts'       => $drafts,
            'monthlyViews' => '2k',
        ];
    }
}
