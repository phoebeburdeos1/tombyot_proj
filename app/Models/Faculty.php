<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'faculty_id',
        'full_name',
        'sex',
        'email',
        'contact_number',
        'address',
        'position',
        'department_code',
        'academic_year',
        'status',
    ];
}
