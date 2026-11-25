<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'event_type',
        'page_url',
        'content_type',
        'content_id',
        'referrer',
        'ip_address',
        'user_agent',
        'session_id',
        'meta',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public static function track(string $eventType, string $pageUrl, ?string $contentType = null, ?int $contentId = null, ?array $meta = null): self
    {
        return self::create([
            'event_type' => $eventType,
            'page_url' => $pageUrl,
            'content_type' => $contentType,
            'content_id' => $contentId,
            'referrer' => request()->header('referer'),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'session_id' => session()->getId(),
            'meta' => $meta,
            'created_at' => now(),
        ]);
    }
}
