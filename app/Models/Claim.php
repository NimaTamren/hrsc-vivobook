<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'type',
        'date_claim',
        'department_snapshot',
        'origin',
        'destination',
        'amount',
        'status',
        'payment_proof',
        'notes',
    ];

    protected $casts = [
        'date_claim' => 'date',
        'amount' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
