<?php

namespace App\Admin\Http\Resources\Department;

use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentSearchSelectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'text' => 'Phòng ban: ' . $this->name,
            'code' => $this->code
        ];
    }
}
