<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi: Klaim milik satu karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Relasi: Klaim menggunakan satu tarif transport tertentu
    public function transportRate()
    {
        return $this->belongsTo(TransportRate::class);
    }
}
