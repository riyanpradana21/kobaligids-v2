<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'region',
        'featured_image',
        'short_description',
        'full_description',
        'latitude',
        'longitude',
        'address',
        'location_details',
        'highlights',
        'things_to_know',
        'cultural_significance',
        'visitor_info',
        'travel_details',
        'is_featured',
        'rating',
        'review_count',
        'rating_source',
        'google_place_id',
        'google_maps_url',
        'is_recommended',
        'status',
        'sort_order',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'rating' => 'float',
            'review_count' => 'integer',
            'is_recommended' => 'boolean',
            'location_details' => 'array',
            'highlights' => 'array',
            'things_to_know' => 'array',
            'visitor_info' => 'array',
            'travel_details' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'view_count' => 'integer',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($destination) {
            if (empty($destination->slug)) {
                $destination->slug = Str::slug($destination->name);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function translations()
    {
        return $this->hasMany(DestinationTranslation::class);
    }

    public function translation(?string $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        return $this->translations->firstWhere('locale', $locale);
    }

    public function getLocalizedNameAttribute(): string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->name) ? $trans->name : $this->name;
    }

    public function getLocalizedShortDescriptionAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->short_description) ? $trans->short_description : $this->short_description;
    }

    public function getLocalizedFullDescriptionAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->full_description) ? $trans->full_description : $this->full_description;
    }

    public function getLocalizedCulturalSignificanceAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->cultural_significance) ? $trans->cultural_significance : $this->cultural_significance;
    }

    public function getLocalizedHighlightsAttribute(): array
    {
        $trans = $this->translation();
        return $trans && !empty($trans->highlights) ? $trans->highlights : ($this->highlights ?? []);
    }

    public function getLocalizedThingsToKnowAttribute(): array
    {
        $trans = $this->translation();
        return $trans && !empty($trans->things_to_know) ? $trans->things_to_know : ($this->things_to_know ?? []);
    }

    public function getLocalizedVisitorInfoAttribute(): array
    {
        $trans = $this->translation();
        return $trans && !empty($trans->visitor_info) ? $trans->visitor_info : ($this->visitor_info ?? []);
    }

    public function getLocalizedLocationDetailsAttribute(): array
    {
        $trans = $this->translation();
        $base = $this->location_details ?? [];
        $override = $trans?->location_details ?? [];
        return array_merge($base, array_filter($override, fn ($v) => !empty($v)));
    }

    public function getLocalizedTravelDetailsAttribute(): array
    {
        $trans = $this->translation();
        $base = $this->travel_details ?? [];
        $override = $trans?->travel_details ?? [];
        return array_merge($base, array_filter($override, fn ($v) => !empty($v)));
    }

    public function getFormattedReviewsAttribute(): string
    {
        $count = (int) ($this->review_count ?? 0);
        if ($count >= 1000) {
            return number_format($count / 1000, 1) . 'k';
        }
        return (string) $count;
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->featured_image)) {
            return asset('images/about-guide.jpg');
        }
        if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://')) {
            return $this->featured_image;
        }
        return asset(ltrim($this->featured_image, '/'));
    }

    public function relatedDestinations()
    {
        return $this->belongsToMany(Destination::class, 'destination_relations', 'destination_id', 'related_destination_id');
    }

    public function cultureArts()
    {
        return $this->belongsToMany(CultureArt::class, 'culture_art_destination');
    }

    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_relations', 'destination_id', 'article_id');
    }

    public function galleries()
    {
        return $this->morphToMany(Gallery::class, 'content', 'content_gallery');
    }

    public function seo()
    {
        return $this->morphOne(SeoMetadata::class, 'model');
    }

    public function revisions()
    {
        return $this->morphMany(ContentRevision::class, 'content');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeRecommended($query)
    {
        return $query->orderByDesc('is_recommended')
            ->orderByDesc('rating')
            ->orderByDesc('review_count')
            ->orderBy('sort_order');
    }

    public function scopeByRegion($query, string $region)
    {
        return $query->where('region', $region);
    }

    public function getWhatsAppUrlAttribute(): string
    {
        $phone = config('services.whatsapp.number', '6281338631929');
        $message = "Hello Kobaligids! I am interested in visiting {$this->name} in {$this->region}. Could you share more details or guidance for this destination?";
        return "https://wa.me/{$phone}?text=" . rawurlencode($message);
    }
}
