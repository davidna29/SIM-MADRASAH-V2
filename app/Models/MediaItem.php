<?php

namespace App\Models;

use App\Support\Media\YoutubeUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'album_id', 'tipe', 'title', 'description', 'file_path', 'video_url', 'caption', 'sort_order',
        'publication_approved_at', 'publication_approved_by',
    ];

    protected function casts(): array
    {
        return ['publication_approved_at' => 'datetime'];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(MediaAlbum::class, 'album_id');
    }

    public function youtubeVideoId(): ?string
    {
        return YoutubeUrl::videoId($this->video_url);
    }
}
