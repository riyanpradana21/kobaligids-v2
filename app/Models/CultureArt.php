<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CultureArt extends Model
{
    use HasFactory;

    protected $table = 'culture_arts';

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'cultural_region',
        'location_details',
        'featured_image',
        'introduction',
        'full_content',
        'historical_background',
        'cultural_meaning',
        'traditional_practice',
        'references_sources',
        'event_details',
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
            'is_featured' => 'boolean',
            'is_recommended' => 'boolean',
            'rating' => 'float',
            'review_count' => 'integer',
            'location_details' => 'array',
            'event_details' => 'array',
            'sort_order' => 'integer',
            'view_count' => 'integer',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($item) {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->title);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function translations()
    {
        return $this->hasMany(CultureArtTranslation::class);
    }

    public function translation(?string $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        return $this->translations->firstWhere('locale', $locale);
    }

    public function getLocalizedTitleAttribute(): string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->title) ? $trans->title : $this->title;
    }

    public function getLocalizedIntroductionAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->introduction) ? $trans->introduction : $this->introduction;
    }

    public function getLocalizedFullContentAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->full_content) ? $trans->full_content : $this->full_content;
    }

    public function getLocalizedShortDescriptionAttribute(): ?string
    {
        return $this->localized_introduction;
    }

    public function getLocalizedFullDescriptionAttribute(): ?string
    {
        return $this->localized_full_content;
    }

    public function getLocalizedHistoricalBackgroundAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->historical_background) ? $trans->historical_background : $this->historical_background;
    }

    public function getLocalizedCulturalMeaningAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->cultural_meaning) ? $trans->cultural_meaning : $this->cultural_meaning;
    }

    public function getLocalizedTraditionalPracticeAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->traditional_practice) ? $trans->traditional_practice : $this->traditional_practice;
    }

    public function getLocalizedLocationDetailsAttribute(): array
    {
        $trans = $this->translation();
        $base = $this->location_details ?? [];
        $override = $trans?->location_details ?? [];
        return array_merge($base, array_filter($override, fn ($v) => !empty($v)));
    }

    public function getLocalizedEventDetailsAttribute(): array
    {
        $trans = $this->translation();
        $base = $this->event_details ?? [];
        $override = $trans?->event_details ?? [];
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

    public function destinations()
    {
        return $this->belongsToMany(Destination::class, 'culture_art_destination');
    }

    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_relations', 'culture_art_id', 'article_id');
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

    public function getWhatsAppUrlAttribute(): string
    {
        $phone = config('services.whatsapp.number', '6281338631929');
        $message = "Hello Kobaligids! I am fascinated by your article on '{$this->title}'. Could you tell me more about authentic cultural experiences related to this in Bali?";
        return "https://wa.me/{$phone}?text=" . rawurlencode($message);
    }
}
