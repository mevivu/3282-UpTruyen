<?php

namespace App\Api\V1\Repositories\Review;

use App\Admin\Repositories\EloquentRepository;
use App\Api\V1\Repositories\Review\ReviewRepositoryInterface;
use App\Models\Review;

class ReviewRepository extends EloquentRepository implements ReviewRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Review::class;
    }
}
