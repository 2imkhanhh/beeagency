<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function index(): Response
    {
        $settings = SiteSetting::query()->orderBy('sort_order')->get()->map(function (SiteSetting $setting): array {
            $value = $setting->value;
            if ($setting->type === 'json' && is_string($value)) {
                $value = json_decode($value, true) ?? [];
            }

            return [
                'id' => $setting->id,
                'group' => $setting->group,
                'key' => $setting->key,
                'label' => $setting->label,
                'value' => $value,
                'type' => $setting->type,
            ];
        });

        return Inertia::render('Admin/Settings/Index', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request, SiteContentService $siteContent): RedirectResponse
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
        ]);

        foreach ($data['settings'] as $key => $value) {
            $setting = SiteSetting::query()->where('key', $key)->first();
            if (! $setting) {
                continue;
            }

            if ($setting->type === 'json') {
                $stored = json_encode($value, JSON_UNESCAPED_UNICODE);
            } else {
                $stored = is_scalar($value) || is_null($value) ? (string) ($value ?? '') : '';
            }

            $setting->update(['value' => $stored]);
        }

        $siteContent->clearCache();

        return back()->with('success', 'Đã lưu cấu hình chung website.');
    }
}

