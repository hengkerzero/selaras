<?php

namespace App\Policies;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\User;

class MutationRequestPolicy
{
    public function view(User $user, MutationRequest $mutationRequest): bool
    {
        if ($user->role === 'pemohon') {
            return (int) $mutationRequest->user_id === (int) $user->id;
        }

        if ($user->role === 'petugas_samsat' && $user->samsat_office_id !== null) {
            return in_array((int) $user->samsat_office_id, [
                (int) $mutationRequest->origin_office_id,
                (int) $mutationRequest->helper_office_id,
                (int) $mutationRequest->dest_office_id,
            ], true);
        }

        return false;
    }

    public function revise(User $user, MutationRequest $mutationRequest): bool
    {
        return $user->role === 'pemohon'
            && (int) $mutationRequest->user_id === (int) $user->id
            && $mutationRequest->status === MutationStatus::REVISION_NEEDED->value;
    }

    public function uploadPayment(User $user, MutationRequest $mutationRequest): bool
    {
        return $user->role === 'pemohon'
            && (int) $mutationRequest->user_id === (int) $user->id
            && $mutationRequest->status === MutationStatus::AWAITING_PAYMENT->value;
    }

    public function viewDocument(User $user, MutationRequest $mutationRequest): bool
    {
        return $this->view($user, $mutationRequest);
    }

    public function downloadPdf(User $user, MutationRequest $mutationRequest): bool
    {
        if (! $this->view($user, $mutationRequest)) {
            return false;
        }

        return in_array($mutationRequest->status, [
            MutationStatus::DEST_REGISTRATION->value,
            MutationStatus::AWAITING_PAYMENT->value,
            MutationStatus::PAYMENT_VERIFICATION->value,
            MutationStatus::COMPLETED->value,
        ], true);
    }

    public function reviewDocuments(User $user, MutationRequest $mutationRequest): bool
    {
        return $this->isActiveOfficerFor($user, $mutationRequest, MutationStatus::PENDING_DOC_CHECK, 'origin_office_id');
    }

    public function submitPhysicalCheck(User $user, MutationRequest $mutationRequest): bool
    {
        return $this->isActiveOfficerFor($user, $mutationRequest, MutationStatus::AWAITING_HELPER_CHECK, 'helper_office_id');
    }

    public function issueEfiskal(User $user, MutationRequest $mutationRequest): bool
    {
        return $this->isActiveOfficerFor($user, $mutationRequest, MutationStatus::ORIGIN_CLEARANCE, 'origin_office_id');
    }

    public function issueVa(User $user, MutationRequest $mutationRequest): bool
    {
        return $this->isActiveOfficerFor($user, $mutationRequest, MutationStatus::DEST_REGISTRATION, 'dest_office_id');
    }

    public function complete(User $user, MutationRequest $mutationRequest): bool
    {
        return $this->isActiveOfficerFor($user, $mutationRequest, MutationStatus::PAYMENT_VERIFICATION, 'dest_office_id');
    }

    public function reject(User $user, MutationRequest $mutationRequest): bool
    {
        if ($user->role !== 'petugas_samsat' || $user->samsat_office_id === null) {
            return false;
        }

        $status = MutationStatus::tryFrom($mutationRequest->status);
        if ($status === null) {
            return false;
        }

        $officeColumn = match ($status->activeOfficeRole()) {
            'origin' => 'origin_office_id',
            'helper' => 'helper_office_id',
            'dest' => 'dest_office_id',
            default => null,
        };

        if ($officeColumn === null) {
            return false;
        }

        return (int) $user->samsat_office_id === (int) $mutationRequest->{$officeColumn};
    }

    private function isActiveOfficerFor(
        User $user,
        MutationRequest $mutationRequest,
        MutationStatus $requiredStatus,
        string $officeColumn,
    ): bool {
        return $user->role === 'petugas_samsat'
            && $user->samsat_office_id !== null
            && $mutationRequest->status === $requiredStatus->value
            && (int) $user->samsat_office_id === (int) $mutationRequest->{$officeColumn};
    }
}
