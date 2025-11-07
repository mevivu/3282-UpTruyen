<?php

namespace App\Models;

use App\Enums\Novel\NovelCategoryStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class NovelCategory extends Model
{
    use HasFactory, NodeTrait;

    protected $table = 'novels_categories';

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
        return $this->belongsToMany(NovelCategory::class, 'novels_novels_categories', 'category_id', 'novel_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_public', 1);
    }
}
