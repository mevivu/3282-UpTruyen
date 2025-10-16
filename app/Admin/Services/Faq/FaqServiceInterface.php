<?php

namespace App\Admin\Services\Faq;

use Illuminate\Http\Request;

interface FaqServiceInterface
{
    public function store(Request $request);
    public function update(Request $request);
    public function delete($id);
}
