<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportRate extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi: Satu tarif bisa dipakai di banyak klaim
    public function claims()
    {
        return $this->hasMany(Claim::class);
    }
}
