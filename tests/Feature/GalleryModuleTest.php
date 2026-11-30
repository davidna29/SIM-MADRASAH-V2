<?php

namespace Tests\Feature;

use App\Models\MediaAlbum;
use App\Models\MediaItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $editor;

    protected User $guru;

    protected User $kepala;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->editor = User::factory()->create(['role' => 'editor_berita']);
        $this->guru = User::factory()->create(['role' => 'guru']);
        $this->kepala = User::factory()->create(['role' => 'kepala_madrasah']);
    }

    protected function albumPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Dokumentasi MPLS',
            'kategori' => 'Kegiatan',
            'description' => 'Momen MPLS.',
            'status' => 'publik',
        ], $overrides);
    }

    public function test_editor_can_create_album(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload())
            ->assertRedirect();

        $album = MediaAlbum::first();
        $this->assertSame('Dokumentasi MPLS', $album->title);
        $this->assertSame('dokumentasi-mpls', $album->slug);
        $this->assertNull($album->cover_image);
    }

    public function test_guru_cannot_manage_gallery(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::first();

        $this->actingAs($this->guru)->get(route('cms.galeri.index'))->assertForbidden();
        $this->actingAs($this->guru)->put(route('cms.galeri.update', $album), $this->albumPayload(['title' => 'Bajak']))->assertForbidden();
    }

    public function test_kepala_can_view_gallery(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());

        $this->actingAs($this->kepala)->get(route('cms.galeri.index'))->assertOk();
    }

    public function test_multi_upload_photos(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::first();

        $photos = [
            UploadedFile::fake()->image('a.jpg'),
            UploadedFile::fake()->image('b.png'),
        ];

        $this->actingAs($this->editor)->post(route('cms.galeri.foto', $album), [
            'photos' => $photos,
            'caption' => 'Sesi pengenalan',
            'publication_approval' => '1',
        ])->assertSessionHasNoErrors();

        $album->refresh();
        $this->assertSame(2, $album->items()->count());
        $this->assertSame('foto', $album->items()->first()->tipe);
        // Cover otomatis dari foto pertama
        $this->assertNotNull($album->cover_image);
        Storage::disk('public')->assertExists($album->items()->first()->file_path);
    }

    public function test_uploaded_photo_is_auto_oriented_from_exif(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::firstOrFail();

        $photo = new UploadedFile(
            base_path('tests/Fixtures/exif-orientation-6.jpg'),
            'exif.jpg',
            'image/jpeg',
            null,
            true,
        );

        $this->actingAs($this->editor)->post(route('cms.galeri.foto', $album), [
            'photos' => [$photo],
            'publication_approval' => '1',
        ])->assertSessionHasNoErrors();

        $item = $album->items()->firstOrFail();
        $size = getimagesize(Storage::disk('public')->path($item->file_path));

        $this->assertSame([40, 80], array_slice($size, 0, 2));
    }

    public function test_editor_can_rotate_photo(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::firstOrFail();

        $this->actingAs($this->editor)->post(route('cms.galeri.foto', $album), [
            'photos' => [UploadedFile::fake()->image('landscape.jpg', 80, 40)],
            'publication_approval' => '1',
        ])->assertSessionHasNoErrors();

        $item = $album->items()->firstOrFail();
        $oldPath = $item->file_path;
        $this->assertSame([80, 40], array_slice(getimagesize(Storage::disk('public')->path($oldPath)), 0, 2));

        $this->actingAs($this->editor)
            ->post(route('cms.galeri.item.rotate', [$album, $item]), ['arah' => 'kanan'])
            ->assertRedirect();

        $item->refresh();
        $album->refresh();

        $this->assertNotSame($oldPath, $item->file_path);
        Storage::disk('public')->assertMissing($oldPath);
        $this->assertSame([40, 80], array_slice(getimagesize(Storage::disk('public')->path($item->file_path)), 0, 2));
        $this->assertSame($item->file_path, $album->cover_image);
    }

    public function test_rotate_photo_requires_permission_and_valid_direction(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::firstOrFail();
        $item = MediaItem::create([
            'album_id' => $album->id,
            'tipe' => 'foto',
            'file_path' => 'galeri/rotate.jpg',
            'caption' => 'Foto',
        ]);

        $this->actingAs($this->guru)
            ->post(route('cms.galeri.item.rotate', [$album, $item]), ['arah' => 'kanan'])
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->post(route('cms.galeri.item.rotate', [$album, $item]), ['arah' => 'miring'])
            ->assertSessionHasErrors('arah');
    }

    public function test_public_gallery_photo_opens_in_lightbox(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::firstOrFail();

        $this->actingAs($this->editor)->post(route('cms.galeri.foto', $album), [
            'photos' => [UploadedFile::fake()->image('foto.jpg', 80, 40)],
            'caption' => 'Foto Kegiatan',
            'publication_approval' => '1',
        ])->assertSessionHasNoErrors();

        $this->get(route('publik.galeri.show', $album))
            ->assertOk()
            ->assertSee('aria-label="Perbesar foto: Foto Kegiatan"', false)
            ->assertSee('role="dialog"', false)
            ->assertSee('object-contain', false);
    }

    public function test_public_media_upload_requires_publication_permission_confirmation(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::first();

        $this->actingAs($this->editor)->post(route('cms.galeri.foto', $album), [
            'photos' => [UploadedFile::fake()->image('siswa.jpg')],
        ])->assertSessionHasErrors('publication_approval');

        $this->assertSame(0, $album->items()->count());
    }

    public function test_existing_media_needs_editor_confirmation_before_public_display(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::firstOrFail();
        $item = MediaItem::create([
            'album_id' => $album->id,
            'tipe' => 'foto',
            'file_path' => 'galeri/arsip.jpg',
            'caption' => 'Foto yang menunggu konfirmasi',
        ]);

        $this->get(route('publik.galeri.show', $album))->assertOk()->assertDontSee($item->caption);

        $this->actingAs($this->editor)->post(route('cms.galeri.item.approve', [$album, $item]))->assertRedirect();
        $this->assertNotNull($item->fresh()->publication_approved_at);

        $this->get(route('publik.galeri.show', $album))->assertOk()->assertSee($item->caption);
    }

    public function test_invalid_photo_type_is_rejected(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::first();

        $this->actingAs($this->editor)->post(route('cms.galeri.foto', $album), [
            'photos' => [UploadedFile::fake()->create('catatan.pdf', 100, 'application/pdf')],
            'publication_approval' => '1',
        ])->assertSessionHasErrors('photos.0');

        $this->assertSame(0, $album->items()->count());
    }

    public function test_add_video_url(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::first();

        $this->actingAs($this->editor)->post(route('cms.galeri.video', $album), [
            'video_url' => 'https://www.youtube.com/watch?v=abc12345678',
            'caption' => 'Video MPLS',
            'publication_approval' => '1',
        ])->assertSessionHasNoErrors();

        $item = $album->items()->first();
        $this->assertSame('video', $item->tipe);
        $this->assertSame('https://www.youtube.com/watch?v=abc12345678', $item->video_url);
    }

    public function test_public_shows_only_public_albums(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload([
            'title' => 'Arsip Internal',
            'status' => 'privat',
        ]));

        $response = $this->get(route('publik.galeri.index'));
        $response->assertOk();
        $response->assertSee('Dokumentasi MPLS');
        $response->assertDontSee('Arsip Internal');

        $privat = MediaAlbum::where('status', 'privat')->first();
        $this->get(route('publik.galeri.show', $privat))->assertNotFound();
    }

    public function test_set_cover_and_delete_item(): void
    {
        $this->actingAs($this->editor)->post(route('cms.galeri.store'), $this->albumPayload());
        $album = MediaAlbum::first();

        $this->actingAs($this->editor)->post(route('cms.galeri.foto', $album), [
            'photos' => [UploadedFile::fake()->image('x.jpg')],
            'publication_approval' => '1',
        ]);
        $item = $album->items()->first();

        // Set cover dari foto lain tidak mungkin di sini (satu item) — hapus saja
        $this->actingAs($this->editor)->delete(route('cms.galeri.item.destroy', [$album, $item]))->assertRedirect();

        $this->assertDatabaseCount('media_items', 0);

        $album->refresh();
        $this->assertNull($album->cover_image);
    }
}
