<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'mutation_request_id',
        'doc_type',
        'file_path',
        'status',
        'verified_by',
        'review_notes',
    ];

    public function mutationRequest(): BelongsTo
    {
        return $this->belongsTo(MutationRequest::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
