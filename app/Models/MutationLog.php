<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutationLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'mutation_request_id',
        'actor_id',
        'status_from',
        'status_to',
        'title',
        'description',
        'is_sla_overdue',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'is_sla_overdue' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function mutationRequest(): BelongsTo
    {
        return $this->belongsTo(MutationRequest::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
