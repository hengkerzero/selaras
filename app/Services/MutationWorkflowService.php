<?php

namespace App\Services;

use App\Enums\MutationStatus;
use App\Exceptions\InvalidTransitionException;
use App\Exceptions\WorkflowConflictException;
use App\Models\MutationLog;
use App\Models\MutationRequest;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;

class MutationWorkflowService
{
    /**
     * @return list<MutationStatus>
     */
    public function allowedTransitions(MutationStatus $from): array
    {
        return match ($from) {
            MutationStatus::PENDING_DOC_CHECK => [
                MutationStatus::REVISION_NEEDED,
                MutationStatus::AWAITING_HELPER_CHECK,
                MutationStatus::REJECTED,
            ],
            MutationStatus::REVISION_NEEDED => [
                MutationStatus::PENDING_DOC_CHECK,
            ],
            MutationStatus::AWAITING_HELPER_CHECK => [
                MutationStatus::ORIGIN_CLEARANCE,
                MutationStatus::REJECTED,
            ],
            MutationStatus::ORIGIN_CLEARANCE => [
                MutationStatus::DEST_REGISTRATION,
                MutationStatus::REJECTED,
            ],
            MutationStatus::DEST_REGISTRATION => [
                MutationStatus::AWAITING_PAYMENT,
                MutationStatus::REJECTED,
            ],
            MutationStatus::AWAITING_PAYMENT => [
                MutationStatus::PAYMENT_VERIFICATION,
            ],
            MutationStatus::PAYMENT_VERIFICATION => [
                MutationStatus::COMPLETED,
                MutationStatus::REJECTED,
            ],
            MutationStatus::COMPLETED, MutationStatus::REJECTED => [],
        };
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function transition(
        MutationRequest $mutationRequest,
        MutationStatus $toStatus,
        ?User $actor,
        string $title,
        string $description,
        ?MutationStatus $expectedFromStatus = null,
        array $attributes = [],
        ?Closure $afterLockCallback = null,
    ): MutationRequest {
        return DB::transaction(function () use (
            $mutationRequest,
            $toStatus,
            $actor,
            $title,
            $description,
            $expectedFromStatus,
            $attributes,
            $afterLockCallback,
        ) {
            $locked = MutationRequest::query()
                ->whereKey($mutationRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentStatus = MutationStatus::from($locked->status);

            if ($expectedFromStatus !== null && $currentStatus !== $expectedFromStatus) {
                throw new WorkflowConflictException('Berkas ini baru saja diproses oleh petugas lain.');
            }

            if (! in_array($toStatus, $this->allowedTransitions($currentStatus), true)) {
                throw new InvalidTransitionException(
                    "Transisi tidak valid dari {$currentStatus->value} ke {$toStatus->value}."
                );
            }

            $isSlaOverdue = $locked->sla_deadline !== null && now()->gt($locked->sla_deadline);
            $slaHours = $toStatus->slaHours();
            $newSlaDeadline = $slaHours !== null ? now()->addHours($slaHours) : null;

            $locked->fill($attributes);
            $locked->status = $toStatus->value;
            $locked->sla_deadline = $newSlaDeadline;
            $locked->save();

            if ($afterLockCallback !== null) {
                $afterLockCallback($locked);
            }

            MutationLog::create([
                'mutation_request_id' => $locked->id,
                'actor_id' => $actor?->id,
                'status_from' => $currentStatus->value,
                'status_to' => $toStatus->value,
                'title' => $title,
                'description' => $description,
                'is_sla_overdue' => $isSlaOverdue,
                'created_at' => now(),
            ]);

            return $locked->fresh();
        });
    }

    public function logInitialSubmission(
        MutationRequest $mutationRequest,
        ?User $actor,
        string $title = 'Pengajuan Mutasi Dikirim',
        string $description = 'Pengajuan mutasi kendaraan diterima dan menunggu verifikasi berkas oleh Samsat Asal.',
    ): MutationLog {
        return MutationLog::create([
            'mutation_request_id' => $mutationRequest->id,
            'actor_id' => $actor?->id,
            'status_from' => null,
            'status_to' => $mutationRequest->status,
            'title' => $title,
            'description' => $description,
            'is_sla_overdue' => false,
            'created_at' => now(),
        ]);
    }
}
