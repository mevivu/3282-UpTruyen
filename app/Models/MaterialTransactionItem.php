<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialTransactionItem extends Model
{
    use HasFactory;

    protected $table = 'material_transaction_items';

    protected $fillable = [
        'transaction_id',
        'material_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(MaterialTransaction::class, 'transaction_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'material_id');
    }
}
