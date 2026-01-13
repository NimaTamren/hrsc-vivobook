<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportRate extends Model
{
    protected $fillable = [
        'period_id',
        'department',
        'origin',
        'amount_in',
        'amount_out',
    ];

    public function period()
    {
        return $this->belongsTo(RatePeriod::class, 'period_id');
    }
}
