<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    public function contractor()
    {
        return $this->belongsTo(Contractor::class, 'contractor_id', 'code');
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function permits()
    {
        return $this->hasMany(Permit::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    // FUNGSI PENGECEK KELENGKAPAN DATA
    public function isComplete()
    {
        // fingerprint_id dan no_id masuk ke daftar wajib agar bisa di-Approve
        $requiredFields = [
            'no_id',
            'fingerprint_id',
            'nik',
            'birth_date',
            'gender',
            'address',
            'province',
            'regency',
            'district',
            'pic',
            'department',
            'office_location',
            'join_date',
            'position',
            'contractor_id',
            'group_leader',
            'photo_path'
        ];

        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }

        return true;
    }
}
