<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;


class Admin extends Authenticatable implements JWTSubject
{
    use HasRoles;
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username',
        'lastname',
        'firstname',
        'email',
        'phone',
        'birthday',
        'gender',
        'avatar',
        'address',
        'email_verified_at',
        'password',
        'remember_token',
        'description',
        'device_token',
        'token_get_password',
        'province_id',
        'ward_id',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'gender' => 'integer',
    ];

    public function getFullNameAttribute()
    {
        return $this->lastname . ' ' . $this->firstname;
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();  // Trả về id
    }

    public function getJWTCustomClaims()
    {
        return [
            'username' => $this->username,
            'fullname' => $this->fullname,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
        ];
    }

    // LẤY DANH SÁCH CÁC NHÂN VIÊN NHÀ HÀNG ĐỂ BẮN THÔNG BÁO ĐẨY
    public static function getRestaurantAdminsByRestaurantID($restaurantID)
    {
        return self::whereHas('restaurants', function ($query) use ($restaurantID) {
            $query->where('restaurant_id', $restaurantID);
        })
            ->pluck('id') // Chỉ lấy cột 'id'
            ->toArray();  // Chuyển đổi Collection thành mảng
    }

    // REMOVED: Restaurant model không tồn tại
    // public function restaurants()
    // {
    //     return $this->belongsToMany(Restaurant::class, 'restaurant_admin', 'admin_id', 'restaurant_id');
    // }


    public function roles()
    {
        return $this->belongsToMany(Role::class, 'model_has_roles',  'model_id', 'role_id')->wherePivotIn('model_type', ['AppModelsAdmin', 'App\Models\Admin']);
    }

    public function checkPermissions($permissionsArr)
    {
        foreach ($permissionsArr as $permission) {
            if ($this->can($permission)) {
                return true;
            }
        }
        return false;
    }

    public static function getDeviceTokens(array $adminIds)
    {
        return self::whereIn('id', $adminIds)
            ->whereNotNull('device_token')
            ->pluck('device_token')
            ->toArray();
    }
}
