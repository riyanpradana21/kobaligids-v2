<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->decimal('rating', 3, 2)->default(4.80)->after('is_featured');
            $table->unsignedInteger('review_count')->default(150)->after('rating');
            $table->string('rating_source', 60)->default('Google Maps')->after('review_count');
            $table->string('google_place_id')->nullable()->after('rating_source');
            $table->string('google_maps_url')->nullable()->after('google_place_id');
            $table->boolean('is_recommended')->default(false)->after('google_maps_url');
            $table->json('location_details')->nullable()->after('address');
            $table->json('travel_details')->nullable()->after('visitor_info');

            $table->index('is_recommended');
            $table->index('rating');
        });

        Schema::table('destination_translations', function (Blueprint $table) {
            $table->json('location_details')->nullable()->after('visitor_info');
            $table->json('travel_details')->nullable()->after('location_details');
        });

        Schema::table('culture_arts', function (Blueprint $table) {
            $table->decimal('rating', 3, 2)->default(4.85)->after('is_featured');
            $table->unsignedInteger('review_count')->default(95)->after('rating');
            $table->string('rating_source', 60)->default('Google Maps')->after('review_count');
            $table->string('google_place_id')->nullable()->after('rating_source');
            $table->string('google_maps_url')->nullable()->after('google_place_id');
            $table->boolean('is_recommended')->default(false)->after('google_maps_url');
            $table->json('location_details')->nullable()->after('cultural_region');
            $table->json('event_details')->nullable()->after('references_sources');

            $table->index('is_recommended');
            $table->index('rating');
        });

        Schema::table('culture_art_translations', function (Blueprint $table) {
            $table->json('location_details')->nullable()->after('traditional_practice');
            $table->json('event_details')->nullable()->after('location_details');
        });
    }

    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropIndex(['is_recommended']);
            $table->dropIndex(['rating']);
            $table->dropColumn([
                'rating',
                'review_count',
                'rating_source',
                'google_place_id',
                'google_maps_url',
                'is_recommended',
                'location_details',
                'travel_details',
            ]);
        });

        Schema::table('destination_translations', function (Blueprint $table) {
            $table->dropColumn(['location_details', 'travel_details']);
        });

        Schema::table('culture_arts', function (Blueprint $table) {
            $table->dropIndex(['is_recommended']);
            $table->dropIndex(['rating']);
            $table->dropColumn([
                'rating',
                'review_count',
                'rating_source',
                'google_place_id',
                'google_maps_url',
                'is_recommended',
                'location_details',
                'event_details',
            ]);
        });

        Schema::table('culture_art_translations', function (Blueprint $table) {
            $table->dropColumn(['location_details', 'event_details']);
        });
    }
};
