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
        Schema::table('delivery_requests', function (Blueprint $table) {
            $table->string('rider_name')->nullable()->after('flat_rate_amount');
            $table->string('rider_phone', 20)->nullable()->after('rider_name');
            $table->timestamp('assigned_at')->nullable()->after('rider_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_requests', function (Blueprint $table) {
            $table->dropColumn(['rider_name', 'rider_phone', 'assigned_at']);
        });
    }
};
