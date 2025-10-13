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
            $table->enum('status', ['pending', 'approved', 'denied'])->default('pending');
        });

        Schema::table('suvs', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'denied'])->default('pending');
        });

        Schema::table('vans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'denied'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('autos', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('suvs', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('vans', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
