<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Customer extends Authenticatable implements JWTSubject
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'username',
        'password',
        'admin_id',
        'customer_lastname',
        'customer_firstname',
        'customer_phone',
        'customer_email',
        'customer_address',
        'customer_birthday',
        'customer_gender',
        'customer_avatar',
        'customer_deviceToken',
        'customer_description',
        'customer_category_id',
        'code',
        'token_get_password',
        'province_id',
        'ward_id',
        'vehicle_type_id',
        'quotation_price',
        'approaches',
        'note',
        'is_first_approach',
        'is_quotation_sent',
        'is_car_viewed',

        'is_email_verified',
        'is_zalo_verified',
        'token_active_account',
        'token_expiration',
    ];

    protected $casts = [
        'customer_gender' => 'integer'
    ];

    public function getFullNameAttribute()
    {
        return $this->customer_lastname . ' ' . $this->customer_firstname;
    }

    public function customer_category()
    {
        return $this->belongsTo(CustomerCategory::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function vehicle_type()
    {
        return $this->belongsTo(VehicleType::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();  // Trả về id của Khách hàng
    }

    /**
     * Return a key value array, containing any custom claims to add to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        // Lưu thông tin họ tên và số điện thoại trong token
        return [
            'lastname' => $this->customer_lastname,
            'firstname' => $this->customer_firstname,
            'phone' => $this->customer_phone,
            'email' => $this->customer_email,
            'address' => $this->customer_address,
        ];
    }


    /**
     * Get all device tokens from customers.
     *
     * @param array $customerIds
     * @return array
     */
    public static function getDeviceTokens(array $customerIds)
    {
        return self::whereIn('id', $customerIds)
            ->whereNotNull('customer_deviceToken')
            ->pluck('customer_deviceToken')
            ->toArray();
    }
}
