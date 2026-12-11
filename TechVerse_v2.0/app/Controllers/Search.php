<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Search extends BaseController
{
    protected ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index(): string
    {
        $query = trim((string) $this->request->getGet('q'));
        $activeTab = trim((string) ($this->request->getGet('tab') ?? 'all'));

        $counts = $this->articleModel->getSearchCounts($query);
        $results = $this->articleModel->searchArticles($query, $activeTab);

        $data = [
            'pageTitle'    => !empty($query) ? 'Search: ' . e($query) . ' - TechVerse' : 'Search Articles - TechVerse',
            'activeNav'    => 'search',
            'query'        => $query,
            'activeTab'    => $activeTab,
            'results'      => $results,
            'totalCount'   => $counts['total'],
            'articleCount' => $counts['articles'],
            'authorCount'  => $counts['authors'],
            'topicCount'   => $counts['topics'],
        ];

        return view('search', $data);
    }
}
