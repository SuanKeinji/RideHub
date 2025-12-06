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
            $table->string('model')->after('make');
        });

        Schema::table('suvs', function (Blueprint $table) {
            $table->string('model')->after('make');
        });

        Schema::table('vans', function (Blueprint $table) {
            $table->string('model')->after('make');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('autos', function (Blueprint $table) {
            $table->dropColumn('model');
        });

        Schema::table('suvs', function (Blueprint $table) {
            $table->dropColumn('model');
        });

        Schema::table('vans', function (Blueprint $table) {
            $table->dropColumn('model');
        });
    }
};
