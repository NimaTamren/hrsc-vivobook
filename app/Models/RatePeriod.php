<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatePeriod extends Model
{
    protected $fillable = ['name', 'start_date', 'end_date', 'is_active', 'document_path'];

    // Relasi: Satu Periode punya Banyak Harga
    public function rates()
    {
        return $this->hasMany(TransportRate::class, 'period_id');
    }
}
