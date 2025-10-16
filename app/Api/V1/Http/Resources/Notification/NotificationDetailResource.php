<?php

namespace App\Api\V1\Http\Resources\Notification;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationDetailResource extends JsonResource
{
    public function toArray($request): array|\JsonSerializable|Arrayable
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'short_message' => $this->short_message,
            'message' => $this->message,
            'status' => $this->status,
            'avatar' => asset($this->avatar),
            'created_at' => $this->created_at,
            'read_at' => $this->read_at,
        ];
    }
}
