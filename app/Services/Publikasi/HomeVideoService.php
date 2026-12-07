<?php

namespace App\Services\Publikasi;

use App\Models\MediaItem;
use App\Models\Setting;
use App\Support\Media\YoutubeUrl;

final class HomeVideoService
{
    public const MODE_MANUAL = 'manual';

    public const MODE_LATEST = 'latest';

    /**
     * @return array{youtube_id: string, url: string, watch_url: string, embed_url: string, thumbnail_url: string, thumbnail_fallback_url: string, title: string, caption: ?string, source: string, album: ?string, upload_date: ?string}|null
     */
    public function resolve(): ?array
    {
        $mode = Setting::get('beranda_video_mode', self::MODE_LATEST);

        if ($mode === self::MODE_MANUAL) {
            $url = Setting::get('beranda_video_url');
            $videoId = YoutubeUrl::videoId($url);

            if ($videoId) {
                $item = MediaItem::query()
                    ->where('tipe', 'video')
                    ->where('video_url', $url)
                    ->with('album:id,title')
                    ->first();

                return $this->payload(
                    $videoId,
                    (string) $url,
                    Setting::get('beranda_video_title') ?: $item?->title ?: $item?->caption,
                    Setting::get('beranda_video_caption') ?: $item?->description,
                    self::MODE_MANUAL,
                    $item?->album?->title,
                    $item?->publication_approved_at?->toIso8601String() ?? $item?->created_at?->toIso8601String(),
                );
            }
        }

        $item = MediaItem::query()
            ->where('tipe', 'video')
            ->whereNotNull('video_url')
            ->whereNotNull('publication_approved_at')
            ->whereHas('album', fn ($query) => $query->where('status', 'publik'))
            ->with('album:id,title')
            ->latest('publication_approved_at')
            ->latest('id')
            ->first();

        if (! $item || ! ($videoId = $item->youtubeVideoId())) {
            return null;
        }

        return $this->payload(
            $videoId,
            (string) $item->video_url,
            Setting::get('beranda_video_title') ?: $item->title ?: $item->caption,
            Setting::get('beranda_video_caption') ?: $item->description,
            self::MODE_LATEST,
            $item->album?->title,
            $item->publication_approved_at?->toIso8601String() ?? $item->created_at?->toIso8601String(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        return [
            'mode' => Setting::get('beranda_video_mode', self::MODE_LATEST),
            'video_url' => Setting::get('beranda_video_url'),
            'title' => Setting::get('beranda_video_title'),
            'caption' => Setting::get('beranda_video_caption'),
        ];
    }

    /**
     * @return array{youtube_id: string, url: string, watch_url: string, embed_url: string, thumbnail_url: string, thumbnail_fallback_url: string, title: string, caption: ?string, source: string, album: ?string, upload_date: ?string}
     */
    private function payload(
        string $videoId,
        string $url,
        ?string $title,
        ?string $caption,
        string $source,
        ?string $album,
        ?string $uploadDate,
    ): array {
        return [
            'youtube_id' => $videoId,
            'url' => $url,
            'watch_url' => 'https://www.youtube.com/watch?v='.$videoId,
            'embed_url' => 'https://www.youtube-nocookie.com/embed/'.$videoId,
            'thumbnail_url' => 'https://i.ytimg.com/vi/'.$videoId.'/maxresdefault.jpg',
            'thumbnail_fallback_url' => 'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg',
            'title' => $title ?: 'Video Madrasah',
            'caption' => $caption,
            'source' => $source,
            'album' => $album,
            'upload_date' => $uploadDate,
        ];
    }
}
