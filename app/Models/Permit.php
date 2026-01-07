<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permit extends Model
{
    protected $fillable = [
        'letter_reference',
        'employee_id',
        'guest_name',
        'type',
        'permission_category',
        'destination',
        'contractor_name',
        'department',
        'office_location',
        'date_out',
        'notes',
        'status',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class)->withDefault([
            'name' => $this->guest_name ?? 'Tamu / Trial Worker'
        ]);
    }
}