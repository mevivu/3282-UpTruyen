<?php

namespace App\Admin\Services\MaterialTransaction;

use Illuminate\Http\Request;

interface MaterialTransactionServiceInterface
{
    public function store(Request $request);
    public function update(Request $request);
    public function delete($id);
}
