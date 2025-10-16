<?php

namespace App\Models;

use App\Enums\DefaultStatus;
use App\Enums\Material\MaterialTransactionType;
use App\Models\MaterialTransactionItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialTransaction extends Model
{
    use HasFactory;

    protected $table = 'material_transactions';

    protected $fillable = [
        'supplier_id',
        'customer_id',
        'type',
        'status',
        'created_by',
        'approved_by',
        'note',
        'total',
        'code',
        'payment_status',
        'payment_method',
        'payment_proof'
    ];

    protected $casts = [];

    public function items(): HasMany
    {
        return $this->hasMany(MaterialTransactionItem::class, 'transaction_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }
}
