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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('plate_number', 15)->index();
            $table->string('new_plate_number', 15)->nullable();
            $table->enum('vehicle_category', ['roda_2_3', 'roda_4_plus']);
            $table->string('brand_model', 120);
            $table->unsignedSmallInteger('manufacture_year');
            $table->string('color', 50);
            $table->string('chassis_no', 50)->index();
            $table->string('engine_no', 50);
            $table->string('registered_owner_name', 120);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
