<?php

namespace App\Models;

use App\Admin\Support\Eloquent\Sluggable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Enums\Post\PostType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'posts';

    protected $guarded = [];

    protected $columnSlug = 'title';

    protected static function boot()
    {
        parent::boot();
    }

    protected $casts = [
        'post_type' => PostType::class,
        'is_featured' => 'integer',
    ];

    // REMOVED: Business model không tồn tại
    // public function business()
    // {
    //     return $this->belongsTo(Business::class);
    // }

    public function isPublished(): bool
    {
        return $this->is_public;
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(PostCategory::class, 'posts_posts_categories', 'post_id', 'category_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_public', 1);
    }

    public function scopeHasCategories($query, array $categoriesId)
    {
        return $query->whereHas('categories', function ($query) use ($categoriesId) {
            $query->whereIn('id', $categoriesId);
        });
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
