<?php

namespace App\Support\Media;

final class YoutubeUrl
{
    /**
     * Ambil ID video YouTube (11 karakter) dari watch/shorts/embed/youtu.be.
     */
    public static function videoId(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        if (! in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtu.be', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            return null;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        $videoId = '';

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = $path;
        } else {
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            $videoId = (string) ($query['v'] ?? '');
        }

        if ($videoId === '' && preg_match('#^(?:embed|shorts|live)/([A-Za-z0-9_-]{11})$#', $path, $matches) === 1) {
            $videoId = $matches[1];
        }

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) === 1 ? $videoId : null;
    }
}
