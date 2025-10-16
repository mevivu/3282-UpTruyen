<?php

namespace App\Models;

use App\Enums\MaintenanceOrder\MaintenanceOrderPaymentMethod;
use App\Enums\MaintenanceOrder\MaintenanceOrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WarrantyOrder extends Model
{
    use HasFactory;

    protected $table = 'warranty_orders';

    protected $fillable = [
        'accountant_id',
        'production_id',
        'customer_id',
        'service_id',
        'vehicle_id',
        'service_request_id',
        'is_accounting_done',
        'is_production_done',
        'job_description',
        'total_material_amount',
        'total_labor_amount',
        'total_amount',
        'payment_status'
    ];

    protected $casts = [
        'total_material_amount' => 'float',
        'total_labor_amount' => 'float',
        'total_amount' => 'float',
        'is_accounting_done' => 'integer',
        'is_production_done' => 'integer',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(WarrantyOrderItem::class, 'order_id');
    }

    public function accountant(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'accountant_id');
    }

    public function production(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'production_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function services()
    {
        $serviceIds = json_decode($this->service_id, true) ?? [];
        return Service::whereIn('id', $serviceIds);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function service_request(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class, 'service_request_id');
    }
}
