<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    // Tắt quản lý thời gian tạo và cập nhật
    public $timestamps = false;

    protected $table = 'brands';

    protected $fillable = [
        'name',
        'logo',
        'country',
        'description',
    ];

    protected $casts = [];
}
