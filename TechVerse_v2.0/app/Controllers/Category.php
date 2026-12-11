<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\TopicModel;

class Category extends BaseController
{
    protected ArticleModel $articleModel;
    protected TopicModel $topicModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
        $this->topicModel = new TopicModel();
    }

    public function index(): string
    {
        $selectedTopicSlug = trim((string) $this->request->getGet('topic'));

        $topics = $this->topicModel->getTopicsList();
        $articles = $this->articleModel->getFilteredArticles($selectedTopicSlug ?: null, 8);
        $popular = $this->articleModel->getPopularArticles(3);

        $iconMap = [
            'ai'            => '<i class="bi bi-cpu fs-1 mb-2 d-block"></i>',
            'space'         => '<i class="bi bi-rocket-takeoff fs-1 mb-2 d-block"></i>',
            'startups'      => '<i class="bi bi-graph-up-arrow fs-1 mb-2 d-block"></i>',
            'cybersecurity' => '<i class="bi bi-shield-lock fs-1 mb-2 d-block"></i>',
            'gadgets'       => '<i class="bi bi-phone fs-1 mb-2 d-block"></i>',
            'science'       => '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-flask mb-2 d-block mx-auto" viewBox="0 0 16 16" aria-hidden="true"><path d="M6 1.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1H9v2.172a2 2 0 0 0 .586 1.414l3.707 3.707a3 3 0 0 1 .879 2.121V13a2 2 0 0 1-2 2H3.828a2 2 0 0 1-2-2v-1.086a3 3 0 0 1 .879-2.121l3.707-3.707A2 2 0 0 0 7 4.672V2h-.5a.5.5 0 0 1-.5-.5zm1 3.172V2h2v2.672a3 3 0 0 1 .879 2.121l3.707 3.707a2 2 0 0 1 .414 1.5H2a2 2 0 0 1 .414-1.5l3.707-3.707A3 3 0 0 1 7 4.672z"/></svg>',
            'policy'        => '<i class="bi bi-bank fs-1 mb-2 d-block"></i>',
            'more'          => '<i class="bi bi-three-dots fs-1 mb-2 d-block"></i>',
        ];

        $data = [
            'pageTitle'         => 'TechVerse - Explore Topics',
            'activeNav'         => 'category',
            'topics'            => $topics,
            'selectedTopicSlug' => $selectedTopicSlug,
            'articles'          => $articles,
            'popular'           => $popular,
            'iconMap'           => $iconMap,
        ];

        return view('category', $data);
    }
}
