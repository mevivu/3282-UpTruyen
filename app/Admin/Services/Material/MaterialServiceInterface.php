<?php

namespace App\Admin\Services\Material;

use Illuminate\Http\Request;

interface MaterialServiceInterface
{
    public function store(Request $request);
    public function update(Request $request);
    public function delete($id);
}
