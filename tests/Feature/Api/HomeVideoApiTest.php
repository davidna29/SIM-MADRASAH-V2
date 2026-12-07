<?php

namespace Tests\Feature\Api;

use App\Models\MediaAlbum;
use App\Models\MediaItem;
use App\Models\Setting;
use App\Models\User;

class HomeVideoApiTest extends ApiTestCase
{
    protected function approvedVideo(string $caption = 'Video Publik'): MediaItem
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $album = MediaAlbum::create([
            'title' => 'Galeri Video MISNU', 'slug' => 'galeri-video-misnu', 'status' => 'publik', 'created_by' => $admin->id,
        ]);

        return MediaItem::create([
            'album_id' => $album->id,
            'tipe' => 'video',
            'video_url' => 'https://youtu.be/eeeeeeeeeee',
            'title' => $caption,
            'publication_approved_at' => now(),
        ]);
    }

    public function test_hermes_can_read_and_set_manual_home_video(): void
    {
        $this->approvedVideo();
        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['cms:write']);

        $this->withHeaders($this->authHeaders($token))
            ->getJson(route('api.v1.cms.beranda.video.show'))
            ->assertOk()
            ->assertJsonPath('data.settings.mode', 'latest')
            ->assertJsonPath('data.video.youtube_id', 'eeeeeeeeeee');

        $this->withHeaders($this->idempotentHeaders('home-video-manual-1', $this->authHeaders($token)))
            ->putJson(route('api.v1.cms.beranda.video.update'), [
                'mode' => 'manual',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'title' => 'Video Pilihan Hermes',
                'caption' => 'Ditetapkan lewat API.',
            ])
            ->assertOk()
            ->assertJsonPath('data.settings.mode', 'manual')
            ->assertJsonPath('data.video.youtube_id', 'dQw4w9WgXcQ')
            ->assertJsonPath('data.video.title', 'Video Pilihan Hermes');

        $this->assertSame('manual', Setting::get('beranda_video_mode'));
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', Setting::get('beranda_video_url'));
        $this->assertDatabaseHas('activity_log', ['log_name' => 'api', 'description' => 'api_beranda_video_diubah']);
    }

    public function test_hermes_can_switch_back_to_latest(): void
    {
        $this->approvedVideo();
        Setting::set('beranda_video_mode', 'manual');
        Setting::set('beranda_video_url', 'https://youtu.be/dQw4w9WgXcQ');

        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['cms:write']);

        $this->withHeaders($this->idempotentHeaders('home-video-latest-1', $this->authHeaders($token)))
            ->putJson(route('api.v1.cms.beranda.video.update'), ['mode' => 'latest'])
            ->assertOk()
            ->assertJsonPath('data.settings.mode', 'latest')
            ->assertJsonPath('data.video.youtube_id', 'eeeeeeeeeee');

        $this->assertNull(Setting::get('beranda_video_url'));
    }

    public function test_non_youtube_url_is_rejected(): void
    {
        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['cms:write']);

        $this->withHeaders($this->idempotentHeaders('home-video-invalid-1', $this->authHeaders($token)))
            ->putJson(route('api.v1.cms.beranda.video.update'), [
                'mode' => 'manual',
                'video_url' => 'https://www.facebook.com/watch/?v=123',
            ])
            ->assertStatus(422)
            ->assertJsonPath('code', 'VALIDATION_ERROR')
            ->assertJsonValidationErrors('video_url');
    }

    public function test_manual_mode_requires_video_url(): void
    {
        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['cms:write']);

        $this->withHeaders($this->idempotentHeaders('home-video-required-1', $this->authHeaders($token)))
            ->putJson(route('api.v1.cms.beranda.video.update'), ['mode' => 'manual'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('video_url');
    }

    public function test_cms_write_scope_is_required(): void
    {
        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['website:read']);

        $this->withHeaders($this->idempotentHeaders('home-video-scope-1', $this->authHeaders($token)))
            ->putJson(route('api.v1.cms.beranda.video.update'), ['mode' => 'latest'])
            ->assertForbidden();
    }
}
