<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plate_number',
        'new_plate_number',
        'vehicle_category',
        'brand_model',
        'manufacture_year',
        'color',
        'chassis_no',
        'engine_no',
        'registered_owner_name',
    ];

    protected function casts(): array
    {
        return [
            'manufacture_year' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mutationRequests(): HasMany
    {
        return $this->hasMany(MutationRequest::class);
    }
}
