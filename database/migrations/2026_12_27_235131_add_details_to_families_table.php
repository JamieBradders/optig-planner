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
        Schema::table('families', function (Blueprint $table) {
            // Empty until the second step of setup is saved.
            $table->string('name')->nullable()->after('id');
            $table->string('timezone')->nullable()->after('name');
            $table->string('first_day_of_week')->nullable()->after('timezone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('families', function (Blueprint $table) {
            $table->dropColumn(['name', 'timezone', 'first_day_of_week']);
        });
    }
};
