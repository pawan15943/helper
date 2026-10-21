<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('admin')->after('email'); // superadmin | admin
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('group', 30)->default('general');
            $t->string('key')->unique();
            $t->string('label')->nullable();
            $t->string('type', 20)->default('text'); // text | textarea | color | url | email
            $t->text('value_en')->nullable();
            $t->text('value_hi')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name_en');
            $t->string('name_hi')->nullable();
            $t->string('emoji', 16)->nullable();
            $t->string('color', 20)->default('#0a84ff');
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('tools', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('slug')->unique();
            $t->string('view')->nullable();              // blade view under resources/views/tools
            $t->string('name_en');
            $t->string('name_hi')->nullable();
            $t->string('menu_sub_en')->nullable();       // small line in the menu
            $t->string('menu_sub_hi')->nullable();
            $t->string('desc_en')->nullable();           // line on home list
            $t->string('desc_hi')->nullable();
            $t->string('tile_title_en')->nullable();     // featured tile
            $t->string('tile_title_hi')->nullable();
            $t->string('tile_desc_en')->nullable();
            $t->string('tile_desc_hi')->nullable();
            $t->string('badge_en', 40)->nullable();
            $t->string('badge_hi', 40)->nullable();
            $t->string('icon', 40)->default('wrench');   // lucide icon name
            $t->string('color', 20)->nullable();
            $t->string('search_keywords')->nullable();
            $t->string('meta_title_en')->nullable();
            $t->string('meta_title_hi')->nullable();
            $t->text('meta_desc_en')->nullable();
            $t->text('meta_desc_hi')->nullable();
            $t->text('meta_keywords')->nullable();
            $t->string('og_image')->nullable();
            $t->longText('schema_json')->nullable();     // JSON array of ld+json objects
            $t->longText('about_en')->nullable();        // About / FAQ block (HTML)
            $t->longText('about_hi')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->unsignedInteger('featured_sort')->default(0);
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->unsignedBigInteger('views')->default(0);
            $t->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->string('location', 20);                  // header | footer | tabbar
            $t->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $t->string('type', 20)->default('link');     // link | tools (auto dropdown of all tools) | dropdown
            $t->string('label_en');
            $t->string('label_hi')->nullable();
            $t->string('url')->nullable();
            $t->string('sub_en')->nullable();
            $t->string('sub_hi')->nullable();
            $t->string('icon', 40)->nullable();
            $t->boolean('new_tab')->default(false);
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title_en');
            $t->string('title_hi')->nullable();
            $t->longText('body_en')->nullable();
            $t->longText('body_hi')->nullable();
            $t->string('meta_desc_en', 500)->nullable();
            $t->string('meta_desc_hi', 500)->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('visitors', function (Blueprint $t) {
            $t->id();
            $t->string('hash', 64)->unique();
            $t->timestamps();
        });

        Schema::create('page_views', function (Blueprint $t) {
            $t->id();
            $t->string('page')->unique();
            $t->unsignedBigInteger('views')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['page_views', 'visitors', 'pages', 'menu_items', 'tools', 'categories', 'settings'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
