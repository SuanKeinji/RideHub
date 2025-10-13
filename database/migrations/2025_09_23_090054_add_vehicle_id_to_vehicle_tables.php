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
        // Add vehicle_id to autos table
        Schema::table('autos', function (Blueprint $table) {
            $table->string('vehicle_id')->unique()->nullable();
        });

        // Add vehicle_id to vans table
        Schema::table('vans', function (Blueprint $table) {
            $table->string('vehicle_id')->unique()->nullable();
        });

        // Add vehicle_id to suvs table
        Schema::table('suvs', function (Blueprint $table) {
            $table->string('vehicle_id')->unique()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('autos', function (Blueprint $table) {
            $table->dropColumn('vehicle_id');
        });

        Schema::table('vans', function (Blueprint $table) {
            $table->dropColumn('vehicle_id');
        });

        Schema::table('suvs', function (Blueprint $table) {
            $table->dropColumn('vehicle_id');
        });
    }
};
