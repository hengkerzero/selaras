<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mutation_requests', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->enum('mutation_type', ['pindah_domisili', 'balik_nama']);
            $table->foreignId('origin_office_id')->constrained('samsat_offices');
            $table->foreignId('helper_office_id')->constrained('samsat_offices');
            $table->foreignId('dest_office_id')->constrained('samsat_offices');
            $table->string('status', 35)->index();
            $table->unsignedInteger('pnbp_total');
            $table->string('virtual_account_no', 30)->nullable();
            $table->char('physical_check_hash', 64)->nullable();
            $table->timestamp('physical_checked_at')->nullable();
            $table->string('fiscal_number', 60)->nullable()->unique();
            $table->date('temp_permit_expires_at')->nullable();
            $table->string('pickup_schedule', 180)->nullable();
            $table->timestamp('sla_deadline')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['origin_office_id', 'status']);
            $table->index(['helper_office_id', 'status']);
            $table->index(['dest_office_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutation_requests');
    }
};
