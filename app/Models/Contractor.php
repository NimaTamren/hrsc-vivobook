<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contractor extends Model
{
    use HasFactory;

    protected $guarded = [];

    // REVISI: Beritahu Laravel bahwa relasi ini menggunakan kolom 'contractor_id' dan 'code'
    public function employees()
    {
        // Parameter: (NamaModel, foreign_key_di_karyawan, local_key_di_kontraktor)
        return $this->hasMany(Employee::class, 'contractor_id', 'code');
    }
}
