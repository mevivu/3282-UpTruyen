<?php

namespace App\Admin\Http\Resources\Employee;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeSearchSelectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'text' => '#' . $this->id . ' - ' . $this->lastname . ' ' . $this->firstname . ' - ' . $this->phone
        ];
    }
}
