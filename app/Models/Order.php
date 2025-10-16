<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'code',
        'admin_id',
        'customer_id',
        'type',
        'design_requirements',
        'vehicle_id',
        'commission',
        'delivery_time',
        'status',
        'rejection_reason',
        'total_amount',
        'vehicle_box_id',
        'payment_status',
        'payment_method',
        'payment_proof'
    ];

    protected $casts = [
        'commission' => 'float',
        'delivery_time' => 'datetime',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function rd_tasks(): HasMany
    {
        return $this->hasMany(OrderTask::class, 'order_id')->where('role_name', 'rd');
    }

    public function business_tasks(): HasMany
    {
        return $this->hasMany(OrderTask::class, 'order_id')->where('role_name', 'business');
    }

    public function production_tasks(): HasMany
    {
        return $this->hasMany(OrderTask::class, 'order_id')->where('role_name', 'production');
    }

    public function hr_tasks(): HasMany
    {
        return $this->hasMany(OrderTask::class, 'order_id')->where('role_name', 'hr');
    }

    public function procurement_tasks(): HasMany
    {
        return $this->hasMany(OrderTask::class, 'order_id')->where('role_name', 'procurement');
    }

    public function accounting_tasks(): HasMany
    {
        return $this->hasMany(OrderTask::class, 'order_id')->where('role_name', 'accounting');
    }

    public function getVehicleBoxesAttribute()
    {
        if ($this->vehicle_box_id) {
            $boxIds = json_decode($this->vehicle_box_id, true);
            return VehicleBox::whereIn('id', $boxIds)->get();
        }
        return collect();
    }
}
