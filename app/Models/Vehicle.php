<?php

namespace App\Models;

use App\Enums\Vehicle\FuelType;
use App\Enums\Vehicle\Transmission;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    // Tắt quản lý thời gian tạo và cập nhật
    public $timestamps = false;

    protected $table = 'vehicles';

    protected $fillable = [
        'name',
        'gallery',
        'brand_id',
        'vehicle_type_id',
        'color',
        'manufacture_year',
        'price',
        'description',
        'avatar',
        'customer_id',
        'specifications',
        'warranty_information',
        'vin',
        'license_plate',
        'warranty_start_date',
        'warranty_end_date',
    ];

    protected $casts = [
        'gallery' => AsArrayObject::class,
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function getStatusAttribute()
    {
        if (!$this->warranty_start_date || !$this->warranty_end_date) {
            return 'Không có bảo hành';
        }

        $now = now();
        $warrantyEndDate = \Carbon\Carbon::parse($this->warranty_end_date);
        $warrantyStartDate = \Carbon\Carbon::parse($this->warranty_start_date);

        // Chưa kích hoạt - Ngày hiện tại nhỏ hơn ngày bắt đầu bảo hành
        if ($now->lt($warrantyStartDate)) {
            return 'Chưa kích hoạt';
        }

        // Hết hạn - Ngày hiện tại lớn hơn ngày hết hạn
        if ($now->gt($warrantyEndDate)) {
            return 'Hết hạn';
        }

        // Sắp hết hạn - Ngày hết hạn trong vòng 30 ngày tới
        if ($now->diffInDays($warrantyEndDate) <= 30) {
            return 'Sắp hết hạn';
        }

        // Còn hạn - Kể từ lúc kích hoạt bảo hành đến thời gian sắp hết hạn
        return 'Còn hạn';
    }

    public function vehicle_type()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function vehicle_boxes()
    {
        return $this->hasMany(VehicleBox::class, 'vehicle_id');
    }
}
