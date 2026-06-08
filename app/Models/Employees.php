<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employees extends Model
{   
    protected $fillable = [
        'employees_code',
        'name',
        'address',
        'gender',
        'phone',
        'religion',
        'position',
    ];
}
