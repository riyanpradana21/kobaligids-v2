<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ArticleTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'locale',
        'title',
        'slug',
        'excerpt',
        'content',
        'status',
    ];

    protected static function booted()
    {
        static::saving(function ($trans) {
            if (empty($trans->slug) && !empty($trans->title)) {
                $trans->slug = Str::slug($trans->title);
            }
        });
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
