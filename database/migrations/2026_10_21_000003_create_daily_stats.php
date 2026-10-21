<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_stats', function (Blueprint $t) {
            $t->id();
            $t->date('day')->unique();
            $t->unsignedInteger('visitors')->default(0);   // distinct visitors that day
            $t->unsignedInteger('views')->default(0);      // page opens
            $t->unsignedInteger('tool_uses')->default(0);  // tool page opens
            $t->timestamps();
        });
        Schema::table('visitors', fn (Blueprint $t) => $t->date('last_day')->nullable());
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_stats');
        Schema::table('visitors', fn (Blueprint $t) => $t->dropColumn('last_day'));
    }
};
