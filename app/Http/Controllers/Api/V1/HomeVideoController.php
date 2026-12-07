<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateHomeVideoRequest;
use App\Models\Setting;
use App\Services\Publikasi\HomeVideoService;
use App\Support\Api\ApiAudit;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class HomeVideoController extends Controller
{
    public function show(HomeVideoService $service): JsonResponse
    {
        return ApiResponse::success([
            'settings' => $service->settings(),
            'video' => $service->resolve(),
        ]);
    }

    public function update(UpdateHomeVideoRequest $request, HomeVideoService $service): JsonResponse
    {
        $validated = $request->validated();

        Setting::set('beranda_video_mode', $validated['mode']);
        Setting::set('beranda_video_url', $validated['mode'] === HomeVideoService::MODE_MANUAL ? ($validated['video_url'] ?? null) : null);
        Setting::set('beranda_video_title', $validated['title'] ?? null);
        Setting::set('beranda_video_caption', $validated['caption'] ?? null);

        ApiAudit::log($request, 'api_beranda_video_diubah', null, [
            'mode' => $validated['mode'],
            'video_url' => $validated['video_url'] ?? null,
        ]);

        return ApiResponse::success([
            'settings' => $service->settings(),
            'video' => $service->resolve(),
        ], warnings: $service->resolve() === null ? ['Belum ada video publik yang dapat ditampilkan.'] : []);
    }
}
