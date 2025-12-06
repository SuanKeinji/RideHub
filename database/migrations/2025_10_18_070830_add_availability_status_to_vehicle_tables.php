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
        Schema::table('autos', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'not_available', 'in_use'])->default('available');
        });

        Schema::table('vans', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'not_available', 'in_use'])->default('available');
        });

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
