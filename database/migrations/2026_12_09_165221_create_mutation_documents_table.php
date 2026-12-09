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
        Schema::create('mutation_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mutation_request_id')->constrained('mutation_requests')->cascadeOnDelete();
            $table->enum('doc_type', ['ktp', 'stnk', 'bpkb', 'kuitansi', 'cek_fisik', 'bukti_bayar']);
            $table->string('file_path', 255);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->index(['mutation_request_id', 'doc_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutation_documents');
    }
};
