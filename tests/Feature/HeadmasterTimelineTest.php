<?php

namespace Tests\Feature;

use App\Models\Headmaster;
use App\Models\PublicPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeadmasterTimelineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        PublicPage::create([
            'slug' => 'sejarah',
            'title' => 'Sejarah Madrasah',
            'body' => 'Sejarah singkat madrasah.',
            'status' => PublicPage::PUBLISHED,
        ]);
    }

    public function test_timeline_shows_published_headmasters_and_current_badge(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('kepala-madrasah/1973-sutra.jpg', 'foto');

        Headmaster::create([
            'name' => 'H. Sutra Ali', 'period_start' => 1973, 'period_end' => 1976,
            'period_label' => '1973–1976', 'appointed_by' => 'yayasan_maarif',
            'photo_path' => 'kepala-madrasah/1973-sutra.jpg', 'is_current' => false,
            'is_published' => true, 'sort_order' => 1,
        ]);

        Headmaster::create([
            'name' => 'Erna, S.Ag.', 'period_start' => 2018, 'period_end' => null,
            'period_label' => '2018–sekarang', 'appointed_by' => 'yayasan_almaarif',
            'is_current' => true, 'is_published' => true, 'sort_order' => 2,
        ]);

        Headmaster::create([
            'name' => 'Tidak Tampil', 'period_start' => 1990, 'period_end' => 1991,
            'period_label' => '1990–1991', 'appointed_by' => 'yayasan_maarif',
            'is_published' => false, 'sort_order' => 3,
        ]);

        $this->get(route('publik.sejarah'))
            ->assertOk()
            ->assertSee('Kepala Madrasah dari Masa ke Masa')
            ->assertSee('H. Sutra Ali')
            ->assertSee('1973–1976')
            ->assertSee('Erna, S.Ag.')
            ->assertSee('Kepala Madrasah saat ini')
            ->assertDontSee('Tidak Tampil')
            ->assertSee('1973-sutra.jpg', false)
            ->assertSee('"@type":"ItemList"', false);
    }

    public function test_headmaster_can_be_managed_by_humas(): void
    {
        $user = User::factory()->create(['role' => 'wakamad_humas']);

        $this->actingAs($user)->get(route('cms.headmaster.index'))->assertOk();
        $this->actingAs($user)->get(route('cms.headmaster.create'))->assertOk();

        $this->actingAs($user)->post(route('cms.headmaster.store'), [
            'name' => 'Kepala Baru',
            'period_start' => 2024,
            'period_end' => null,
            'appointed_by' => 'yayasan_almaarif',
            'description' => 'Catatan.',
            'is_published' => '1',
        ])->assertRedirect(route('cms.headmaster.index'));

        $headmaster = Headmaster::firstOrFail();
        $this->assertTrue($headmaster->is_current);

        $this->actingAs($user)->put(route('cms.headmaster.update', $headmaster), [
            'name' => 'Kepala Diubah',
            'period_start' => 2024,
            'period_end' => 2026,
            'appointed_by' => 'yayasan_almaarif',
            'is_published' => '1',
        ])->assertRedirect();

        $this->assertSame('Kepala Diubah', $headmaster->fresh()->name);
        $this->assertFalse($headmaster->fresh()->is_current);

        $this->actingAs($user)->delete(route('cms.headmaster.destroy', $headmaster))->assertRedirect();
        $this->assertDatabaseMissing('headmasters', ['id' => $headmaster->id]);
    }

    public function test_guru_cannot_manage_headmasters(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'guru']))
            ->get(route('cms.headmaster.index'))
            ->assertForbidden();
    }
}
