<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $table = 'service_requests';

    protected $fillable = [
        'vehicle_id',
        'service_id',
        'customer_id',
        'note',
        'images',
        'status',
        'vehicle_condition_note',
        'date',
        'type',
        'is_reviewed',
    ];

    protected $casts = [
        'images' => AsArrayObject::class,
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function services()
    {
        $serviceIds = json_decode($this->service_id, true) ?? [];
        if (empty($serviceIds)) {
            return null;
        }
        return Service::whereIn('id', $serviceIds);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
