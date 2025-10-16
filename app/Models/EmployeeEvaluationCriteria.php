<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeEvaluationCriteria extends Model
{
    use HasFactory;

    protected $table = 'employee_evaluation_criteria';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'score',
        'department',
    ];

    protected $casts = [
        'score' => 'integer',
    ];
}
