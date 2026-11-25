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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('region')->default('Central Bali'); // South Bali, Central Bali, East Bali, North Bali, West Bali, Nusa Islands
            $table->string('featured_image')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('address')->nullable();
            $table->json('highlights')->nullable();
            $table->json('things_to_know')->nullable();
            $table->text('cultural_significance')->nullable();
            $table->json('visitor_info')->nullable(); // best_time, opening_hours, dress_code, entrance_fee_info
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['published', 'draft', 'archived'])->default('published');
            $table->integer('sort_order')->default(0);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamps();

            $table->index('region');
            $table->index('status');
            $table->index('is_featured');
            $table->index('sort_order');
        });

        Schema::create('destination_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->string('locale', 10); // en, id, nl, fr
            $table->string('name');
            $table->string('slug');
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->text('cultural_significance')->nullable();
            $table->json('highlights')->nullable();
            $table->json('things_to_know')->nullable();
            $table->json('visitor_info')->nullable();
            $table->enum('status', ['completed', 'pending', 'needs_review', 'failed'])->default('completed');
            $table->timestamps();

            $table->unique(['destination_id', 'locale']);
            $table->index('locale');
        });

        Schema::create('destination_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->foreignId('related_destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['destination_id', 'related_destination_id'], 'dest_rel_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destination_relations');
        Schema::dropIfExists('destination_translations');
        Schema::dropIfExists('destinations');
    }
};
