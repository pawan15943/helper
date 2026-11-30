<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** "Time taken" often needs two sentences (officer limits, auto-approval), so 190 characters was too short. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $t) {
            $t->string('time_en', 500)->nullable()->change();
            $t->string('time_hi', 500)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $t) {
            $t->string('time_en', 190)->nullable()->change();
            $t->string('time_hi', 190)->nullable()->change();
        });
    }
};
