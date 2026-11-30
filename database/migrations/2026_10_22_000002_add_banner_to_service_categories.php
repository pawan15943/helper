<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Category banners on the e-Mitra services list: an image (uploaded, or a built-in illustration) and a short line. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_categories', function (Blueprint $t) {
            $t->string('banner')->nullable()->after('color');   // uploads/… or img/services/….svg
            $t->string('desc_en', 300)->nullable()->after('name_hi');
            $t->string('desc_hi', 300)->nullable()->after('desc_en');
        });
    }

    public function down(): void
    {
        Schema::table('service_categories', fn (Blueprint $t) => $t->dropColumn(['banner', 'desc_en', 'desc_hi']));
    }
};
