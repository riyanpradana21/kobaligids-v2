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
        Schema::create('culture_arts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('cultural_region')->nullable(); // Gianyar / Ubud, Karangasem, Denpasar, Tabanan, etc.
            $table->string('featured_image')->nullable();
            $table->text('introduction')->nullable();
            $table->longText('full_content')->nullable();
            $table->longText('historical_background')->nullable();
            $table->text('cultural_meaning')->nullable();
            $table->text('traditional_practice')->nullable();
            $table->text('references_sources')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['published', 'draft', 'archived'])->default('published');
            $table->integer('sort_order')->default(0);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamps();

            $table->index('cultural_region');
            $table->index('status');
            $table->index('is_featured');
            $table->index('sort_order');
        });

        Schema::create('culture_art_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('culture_art_id')->constrained('culture_arts')->cascadeOnDelete();
            $table->string('locale', 10);
            $table->string('title');
            $table->string('slug');
            $table->text('introduction')->nullable();
            $table->longText('full_content')->nullable();
            $table->longText('historical_background')->nullable();
            $table->text('cultural_meaning')->nullable();
            $table->text('traditional_practice')->nullable();
            $table->enum('status', ['completed', 'pending', 'needs_review', 'failed'])->default('completed');
            $table->timestamps();

            $table->unique(['culture_art_id', 'locale']);
            $table->index('locale');
        });

        Schema::create('culture_art_destination', function (Blueprint $table) {
            $table->id();
            $table->foreignId('culture_art_id')->constrained('culture_arts')->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['culture_art_id', 'destination_id'], 'culture_dest_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('culture_art_destination');
        Schema::dropIfExists('culture_art_translations');
        Schema::dropIfExists('culture_arts');
    }
};
