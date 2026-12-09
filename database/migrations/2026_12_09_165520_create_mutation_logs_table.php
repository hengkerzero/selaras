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
        Schema::create('mutation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mutation_request_id')->constrained('mutation_requests')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status_from', 35)->nullable();
            $table->string('status_to', 35);
            $table->string('title', 150);
            $table->text('description');
            $table->boolean('is_sla_overdue')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['mutation_request_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutation_logs');
    }
};
