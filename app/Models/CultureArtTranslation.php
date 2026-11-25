<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CultureArtTranslation extends Model
{
    use HasFactory;

    protected $table = 'culture_art_translations';

    protected $fillable = [
        'culture_art_id',
        'locale',
        'title',
        'slug',
        'introduction',
        'full_content',
        'historical_background',
        'cultural_meaning',
        'traditional_practice',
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

    public function cultureArt()
    {
        return $this->belongsTo(CultureArt::class);
    }
}
