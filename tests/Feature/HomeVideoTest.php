<?php

namespace Tests\Feature;

use App\Models\MediaAlbum;
use App\Models\MediaItem;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeVideoTest extends TestCase
{
    use RefreshDatabase;

    protected function video(string $caption, string $url, bool $approved = true): MediaItem
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $album = MediaAlbum::firstOrCreate(
            ['slug' => 'galeri-video-misnu'],
            ['title' => 'Galeri Video MISNU', 'status' => 'publik', 'created_by' => $admin->id]
        );

        return MediaItem::create([
            'album_id' => $album->id,
            'tipe' => 'video',
            'video_url' => $url,
            'title' => $caption,
            'caption' => $caption,
            'publication_approved_at' => $approved ? now() : null,
        ]);
    }

    public function test_homepage_shows_click_to_play_video_and_video_object_schema(): void
    {
        $this->video('Video Profil Madrasah', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ');

        $this->get(route('publik.beranda'))
            ->assertOk()
            ->assertSee('Video Madrasah')
            ->assertSee('Video Profil Madrasah')
            ->assertSee('https://i.ytimg.com/vi/dQw4w9WgXcQ/maxresdefault.jpg', false)
            ->assertSee('x-data="{ playing: false }"', false)
            ->assertDontSee('<iframe src="https://www.youtube-nocookie.com', false)
            ->assertSee('"@type":"VideoObject"', false)
            ->assertSee('"embedUrl":"https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ"', false);
    }

    public function test_manual_setting_wins_and_uses_custom_title_caption(): void
    {
        $this->video('Video Lama', 'https://youtu.be/aaaaaaaaaaa');

        Setting::set('beranda_video_mode', 'manual');
        Setting::set('beranda_video_url', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ');
        Setting::set('beranda_video_title', 'Judul Pilihan');
        Setting::set('beranda_video_caption', 'Caption pilihan.');

        $this->get(route('publik.beranda'))
            ->assertOk()
            ->assertSee('Judul Pilihan')
            ->assertSee('Caption pilihan.')
            ->assertSee('dQw4w9WgXcQ', false)
            ->assertDontSee('Video Lama');
    }

    public function test_invalid_manual_url_falls_back_to_latest_video(): void
    {
        $this->video('Video Terbaru', 'https://youtu.be/bbbbbbbbbbb');

        Setting::set('beranda_video_mode', 'manual');
        Setting::set('beranda_video_url', 'https://example.com/bukan-youtube');

        $this->get(route('publik.beranda'))
            ->assertOk()
            ->assertSee('Video Terbaru')
            ->assertDontSee('bukan-youtube');
    }

    public function test_section_is_hidden_when_no_public_video_exists(): void
    {
        $this->video('Belum Disetujui', 'https://youtu.be/ccccccccccc', false);

        $this->get(route('publik.beranda'))
            ->assertOk()
            ->assertDontSee('Video Madrasah')
            ->assertDontSee('VideoObject', false);
    }

    public function test_settings_page_shows_video_preview(): void
    {
        $this->video('Video Preview', 'https://youtu.be/ddddddddddd');

        $this->actingAs(User::factory()->create(['role' => 'super_admin']))
            ->get(route('pengaturan.index'))
            ->assertOk()
            ->assertSee('Video Beranda')
            ->assertSee('Video Preview')
            ->assertSee('maxresdefault.jpg', false);
    }
}
