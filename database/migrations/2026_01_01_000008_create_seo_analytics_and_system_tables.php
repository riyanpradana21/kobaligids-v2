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
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // en, id, nl, fr
            $table->string('name');
            $table->string('native_name');
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('seo_metadata', function (Blueprint $table) {
            $table->id();
            $table->string('model_type'); // Destination, CultureArt, Article, Page, etc.
            $table->unsignedBigInteger('model_id');
            $table->string('locale', 10)->default('en');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots')->default('index, follow');
            $table->string('schema_type')->nullable(); // TouristAttraction, Place, Article, WebPage
            $table->timestamps();

            $table->unique(['model_type', 'model_id', 'locale']);
            $table->index(['model_type', 'model_id']);
        });

        Schema::create('seo_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('source_url')->unique();
            $table->string('target_url');
            $table->smallInteger('status_code')->default(301); // 301, 302
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('hits')->default(0);
            $table->timestamps();
        });

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type'); // page_view, whatsapp_click, search, map_interaction
            $table->string('page_url');
            $table->string('content_type')->nullable(); // destination, culture_art, article, page
            $table->unsignedBigInteger('content_id')->nullable();
            $table->string('referrer')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('session_id')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('event_type');
            $table->index(['content_type', 'content_id']);
            $table->index('created_at');
        });

        Schema::create('content_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('content_type'); // Destination, CultureArt, Article, Page
            $table->unsignedBigInteger('content_id');
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->unsignedInteger('revision_number');
            $table->json('previous_content')->nullable();
            $table->json('updated_content')->nullable();
            $table->string('change_note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['content_type', 'content_id']);
            $table->index('admin_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_revisions');
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('seo_redirects');
        Schema::dropIfExists('seo_metadata');
        Schema::dropIfExists('languages');
    }
};
