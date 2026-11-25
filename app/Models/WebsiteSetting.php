<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class WebsiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
    ];

    public static function get(string $key, $default = null)
    {
        return Cache::remember("website_setting_{$key}", 3600, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    public static function set(string $key, $value, string $group = 'general', string $type = 'text'): self
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'type' => $type]
        );

        Cache::forget("website_setting_{$key}");
        Cache::forget("all_website_settings");

        return $setting;
    }

    public static function allGrouped(): array
    {
        return Cache::remember("all_website_settings", 3600, function () {
            return self::all()->groupBy('group')->mapWithKeys(function ($group, $key) {
                return [$key => $group->pluck('value', 'key')];
            })->toArray();
        });
    }
}
