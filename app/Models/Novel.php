<?php

namespace App\Models;

use App\Admin\Support\Eloquent\Sluggable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Enums\Novel\NovelType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Novel extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'novels';

    protected $guarded = [];

    protected $columnSlug = 'title';

    protected static function boot()
    {
        parent::boot();
    }

    protected $casts = [
        'novel_type' => NovelType::class,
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
        return $this->belongsToMany(NovelCategory::class, 'novels_novels_categories', 'novel_id', 'category_id');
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

