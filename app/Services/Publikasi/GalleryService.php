<?php

namespace App\Services\Publikasi;

use App\Models\MediaAlbum;
use App\Models\MediaItem;
use App\Support\Images\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class GalleryService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $cover, int $userId): MediaAlbum
    {
        return MediaAlbum::create([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug((string) ($data['slug'] ?? $data['title'])),
            'kategori' => $data['kategori'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'privat',
            'cover_image' => $cover ? $this->storePhoto($cover) : null,
            'created_by' => $userId,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(MediaAlbum $album, array $data, ?UploadedFile $cover = null): MediaAlbum
    {
        $coverPath = $album->cover_image;

        if ($cover) {
            if ($coverPath && ! $album->items()->where('file_path', $coverPath)->exists()) {
                Storage::disk('public')->delete($coverPath);
            }

            $coverPath = $this->storePhoto($cover);
        }

        $album->update([
            'title' => $data['title'],
            'kategori' => $data['kategori'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? $album->status,
            'cover_image' => $coverPath,
        ]);

        return $album;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function addItem(MediaAlbum $album, array $data, ?UploadedFile $file): MediaItem
    {
        return $album->items()->create([
            'tipe' => $data['tipe'],
            'title' => $data['title'],
            'description' => $data['deskripsi'] ?? null,
            'file_path' => $file ? $this->storePhoto($file) : null,
            'video_url' => $data['video_url'] ?? null,
            'caption' => $data['title'],
            'sort_order' => (int) $album->items()->max('sort_order') + 1,
            'publication_approved_at' => null,
            'publication_approved_by' => null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateItem(MediaItem $item, array $data): MediaItem
    {
        $payload = ['title' => $data['title']];

        if (array_key_exists('deskripsi', $data)) {
            $payload['description'] = $data['deskripsi'];
        }

        if (array_key_exists('sort_order', $data)) {
            $payload['sort_order'] = (int) $data['sort_order'];
        }

        $item->update($payload);

        return $item;
    }

    /**
     * Simpan foto galeri lalu koreksi orientasi berdasarkan EXIF.
     */
    public function storePhoto(UploadedFile $file): string
    {
        $path = $file->store('galeri', 'public');
        ImageOptimizer::autoOrient(Storage::disk('public')->path($path));

        return $path;
    }

    /**
     * Putar foto ke berkas baru agar URL ikut berubah (cache-busting).
     */
    public function rotatePhoto(MediaItem $item, string $direction): MediaItem
    {
        if ($item->tipe !== 'foto' || ! $item->file_path) {
            throw new RuntimeException('Item ini bukan foto.');
        }

        $degrees = match ($direction) {
            'kiri' => 90,
            'kanan' => -90,
            '180' => 180,
            default => throw new InvalidArgumentException('Arah putar tidak valid.'),
        };

        $disk = Storage::disk('public');
        $oldPath = $item->file_path;
        $extension = strtolower(pathinfo($oldPath, PATHINFO_EXTENSION)) ?: 'jpg';
        $newPath = 'galeri/'.Str::uuid().'.'.$extension;

        ImageOptimizer::rotateCopy($disk->path($oldPath), $disk->path($newPath), $degrees);

        $item->update(['file_path' => $newPath]);

        if ($item->album && $item->album->cover_image === $oldPath) {
            $item->album->update(['cover_image' => $newPath]);
        }

        $disk->delete($oldPath);

        return $item;
    }

    public function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $base = $base !== '' ? $base : 'album';
        $candidate = $base;
        $suffix = 2;

        while (MediaAlbum::query()
            ->where('slug', $candidate)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }
}
