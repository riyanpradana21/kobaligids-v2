<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PageTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'locale',
        'title',
        'slug',
        'content',
        'meta_data',
    ];

    protected function casts(): array
    {
        return [
            'meta_data' => 'array',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($trans) {
            if (empty($trans->slug) && !empty($trans->title)) {
                $trans->slug = Str::slug($trans->title);
            }
        });
    }

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
