<?php

namespace Tests\Feature\Api;

use App\Models\SchoolAchievement;

class SchoolAchievementApiTest extends ApiTestCase
{
    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'year' => 2024,
            'activity' => 'Olimpiade IPA',
            'participant_name' => 'Siswa API',
            'participant_type' => 'siswa',
            'category' => 'akademik',
            'level' => 'nasional',
            'level_raw' => 'Nasional',
            'rank' => 'Medali Emas',
            'organizer' => 'KTON',
            'is_featured' => true,
            'is_published' => true,
        ], $overrides);
    }

    public function test_hermes_can_list_and_filter_achievements(): void
    {
        SchoolAchievement::create([...$this->payload(), 'rank_group' => 'medali']);
        SchoolAchievement::create([...$this->payload([
            'year' => 2023, 'activity' => 'Tartil', 'category' => 'keagamaan', 'level' => 'provinsi', 'rank' => 'Juara I',
        ]), 'rank_group' => 'juara_1']);

        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['cms:write']);

        $this->withHeaders($this->authHeaders($token))
            ->getJson(route('api.v1.cms.prestasi.index', ['tahun' => 2024]))
            ->assertOk()
            ->assertJsonPath('data.0.activity', 'Olimpiade IPA')
            ->assertJsonPath('meta.pagination.total', 1);
    }

    public function test_hermes_can_create_update_delete_achievement(): void
    {
        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['cms:write']);

        $response = $this->withHeaders($this->idempotentHeaders('prestasi-create-1', $this->authHeaders($token)))
            ->postJson(route('api.v1.cms.prestasi.store'), $this->payload())
            ->assertCreated()
            ->assertJsonPath('data.activity', 'Olimpiade IPA')
            ->assertJsonPath('data.rank_group', 'medali');

        $id = $response->json('data.id');
        $this->assertDatabaseHas('activity_log', ['log_name' => 'api', 'description' => 'api_prestasi_arsip_ditambah']);

        $this->withHeaders($this->idempotentHeaders('prestasi-update-1', $this->authHeaders($token)))
            ->putJson(route('api.v1.cms.prestasi.update', $id), $this->payload(['activity' => 'Olimpiade Matematika']))
            ->assertOk()
            ->assertJsonPath('data.activity', 'Olimpiade Matematika');

        $this->withHeaders($this->idempotentHeaders('prestasi-delete-1', $this->authHeaders($token)))
            ->deleteJson(route('api.v1.cms.prestasi.destroy', $id))
            ->assertOk()
            ->assertJsonPath('data.deleted', true);

        $this->assertDatabaseMissing('school_achievements', ['id' => $id]);
    }

    public function test_bulk_endpoint_creates_and_updates_rows(): void
    {
        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['cms:write']);

        $items = [
            $this->payload(['year' => 2024, 'activity' => 'Olimpiade IPA', 'participant_name' => 'A']),
            $this->payload(['year' => 2024, 'activity' => 'Tartil', 'participant_name' => 'B', 'category' => 'keagamaan', 'rank' => 'Juara I']),
        ];

        $this->withHeaders($this->idempotentHeaders('prestasi-bulk-1', $this->authHeaders($token)))
            ->postJson(route('api.v1.cms.prestasi.bulk'), ['items' => $items])
            ->assertCreated()
            ->assertJsonPath('data.created', 2);

        $this->assertSame(2, SchoolAchievement::count());
        $this->assertSame('medali', SchoolAchievement::where('participant_name', 'A')->value('rank_group'));

        $this->withHeaders($this->idempotentHeaders('prestasi-bulk-2', $this->authHeaders($token)))
            ->postJson(route('api.v1.cms.prestasi.bulk'), ['items' => $items])
            ->assertOk()
            ->assertJsonPath('data.updated', 2);
    }

    public function test_validation_and_scope(): void
    {
        $editor = $this->apiUser('editor_berita');
        $token = $this->bearer($editor, ['cms:write']);

        $this->withHeaders($this->idempotentHeaders('prestasi-invalid-1', $this->authHeaders($token)))
            ->postJson(route('api.v1.cms.prestasi.store'), $this->payload(['category' => 'tidak-ada']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('category');

        $readOnly = $this->apiUser('editor_berita');
        $readToken = $this->bearer($readOnly, ['website:read']);

        $this->withHeaders($this->idempotentHeaders('prestasi-scope-1', $this->authHeaders($readToken)))
            ->postJson(route('api.v1.cms.prestasi.store'), $this->payload())
            ->assertForbidden();
    }
}
