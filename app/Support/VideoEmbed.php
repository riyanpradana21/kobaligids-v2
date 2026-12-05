<?php

namespace App\Support;

class VideoEmbed
{
    public static function parse(?string $url): array
    {
        $url = trim((string) $url);
        if ($url === '') {
            return [
                'valid' => false,
                'provider' => 'none',
                'embed_url' => null,
                'ambient_url' => null,
                'watch_url' => null,
            ];
        }

        // Local path MP4/WebM
        if (str_starts_with($url, '/') && preg_match('/\.(mp4|webm)(\?.*)?$/i', $url)) {
            return [
                'valid' => true,
                'provider' => 'mp4',
                'embed_url' => $url,
                'ambient_url' => $url,
                'watch_url' => $url,
            ];
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return ['valid' => false, 'provider' => 'invalid', 'embed_url' => null, 'ambient_url' => null, 'watch_url' => null];
        }

        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        if (!in_array($scheme, ['http', 'https'], true)) {
            return ['valid' => false, 'provider' => 'invalid', 'embed_url' => null, 'ambient_url' => null, 'watch_url' => null];
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if (str_contains($host, 'youtube.com') || str_contains($host, 'youtu.be') || str_contains($host, 'youtube-nocookie.com')) {
            $videoId = null;
            if (str_contains($host, 'youtu.be')) {
                $videoId = trim($path, '/');
            } elseif (preg_match('#/(?:embed|shorts|v)/([a-zA-Z0-9_-]{6,})#', $path, $m)) {
                $videoId = $m[1];
            } elseif (!empty($parts['query'])) {
                parse_str($parts['query'], $q);
                $videoId = $q['v'] ?? null;
            }

            if ($videoId && preg_match('/^[a-zA-Z0-9_-]{6,}$/', $videoId)) {
                return [
                    'valid' => true,
                    'provider' => 'youtube',
                    'embed_url' => "https://www.youtube-nocookie.com/embed/{$videoId}?autoplay=1&rel=0&modestbranding=1",
                    'ambient_url' => "https://www.youtube-nocookie.com/embed/{$videoId}?autoplay=1&mute=1&loop=1&playlist={$videoId}&controls=0&showinfo=0&rel=0&modestbranding=1&playsinline=1",
                    'watch_url' => "https://www.youtube.com/watch?v={$videoId}",
                ];
            }
        }

        if (str_contains($host, 'vimeo.com')) {
            if (preg_match('#/(?:video/)?(\d+)#', $path, $m)) {
                $vimeoId = $m[1];
                return [
                    'valid' => true,
                    'provider' => 'vimeo',
                    'embed_url' => "https://player.vimeo.com/video/{$vimeoId}?autoplay=1&dnt=1",
                    'ambient_url' => "https://player.vimeo.com/video/{$vimeoId}?background=1&autoplay=1&loop=1&muted=1&dnt=1",
                    'watch_url' => "https://vimeo.com/{$vimeoId}",
                ];
            }
        }

        if (preg_match('/\.(mp4|webm)(\?.*)?$/i', $path)) {
            return [
                'valid' => true,
                'provider' => 'mp4',
                'embed_url' => $url,
                'ambient_url' => $url,
                'watch_url' => $url,
            ];
        }

        return [
            'valid' => true,
            'provider' => 'external',
            'embed_url' => null,
            'ambient_url' => null,
            'watch_url' => $url,
        ];
    }
}
