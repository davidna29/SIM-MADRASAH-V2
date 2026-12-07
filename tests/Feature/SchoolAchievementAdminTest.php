<?php

namespace Tests\Feature;

use App\Models\SchoolAchievement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolAchievementAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'year' => 2024,
            'activity' => 'Lomba Tartil',
            'participant_name' => 'Siswa Admin',
            'participant_type' => 'siswa',
            'category' => 'keagamaan',
            'level' => 'kota',
            'level_raw' => 'Kota Palangka Raya',
            'rank' => 'Juara I',
            'rank_group' => 'juara_1',
            'organizer' => 'MTQ Kota',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_wakamad_kesiswaan_can_manage_archive(): void
    {
        $user = User::factory()->create(['role' => 'wakamad_kesiswaan']);

        $this->actingAs($user)->get(route('arsip-prestasi.index'))->assertOk();
        $this->actingAs($user)->get(route('arsip-prestasi.create'))->assertOk();

        $this->actingAs($user)->post(route('arsip-prestasi.store'), $this->payload())->assertRedirect(route('arsip-prestasi.index'));
        $achievement = SchoolAchievement::firstOrFail();
        $this->assertSame('Lomba Tartil', $achievement->activity);
        $this->actingAs($user)->get(route('arsip-prestasi.edit', $achievement))->assertOk();

        $this->actingAs($user)->put(route('arsip-prestasi.update', $achievement), $this->payload(['activity' => 'Lomba Tahfidz']))->assertRedirect();
        $this->assertSame('Lomba Tahfidz', $achievement->fresh()->activity);

        $this->actingAs($user)->delete(route('arsip-prestasi.destroy', $achievement))->assertRedirect();
        $this->assertDatabaseMissing('school_achievements', ['id' => $achievement->id]);
    }

    public function test_guru_cannot_manage_archive(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'guru']))
            ->get(route('arsip-prestasi.index'))
            ->assertForbidden();
    }
}
