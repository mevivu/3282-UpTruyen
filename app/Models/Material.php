<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    protected $table = 'materials';

    protected $fillable = [
        'category_id',
        'name',
        'unit',
        'stock',
        'unit_price',
        'import_price',
        'description',
        'warning_level',
        'avatar'
    ];

    public function isBelowWarning()
    {
        return $this->stock < $this->warning_level;
    }

    public function category()
    {
        return $this->belongsTo(MaterialCategory::class, 'category_id');
    }

    /**
     * Danh sách các item nhập kho (import) của nguyên vật liệu này
     */
    public function import_items(): HasMany
    {
        return $this->hasMany(MaterialTransactionItem::class, 'material_id')
            ->whereHas('transaction', function ($query) {
                $query->where('type', 'import')->where('status', 'approved');
            });
    }

    /**
     * Danh sách các item xuất kho (export) của nguyên vật liệu này
     */
    public function export_items(): HasMany
    {
        return $this->hasMany(MaterialTransactionItem::class, 'material_id')
            ->whereHas('transaction', function ($query) {
                $query->where('type', 'export')->where('status', 'approved');
            });
    }
}
