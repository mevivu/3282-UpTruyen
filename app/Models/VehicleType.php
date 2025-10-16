<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
    use HasFactory;

    // Tắt quản lý thời gian tạo và cập nhật
    public $timestamps = false;

    protected $table = 'vehicle_types';

    protected $fillable = [
        'name',
        'description',
        'fuel_type',
        'transmission',
        'seats',
        'avatar',
    ];

    protected $casts = [];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'vehicle_type_id');
    }
}
