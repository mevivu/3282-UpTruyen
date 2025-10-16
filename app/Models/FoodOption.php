<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodOption extends Model
{
    use HasFactory;

    protected $table = 'food_options';

    protected $fillable = [
        'food_options_category_id',
        'name',
        'unit_price',
    ];

    protected $casts = [
        'unit_price' => 'integer',
    ];

    // REMOVED: FoodOptionCategory model không tồn tại
    // public function food_option_category(): BelongsTo
    // {
    //     return $this->belongsTo(FoodOptionCategory::class, 'food_options_category_id', 'id');
    // }
}
