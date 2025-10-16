<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleBox extends Model
{
    use HasFactory;

    protected $table = 'vehicle_boxes';

    protected $fillable = [
        'vehicle_id',
        'name',
        'description',
        'price',
        'is_active',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}
