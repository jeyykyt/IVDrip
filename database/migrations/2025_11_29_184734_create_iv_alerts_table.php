<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('iv_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('device_id');           // "bed-1"
            $table->string('status');             // "LEVEL_CRITICAL", etc.
            $table->integer('dpm')->nullable();
            $table->integer('fluid_ml')->nullable();
            $table->integer('expected_dpm')->nullable();
            $table->string('tube')->nullable();   // "BLOCKED"/"UNBLOCKED"
            $table->json('semaphore_response')->nullable();
            $table->timestamps();                 // created_at = alert time
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iv_alerts');
    }
};
