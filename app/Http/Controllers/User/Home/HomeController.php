<?php

namespace App\Http\Controllers\User\Home;

use App\Admin\Http\Controllers\BaseController;

class HomeController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getView()
    {
        return [
            'index' => 'user.home.index',
            'category' => 'user.category.index',
            'story' => 'user.story.index',
            'chapter' => 'user.story.chapter',
        ];
    }

    public function index() {
        return view($this->view['index']);
    }

    public function category() {
        return view($this->view['category']);
    }

    public function story() {
        return view($this->view['story']);
    }

    public function chapter() {
        return view($this->view['chapter']);
    }
}
