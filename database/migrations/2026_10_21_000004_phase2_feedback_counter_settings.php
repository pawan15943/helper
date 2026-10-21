<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * PRD Phase 2: helpful yes/no feedback, unique visitors per page, per-page daily stats,
 * and the contact settings (logo, address, phone, WhatsApp).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feedback', function (Blueprint $t) {
            $t->boolean('helpful')->nullable()->after('page');
            $t->string('page_title', 200)->nullable()->after('page');
            $t->text('comment')->nullable();
            $t->string('email', 190)->nullable();
            $t->string('device', 10)->default('desktop');        // mobile | tablet | desktop
            $t->string('status', 10)->default('new')->index();   // new | read | done
            $t->string('visitor_hash', 64)->nullable()->index();
        });
        // old 1–5 stars → helpful yes/no (3 stars = no answer)
        DB::table('feedback')->update([
            'comment' => DB::raw('message'),
            'visitor_hash' => DB::raw('ip_hash'),
            'helpful' => DB::raw('CASE WHEN rating >= 4 THEN 1 WHEN rating <= 2 THEN 0 ELSE NULL END'),
        ]);
        Schema::table('feedback', fn (Blueprint $t) => $t->dropColumn(['rating', 'message', 'ip_hash']));

        Schema::table('page_views', fn (Blueprint $t) => $t->unsignedBigInteger('visitors')->default(0)->after('views'));

        Schema::create('page_visitors', function (Blueprint $t) {
            $t->foreignId('visitor_id')->constrained()->cascadeOnDelete();
            $t->string('page', 120);
            $t->timestamp('first_seen')->useCurrent();
            $t->date('last_day')->nullable();                   // last day this visitor opened this page
            $t->primary(['visitor_id', 'page']);
        });

        Schema::create('page_daily_stats', function (Blueprint $t) {
            $t->date('day');
            $t->string('page', 120);
            $t->unsignedInteger('views')->default(0);
            $t->unsignedInteger('visitors')->default(0);
            $t->primary(['day', 'page']);
        });

        $now = now();
        $rows = [
            // key, label, type, en, hi, sort
            ['logo', 'Logo (PNG, SVG or WebP, max 500 KB)', 'image', null, null, 1],
            ['address', 'Address', 'textarea', null, null, 3],
            ['phone', 'Phone', 'text', null, null, 4],
            ['whatsapp', 'WhatsApp number (with country code, e.g. 919876543210)', 'text', null, null, 5],
        ];
        foreach ($rows as [$k, $label, $type, $en, $hi, $sort]) {
            DB::table('settings')->insertOrIgnore([
                'group' => 'general', 'key' => $k, 'label' => $label, 'type' => $type,
                'value_en' => $en, 'value_hi' => $hi, 'sort' => $sort, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', ['logo', 'address', 'phone', 'whatsapp'])->delete();
        Schema::dropIfExists('page_daily_stats');
        Schema::dropIfExists('page_visitors');
        Schema::table('page_views', fn (Blueprint $t) => $t->dropColumn('visitors'));

        Schema::table('feedback', function (Blueprint $t) {
            $t->unsignedTinyInteger('rating')->default(3);
            $t->text('message')->nullable();
            $t->string('ip_hash', 64)->nullable();
        });
        DB::table('feedback')->update([
            'message' => DB::raw('comment'), 'ip_hash' => DB::raw('visitor_hash'),
            'rating' => DB::raw('CASE WHEN helpful = 1 THEN 5 WHEN helpful = 0 THEN 1 ELSE 3 END'),
        ]);
        Schema::table('feedback', fn (Blueprint $t) => $t->dropColumn(['helpful', 'page_title', 'comment', 'email', 'device', 'status', 'visitor_hash']));
    }
};
