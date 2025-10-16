<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'name',
        'type',
        'vehicle_type_id',
        'from_price',
        'to_price',
    ];

    public function vehicle_type()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'service_materials', 'service_id', 'material_id');
    }

    public function requests()
    {
        return $this->hasMany(ServiceRequest::class, 'service_id');
    }
}
