<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KehidupanPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_kehidupan_page_renders_all_sections(): void
    {
        $this->get(route('publik.kehidupan'))
            ->assertOk()
            ->assertSee('Kehidupan Madrasah')
            ->assertSee('Kurikulum Berbasis Cinta')
            ->assertSee('Program Unggulan')
            ->assertSee('Tata Tertib Ringkas')
            ->assertSee('06.30 WIB')
            ->assertSee('Tahfidz Al-Qur’an')
            ->assertSee('Beasiswa')
            ->assertSee('Komite')
            ->assertSee('95');
    }

    public function test_sitemap_contains_kehidupan_page(): void
    {
        $this->get(route('publik.sitemap'))
            ->assertOk()
            ->assertSee(route('publik.kehidupan'), false);
    }
}
