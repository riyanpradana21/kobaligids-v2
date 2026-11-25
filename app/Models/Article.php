<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'author_id',
        'featured_image',
        'excerpt',
        'content',
        'reading_time_minutes',
        'is_featured',
        'status',
        'published_at',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'reading_time_minutes' => 'integer',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'view_count' => 'integer',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
            if ($article->status === 'published' && empty($article->published_at)) {
                $article->published_at = now();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(Admin::class, 'author_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'article_tag');
    }

    public function destinations()
    {
        return $this->belongsToMany(Destination::class, 'article_relations', 'article_id', 'destination_id');
    }

    public function cultureArts()
    {
        return $this->belongsToMany(CultureArt::class, 'article_relations', 'article_id', 'culture_art_id');
    }

    public function translations()
    {
        return $this->hasMany(ArticleTranslation::class);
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

    public function getLocalizedExcerptAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->excerpt) ? $trans->excerpt : $this->excerpt;
    }

    public function getLocalizedContentAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->content) ? $trans->content : $this->content;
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
        $message = "Hello Kobaligids! I read your story '{$this->title}' on the Kobaligids journal and would love to ask about recommendations for my Bali journey.";
        return "https://wa.me/{$phone}?text=" . rawurlencode($message);
    }
}
