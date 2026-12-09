<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MutationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'user_id',
        'vehicle_id',
        'mutation_type',
        'origin_office_id',
        'helper_office_id',
        'dest_office_id',
        'status',
        'pnbp_total',
        'virtual_account_no',
        'physical_check_hash',
        'physical_checked_at',
        'fiscal_number',
        'temp_permit_expires_at',
        'pickup_schedule',
        'sla_deadline',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'pnbp_total' => 'integer',
            'physical_checked_at' => 'datetime',
            'temp_permit_expires_at' => 'date',
            'sla_deadline' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function originOffice(): BelongsTo
    {
        return $this->belongsTo(SamsatOffice::class, 'origin_office_id');
    }

    public function helperOffice(): BelongsTo
    {
        return $this->belongsTo(SamsatOffice::class, 'helper_office_id');
    }

    public function destOffice(): BelongsTo
    {
        return $this->belongsTo(SamsatOffice::class, 'dest_office_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(MutationDocument::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MutationLog::class)->orderBy('created_at');
    }
}
