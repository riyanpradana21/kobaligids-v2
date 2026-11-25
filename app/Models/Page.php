<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'template',
        'featured_image',
        'content',
        'meta_data',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'meta_data' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($page) {
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
        });
    }

    public function translations()
    {
        return $this->hasMany(PageTranslation::class);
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

    public function getLocalizedContentAttribute(): ?string
    {
        $trans = $this->translation();
        return $trans && !empty($trans->content) ? $trans->content : $this->content;
    }

    public function seo()
    {
        return $this->morphOne(SeoMetadata::class, 'model');
    }
}
