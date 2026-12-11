<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Saved extends BaseController
{
    protected ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index(): string
    {
        $activeTab = (string) ($this->request->getGet('tab') ?? 'saved');
        $savedArticles = $this->articleModel->getFilteredArticles(null, 3);
        $savedCount = count($savedArticles);

        $data = [
            'pageTitle'     => 'TechVerse - My Library (' . ucfirst($activeTab) . ')',
            'activeNav'     => 'saved',
            'activeTab'     => $activeTab,
            'savedArticles' => $savedArticles,
            'savedCount'    => $savedCount,
        ];

        return view('saved', $data);
    }
}
