<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'changed_field',
        'old_value',
        'new_value',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
