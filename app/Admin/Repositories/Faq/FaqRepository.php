<?php

namespace App\Admin\Repositories\Faq;

use App\Admin\Repositories\EloquentRepository;
use App\Models\Faq;

class FaqRepository extends EloquentRepository implements FaqRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return Faq::class;
    }
}
