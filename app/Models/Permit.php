<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permit extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi: Permit milik satu karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}