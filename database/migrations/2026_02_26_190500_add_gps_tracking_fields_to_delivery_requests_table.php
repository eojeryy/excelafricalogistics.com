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
        Schema::table('delivery_requests', function (Blueprint $table): void {
            $table->string('tracking_token', 80)->nullable()->unique()->after('assigned_at');
            $table->boolean('tracking_enabled')->default(false)->after('tracking_token');
            $table->timestamp('tracking_started_at')->nullable()->after('tracking_enabled');
            $table->decimal('last_latitude', 10, 7)->nullable()->after('tracking_started_at');
            $table->decimal('last_longitude', 10, 7)->nullable()->after('last_latitude');
            $table->timestamp('last_location_at')->nullable()->after('last_longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_requests', function (Blueprint $table): void {
            $table->dropColumn([
                'tracking_token',
                'tracking_enabled',
                'tracking_started_at',
                'last_latitude',
                'last_longitude',
                'last_location_at',
            ]);
        });
    }
};
