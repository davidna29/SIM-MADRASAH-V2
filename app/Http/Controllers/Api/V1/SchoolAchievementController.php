<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\BulkSchoolAchievementRequest;
use App\Http\Requests\SchoolAchievementRequest;
use App\Models\SchoolAchievement;
use App\Support\Api\ApiAudit;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolAchievementController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tahun' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'kategori' => ['nullable', 'string', 'max:30'],
            'tingkat' => ['nullable', 'string', 'max:30'],
            'peserta' => ['nullable', 'string', 'max:20'],
            'featured' => ['nullable', 'boolean'],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $achievements = SchoolAchievement::query()
            ->when(isset($validated['tahun']), fn ($query) => $query->where('year', $validated['tahun']))
            ->when($validated['kategori'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when($validated['tingkat'] ?? null, fn ($query, $level) => $query->where('level', $level))
            ->when($validated['peserta'] ?? null, fn ($query, $type) => $query->where('participant_type', $type))
            ->when(array_key_exists('featured', $validated), fn ($query) => $query->where('is_featured', (bool) $validated['featured']))
            ->when($validated['q'] ?? null, function ($query, $term) {
                $like = '%'.$term.'%';
                $query->where(fn ($inner) => $inner
                    ->where('activity', 'like', $like)
                    ->orWhere('participant_name', 'like', $like)
                    ->orWhere('organizer', 'like', $like));
            })
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate((int) ($validated['per_page'] ?? 30));

        return ApiResponse::paginated(
            $achievements,
            $achievements->getCollection()->map(fn (SchoolAchievement $achievement) => $this->payload($achievement))->all(),
            ['filters' => $validated],
        );
    }

    public function store(SchoolAchievementRequest $request): JsonResponse
    {
        $achievement = $this->persist($request);

        ApiAudit::log($request, 'api_prestasi_arsip_ditambah', $achievement, [
            'year' => $achievement->year,
            'activity' => $achievement->activity,
        ]);

        return ApiResponse::success($this->payload($achievement), status: 201);
    }

    public function update(SchoolAchievementRequest $request, SchoolAchievement $achievement): JsonResponse
    {
        $this->apply($achievement, $request);
        $achievement->save();

        ApiAudit::log($request, 'api_prestasi_arsip_diubah', $achievement, [
            'year' => $achievement->year,
            'activity' => $achievement->activity,
        ]);

        return ApiResponse::success($this->payload($achievement->fresh()));
    }

    public function destroy(Request $request, SchoolAchievement $achievement): JsonResponse
    {
        $id = $achievement->id;
        $year = $achievement->year;

        $achievement->delete();

        ApiAudit::log($request, 'api_prestasi_arsip_dihapus', null, [
            'id' => $id,
            'year' => $year,
        ]);

        return ApiResponse::success(['id' => $id, 'deleted' => true]);
    }

    public function bulk(BulkSchoolAchievementRequest $request): JsonResponse
    {
        $created = 0;
        $updated = 0;
        $sortOrder = (int) SchoolAchievement::max('sort_order');

        DB::transaction(function () use ($request, &$created, &$updated, &$sortOrder) {
            foreach ($request->validated('items') as $item) {
                $achievement = SchoolAchievement::firstOrNew([
                    'year' => $item['year'],
                    'activity' => $item['activity'],
                    'participant_name' => $item['participant_name'] ?? null,
                    'rank' => $item['rank'] ?? null,
                    'level' => $item['level'],
                ]);

                $isNew = ! $achievement->exists;

                $achievement->fill([
                    ...$item,
                    'rank_group' => $item['rank_group'] ?? SchoolAchievement::inferRankGroup($item['rank'] ?? null),
                    'is_featured' => (bool) ($item['is_featured'] ?? false),
                    'is_published' => (bool) ($item['is_published'] ?? true),
                ]);

                if ($isNew) {
                    $achievement->sort_order = ++$sortOrder;
                }

                $achievement->save();
                $isNew ? $created++ : $updated++;
            }
        });

        ApiAudit::log($request, 'api_prestasi_arsip_bulk', null, [
            'created' => $created,
            'updated' => $updated,
        ]);

        return ApiResponse::success(
            ['created' => $created, 'updated' => $updated],
            status: $created > 0 ? 201 : 200,
        );
    }

    private function persist(SchoolAchievementRequest $request): SchoolAchievement
    {
        $achievement = new SchoolAchievement([
            'sort_order' => (int) SchoolAchievement::max('sort_order') + 1,
        ]);

        $this->apply($achievement, $request);
        $achievement->save();

        return $achievement;
    }

    private function apply(SchoolAchievement $achievement, SchoolAchievementRequest $request): void
    {
        $data = $request->validated();

        $achievement->fill([
            ...$data,
            'rank_group' => $data['rank_group'] ?? SchoolAchievement::inferRankGroup($data['rank'] ?? null),
            'is_featured' => $request->has('is_featured') ? $request->boolean('is_featured') : (bool) $achievement->is_featured,
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : ($achievement->exists ? (bool) $achievement->is_published : true),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(SchoolAchievement $achievement): array
    {
        return [
            'id' => $achievement->id,
            'year' => $achievement->year,
            'activity' => $achievement->activity,
            'participant_name' => $achievement->participant_name,
            'participant_type' => $achievement->participant_type,
            'participant_label' => $achievement->participantLabel(),
            'class_name' => $achievement->class_name,
            'category' => $achievement->category,
            'category_label' => $achievement->categoryLabel(),
            'level' => $achievement->level,
            'level_label' => $achievement->levelLabel(),
            'level_raw' => $achievement->level_raw,
            'rank' => $achievement->rank,
            'rank_group' => $achievement->rank_group,
            'organizer' => $achievement->organizer,
            'notes' => $achievement->notes,
            'is_featured' => $achievement->is_featured,
            'is_published' => $achievement->is_published,
            'sort_order' => $achievement->sort_order,
            'updated_at' => $achievement->updated_at?->toIso8601String(),
        ];
    }
}
