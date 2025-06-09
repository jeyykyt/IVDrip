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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name')->nullable();
            $table->float('current_flowrate')->default(0);
            $table->integer('current_driprate')->default(0);
            $table->float('current_fluidlevel')->default(0);
            $table->boolean('current_tubeblockage')->default(false);
            $table->float('input_flowrate')->nullable();
            $table->integer('input_driprate')->nullable();
            $table->boolean('input_tubeblockage')->default(false);
            $table->enum('status', ['normal', 'warning', 'critical'])->default('normal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
