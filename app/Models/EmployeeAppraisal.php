<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAppraisal extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'employee_appraisals';

    protected $fillable = [
        'period',
        'admin_id',
        'employee_name',
        'position',
        'department',
        'self_scores',
        'ktt_scores',
        'totals_self',
        'totals_ktt',
        'hr_review',
        'director_review',
        'final_result',
    ];
}
