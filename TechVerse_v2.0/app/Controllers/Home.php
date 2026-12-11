<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Home extends BaseController
{
    protected ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index(): string
    {
        $hero = $this->articleModel->getHeroStory();
        $heroId = $hero['id'] ?? 0;
        $topNews = $this->articleModel->getTopNews($heroId, 3);

        $topIds = array_map(static fn($item) => (int) $item['id'], $topNews);
        $topIds[] = (int) $heroId;
        $latestNews = $this->articleModel->getLatestNews($topIds, 6);

        $data = [
            'pageTitle'  => 'TechVerse - Curated News. Deeper Insights.',
            'activeNav'  => 'home',
            'hero'       => $hero,
            'topNews'    => $topNews,
            'latestNews' => $latestNews,
        ];

        return view('home', $data);
    }
}
