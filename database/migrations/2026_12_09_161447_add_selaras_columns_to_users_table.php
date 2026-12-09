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
        Schema::table('users', function (Blueprint $table) {
            $table->char('nik', 16)->nullable()->unique()->after('email');
            $table->string('phone', 20)->nullable()->after('nik');
            $table->enum('role', ['pemohon', 'petugas_samsat'])->default('pemohon')->after('phone');
            $table->foreignId('samsat_office_id')->nullable()->after('role')->constrained('samsat_offices')->nullOnDelete();

            $table->index(['role', 'samsat_office_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'samsat_office_id']);
            $table->dropConstrainedForeignId('samsat_office_id');
            $table->dropColumn(['nik', 'phone', 'role']);
        });
    }
};
