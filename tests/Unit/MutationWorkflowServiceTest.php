<?php

namespace Tests\Unit;

use App\Enums\MutationStatus;
use App\Exceptions\InvalidTransitionException;
use App\Exceptions\WorkflowConflictException;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\MutationWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MutationWorkflowServiceTest extends TestCase
{
    use RefreshDatabase;

    private MutationWorkflowService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new MutationWorkflowService;
    }

    private function createMutationRequest(
        MutationStatus $status = MutationStatus::PENDING_DOC_CHECK,
        mixed $slaDeadline = null,
    ): array {
        $origin = SamsatOffice::create([
            'office_code' => 'SBY-01',
            'name' => 'Samsat Surabaya Selatan',
            'province' => 'Jawa Timur',
            'city' => 'Surabaya',
            'address' => 'Jl. Ahmad Yani No. 1',
        ]);
        $helper = SamsatOffice::create([
            'office_code' => 'SLM-01',
            'name' => 'Samsat Sleman',
            'province' => 'DI Yogyakarta',
            'city' => 'Sleman',
            'address' => 'Jl. Magelang KM 10',
        ]);
        $dest = SamsatOffice::create([
            'office_code' => 'YK-01',
            'name' => 'Samsat Kota Yogyakarta',
            'province' => 'DI Yogyakarta',
            'city' => 'Yogyakarta',
            'address' => 'Jl. Tentara Pelajar No. 1',
        ]);

        $user = User::factory()->create([
            'role' => 'pemohon',
            'nik' => '3578010101010002',
        ]);

        $vehicle = Vehicle::create([
            'user_id' => $user->id,
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $user->name,
        ]);

        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00001',
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $origin->id,
            'helper_office_id' => $helper->id,
            'dest_office_id' => $dest->id,
            'status' => $status->value,
            'pnbp_total' => 535000,
            'sla_deadline' => $slaDeadline,
        ]);

        return [$mutation, $user];
    }

    public function test_valid_transition_pauses_sla_on_awaiting_helper_check_and_logs_audit(): void
    {
        [$mutation, $user] = $this->createMutationRequest(
            MutationStatus::PENDING_DOC_CHECK,
            now()->addHours(12),
        );

        $updated = $this->service->transition(
            $mutation,
            MutationStatus::AWAITING_HELPER_CHECK,
            $user,
            'Berkas Disetujui',
            'Seluruh berkas awal disetujui oleh Samsat Asal.',
            MutationStatus::PENDING_DOC_CHECK,
        );

        $this->assertSame(MutationStatus::AWAITING_HELPER_CHECK->value, $updated->status);
        $this->assertNull($updated->sla_deadline);
        $this->assertDatabaseHas('mutation_logs', [
            'mutation_request_id' => $mutation->id,
            'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
            'status_to' => MutationStatus::AWAITING_HELPER_CHECK->value,
            'is_sla_overdue' => false,
        ]);
    }

    public function test_transition_records_sla_overdue_when_deadline_has_passed(): void
    {
        [$mutation, $user] = $this->createMutationRequest(
            MutationStatus::PENDING_DOC_CHECK,
            now()->subHours(2),
        );

        $this->service->transition(
            $mutation,
            MutationStatus::REVISION_NEEDED,
            $user,
            'Perlu Revisi',
            'BPKB buram.',
            MutationStatus::PENDING_DOC_CHECK,
        );

        $this->assertDatabaseHas('mutation_logs', [
            'mutation_request_id' => $mutation->id,
            'status_to' => MutationStatus::REVISION_NEEDED->value,
            'is_sla_overdue' => true,
        ]);
    }

    public function test_illegal_transition_throws_invalid_transition_exception(): void
    {
        [$mutation, $user] = $this->createMutationRequest(MutationStatus::PENDING_DOC_CHECK);

        $this->expectException(InvalidTransitionException::class);

        $this->service->transition(
            $mutation,
            MutationStatus::COMPLETED,
            $user,
            'Ilegal',
            'Tidak boleh langsung selesai.',
        );
    }

    public function test_concurrency_conflict_throws_workflow_conflict_exception(): void
    {
        [$mutation, $user] = $this->createMutationRequest(MutationStatus::AWAITING_HELPER_CHECK);

        $this->expectException(WorkflowConflictException::class);

        $this->service->transition(
            $mutation,
            MutationStatus::AWAITING_HELPER_CHECK,
            $user,
            'Konflik',
            'Sudah diproses petugas lain.',
            MutationStatus::PENDING_DOC_CHECK,
        );
    }
}
