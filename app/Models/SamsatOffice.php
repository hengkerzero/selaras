<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SamsatOffice extends Model
{
    use HasFactory;

    protected $fillable = [
        'office_code',
        'name',
        'province',
        'city',
        'address',
    ];

    public function officers(): HasMany
    {
        return $this->hasMany(User::class, 'samsat_office_id');
    }

    public function originMutationRequests(): HasMany
    {
        return $this->hasMany(MutationRequest::class, 'origin_office_id');
    }

    public function helperMutationRequests(): HasMany
    {
        return $this->hasMany(MutationRequest::class, 'helper_office_id');
    }

    public function destMutationRequests(): HasMany
    {
        return $this->hasMany(MutationRequest::class, 'dest_office_id');
    }
}
