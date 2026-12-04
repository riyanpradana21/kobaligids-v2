<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DestinationTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'locale',
        'name',
        'slug',
        'short_description',
        'full_description',
        'cultural_significance',
        'highlights',
        'things_to_know',
        'visitor_info',
        'location_details',
        'travel_details',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'things_to_know' => 'array',
            'visitor_info' => 'array',
            'location_details' => 'array',
            'travel_details' => 'array',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($trans) {
            if (empty($trans->slug) && !empty($trans->name)) {
                $trans->slug = Str::slug($trans->name);
            }
        });
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
