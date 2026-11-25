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
        'featured_image',
        'introduction',
        'full_content',
        'historical_background',
        'cultural_meaning',
        'traditional_practice',
        'references_sources',
        'is_featured',
        'status',
        'sort_order',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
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

    public function getWhatsAppUrlAttribute(): string
    {
        $phone = config('services.whatsapp.number', '6281338631929');
        $message = "Hello Kobaligids! I am fascinated by your article on '{$this->title}'. Could you tell me more about authentic cultural experiences related to this in Bali?";
        return "https://wa.me/{$phone}?text=" . rawurlencode($message);
    }
}
