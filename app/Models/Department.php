<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    // Tắt quản lý thời gian tạo và cập nhật
    public $timestamps = false;

    protected $table = 'departments';

    protected $fillable = [
        'name',
    ];

    protected $casts = [];
}
