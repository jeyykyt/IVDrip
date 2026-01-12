<?php
// php artisan make:migration add_event_time_s_to_iv_alerts

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iv_alerts', function (Blueprint $table) {
            // store seconds since Unix epoch (with fractions)
            $table->decimal('event_time_s', 15, 3)->nullable()->after('semaphore_response');
        });
    }

    public function down(): void
    {
        Schema::table('iv_alerts', function (Blueprint $table) {
            $table->dropColumn('event_time_s');
        });
    }
};
