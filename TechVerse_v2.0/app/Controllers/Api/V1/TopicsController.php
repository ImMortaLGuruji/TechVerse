<?php

namespace App\Controllers\Api\V1;

use App\Models\TopicModel;
use CodeIgniter\RESTful\ResourceController;

class TopicsController extends ResourceController
{
    protected $modelName = TopicModel::class;
    protected $format    = 'json';

    public function index()
    {
        return $this->respond([
            'status' => 'ok',
            'data'   => $this->model->getTopicsList(),
        ], 200);
    }
}
