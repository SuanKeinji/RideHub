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
        // Add availability_status to autos table
        Schema::table('autos', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'not_available', 'in_use'])->default('available');
        });

        // Add availability_status to vans table
        Schema::table('vans', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'not_available', 'in_use'])->default('available');
        });

        // Add availability_status to suvs table
        Schema::table('suvs', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'not_available', 'in_use'])->default('available');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('autos', function (Blueprint $table) {
            $table->dropColumn('availability_status');
        });

        Schema::table('vans', function (Blueprint $table) {
            $table->dropColumn('availability_status');
        });

        Schema::table('suvs', function (Blueprint $table) {
            $table->dropColumn('availability_status');
        });
    }
};
