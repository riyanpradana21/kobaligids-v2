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
        'highlights',
        'things_to_know',
        'cultural_significance',
        'visitor_info',
        'is_featured',
        'status',
        'sort_order',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'highlights' => 'array',
            'things_to_know' => 'array',
            'visitor_info' => 'array',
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
