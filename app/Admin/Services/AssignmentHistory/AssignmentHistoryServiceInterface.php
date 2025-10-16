<?php

namespace App\Admin\Services\AssignmentHistory;

use Illuminate\Http\Request;

interface AssignmentHistoryServiceInterface
{
    public function store(Request $request);
    public function update(Request $request);
    public function delete($id);
}
