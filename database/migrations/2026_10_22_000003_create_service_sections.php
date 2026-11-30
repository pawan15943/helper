<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Flexible, article-style content for service pages: any number of sections (text, list, steps, links, note),
 * each in English and Hindi, optionally with a screenshot. Sections that share a tab group show as tabs
 * (e.g. "How to apply": Online · e-Mitra centre · Tehsil).
 * The old single "steps" and "notes" fields are moved into sections.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_sections', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->string('type', 12)->default('text');      // text | list | steps | links | note
            $t->string('title_en')->nullable();
            $t->string('title_hi')->nullable();
            $t->longText('body_en')->nullable();
            $t->longText('body_hi')->nullable();
            $t->string('group_en', 120)->nullable();       // same group = shown together as tabs
            $t->string('group_hi', 120)->nullable();
            $t->string('image')->nullable();               // uploads/services/…
            $t->string('caption_en')->nullable();
            $t->string('caption_hi')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        // move the old fields into sections, so nothing written so far is lost
        foreach (DB::table('services')->get() as $s) {
            $sort = 0;
            if (trim((string) $s->steps_en) !== '' || trim((string) $s->steps_hi) !== '') {
                DB::table('service_sections')->insert(['service_id' => $s->id, 'type' => 'steps', 'title_en' => 'How to apply', 'title_hi' => 'आवेदन कैसे करें',
                    'body_en' => $s->steps_en, 'body_hi' => $s->steps_hi, 'sort' => ++$sort, 'created_at' => now(), 'updated_at' => now()]);
            }
            if (trim((string) $s->notes_en) !== '' || trim((string) $s->notes_hi) !== '') {
                DB::table('service_sections')->insert(['service_id' => $s->id, 'type' => 'note', 'title_en' => 'Good to know', 'title_hi' => 'ध्यान दें',
                    'body_en' => $s->notes_en, 'body_hi' => $s->notes_hi, 'sort' => ++$sort, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_sections');
    }
};
