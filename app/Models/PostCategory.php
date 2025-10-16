<?php

namespace App\Models;

use App\Enums\PostCategory\PostCategoryStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class PostCategory extends Model
{
    use HasFactory, NodeTrait;

    protected $table = 'posts_categories';

    protected $guarded = [];

    // REMOVED: Business model không tồn tại
    // public function business()
    // {
    //     return $this->belongsTo(Business::class);
    // }

    protected static function boot()
    {
        parent::boot();
    }
    public function isPublished()
    {
        return $this->is_public;
    }

    public function categories()
    {
        return $this->belongsToMany(PostCategory::class, 'posts_posts_categories', 'category_id', 'post_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_public', 1);
    }
}
