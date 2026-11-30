<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 7 (core): e-Mitra service guide — bilingual service pages, glossary, visitor questions and the FAQ answers
 * made from them. Sync tables (sync_sources, sync_runs, sync_changes) come with the sync round.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name_en');
            $t->string('name_hi')->nullable();
            $t->string('icon', 40)->default('folder');
            $t->string('color', 20)->default('#0a84ff');
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('slug')->unique();                     // same Latin slug for /services/x and /hi/services/x
            $t->string('name_en');
            $t->string('name_hi')->nullable();
            $t->string('aliases', 500)->nullable();           // other names people search for, any language, comma separated
            $t->text('summary_en')->nullable();
            $t->text('summary_hi')->nullable();
            $t->longText('steps_en')->nullable();             // one step per line
            $t->longText('steps_hi')->nullable();
            $t->longText('documents_en')->nullable();         // one document per line
            $t->longText('documents_hi')->nullable();
            $t->text('fees_en')->nullable();
            $t->text('fees_hi')->nullable();
            $t->string('time_en')->nullable();                // processing time
            $t->string('time_hi')->nullable();
            $t->longText('notes_en')->nullable();             // extra notes (simple HTML)
            $t->longText('notes_hi')->nullable();
            $t->string('official_url', 500)->nullable();
            $t->string('source_name')->nullable();            // credit line, e.g. "e-Mitra portal, Govt of Rajasthan"
            $t->string('meta_desc_en', 500)->nullable();
            $t->string('meta_desc_hi', 500)->nullable();
            $t->string('hi_origin', 20)->default('manual');   // official | manual | ai_draft
            $t->boolean('en_reviewed')->default(false);
            $t->boolean('hi_reviewed')->default(false);
            $t->string('status', 20)->default('draft')->index(); // draft | published
            $t->timestamp('content_updated_at')->nullable();  // the public "Last updated" date
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->text('search_text')->nullable();              // built on save: names, aliases, Hinglish spelling
            $t->unsignedBigInteger('views')->default(0);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('videos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->string('youtube_id', 20);
            $t->string('title_en')->nullable();
            $t->string('title_hi')->nullable();
            $t->string('channel')->nullable();
            $t->string('lang', 2)->default('hi');
            $t->string('status', 20)->default('approved')->index(); // pending | approved | rejected (sync adds pending)
            $t->string('source', 20)->default('manual');           // manual | sync
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
            $t->unique(['service_id', 'youtube_id']);
        });

        Schema::create('glossary_terms', function (Blueprint $t) {
            $t->id();
            $t->string('term_en')->unique();
            $t->string('term_hi');
            $t->string('wrong_hi', 500)->nullable(); // spellings to avoid, comma separated
            $t->string('note')->nullable();
            $t->timestamps();
        });

        // FAQ entries. Made by the admin, usually from one or more visitor questions.
        Schema::create('answers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->text('question_en');
            $t->text('question_hi')->nullable();
            $t->longText('answer_en');
            $t->longText('answer_hi')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->text('body');
            $t->string('lang', 2)->default('en');
            $t->string('email', 190)->nullable();
            $t->string('phone', 20)->nullable();
            $t->string('status', 20)->default('new')->index(); // new | answered | spam
            $t->foreignId('answer_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamp('notified_at')->nullable();
            $t->string('visitor_hash', 64)->nullable()->index();
            $t->string('device', 10)->default('desktop');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['questions', 'answers', 'glossary_terms', 'videos', 'services', 'service_categories'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
