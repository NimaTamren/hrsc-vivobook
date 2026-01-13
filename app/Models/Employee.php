<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi: Karyawan milik satu kontraktor
    public function contractor()
    {
        return $this->belongsTo(Contractor::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    // Relasi: Karyawan punya banyak izin keluar
    public function permits()
    {
        return $this->hasMany(Permit::class);
    }

    // Relasi: Karyawan punya banyak klaim transport
    public function claims()
    {
        return $this->hasMany(Claim::class);
    }
}
