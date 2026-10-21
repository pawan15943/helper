<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tools', function (Blueprint $t) {
            $t->text('tips_en')->nullable(); // one tip per line
            $t->text('tips_hi')->nullable();
        });

        Schema::create('feedback', function (Blueprint $t) {
            $t->id();
            $t->string('page', 120)->index();
            $t->unsignedTinyInteger('rating');          // 1..5
            $t->text('message')->nullable();
            $t->string('lang', 2)->default('en');
            $t->string('ip_hash', 64)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
        Schema::table('tools', fn (Blueprint $t) => $t->dropColumn(['tips_en', 'tips_hi']));
    }
};
