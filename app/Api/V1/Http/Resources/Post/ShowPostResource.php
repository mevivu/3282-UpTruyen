<?php

namespace App\Api\V1\Http\Resources\Post;

use Illuminate\Http\Resources\Json\JsonResource;

class ShowPostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'image' => asset($this->image),
            'is_featured' => $this->is_featured,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'posted_at' => $this->posted_at,
        ];
    }
}
