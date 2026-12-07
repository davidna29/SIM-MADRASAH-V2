<?php

namespace Tests\Feature;

use App\Models\SchoolAchievement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPrestasiTest extends TestCase
{
    use RefreshDatabase;

    protected function achievement(array $overrides = []): SchoolAchievement
    {
        return SchoolAchievement::create(array_merge([
            'year' => 2024,
            'activity' => 'Olimpiade IPA',
            'participant_name' => 'Siswa Contoh',
            'participant_type' => 'siswa',
            'category' => 'akademik',
            'level' => 'nasional',
            'level_raw' => 'Nasional',
            'rank' => 'Medali Emas',
            'rank_group' => 'medali',
            'organizer' => 'KTON',
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 1,
        ], $overrides));
    }

    public function test_page_lists_only_published_and_shows_featured(): void
    {
        $this->achievement(['activity' => 'Olimpiade IPA', 'participant_name' => 'Fatimah']);
        $this->achievement(['year' => 2023, 'activity' => 'Tartil', 'participant_name' => 'Aqila', 'is_featured' => false, 'rank' => 'Juara I', 'rank_group' => 'juara_1']);
        $this->achievement(['year' => 2022, 'activity' => 'Prestasi Draf', 'participant_name' => 'Tidak Tampil', 'is_published' => false]);

        $this->get(route('publik.prestasi'))
            ->assertOk()
            ->assertSee('Prestasi Madrasah')
            ->assertSee('Prestasi Sorotan')
            ->assertSee('Fatimah')
            ->assertSee('Aqila')
            ->assertDontSee('Tidak Tampil')
            ->assertSee('"@type":"CollectionPage"', false);
    }

    public function test_filters_by_year_and_category(): void
    {
        $this->achievement(['year' => 2024, 'activity' => 'Olimpiade IPA', 'participant_name' => 'Fatimah']);
        $this->achievement(['year' => 2023, 'activity' => 'Tartil', 'participant_name' => 'Aqila', 'category' => 'keagamaan', 'level' => 'provinsi']);

        $this->get(route('publik.prestasi', ['tahun' => 2023]))
            ->assertOk()
            ->assertSee('Aqila')
            ->assertDontSee('Fatimah');

        $this->get(route('publik.prestasi', ['kategori' => 'akademik']))
            ->assertOk()
            ->assertSee('Fatimah')
            ->assertDontSee('Aqila');
    }

    public function test_sitemap_contains_prestasi_page(): void
    {
        $this->get(route('publik.sitemap'))
            ->assertOk()
            ->assertSee(route('publik.prestasi'), false);
    }
}
