<?php

namespace App\Services;

use App\Models\PageContent;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteContentService
{
    public const CACHE_SETTINGS_KEY = 'cms.site_settings';
    public const CACHE_CONSULT_SERVICES_KEY = 'cms.consult_services';
    public const CACHE_PAGES_PREFIX = 'cms.page.';

    /**
     * Retrieve all site settings keyed by `key`.
     *
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        if (! Schema::hasTable('site_settings')) {
            return [];
        }

        return Cache::rememberForever(self::CACHE_SETTINGS_KEY, function (): array {
            return SiteSetting::query()
                ->orderBy('sort_order')
                ->get()
                ->mapWithKeys(function (SiteSetting $setting): array {
                    $value = $setting->value;
                    if ($setting->type === 'json' && is_string($value)) {
                        $decoded = json_decode($value, true);
                        $value = is_array($decoded) ? $decoded : [];
                    } elseif ($setting->type === 'boolean') {
                        $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                    }

                    return [$setting->key => $value];
                })
                ->all();
        });
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        $all = $this->settings();

        return $all[$key] ?? $default;
    }

    public function page(string $pageKey): ?PageContent
    {
        if (! Schema::hasTable('page_contents')) {
            return null;
        }

        return Cache::rememberForever(self::CACHE_PAGES_PREFIX . $pageKey, function () use ($pageKey): ?PageContent {
            return PageContent::query()->where('page_key', $pageKey)->first();
        });
    }

    /**
     * @return Collection<int, Service>
     */
    public function consultModalServices(): Collection
    {
        if (! Schema::hasTable('services')) {
            return collect();
        }

        return Cache::rememberForever(self::CACHE_CONSULT_SERVICES_KEY, function (): Collection {
            return Service::activeOrdered()
                ->where('show_in_consult_modal', true)
                ->get(['id', 'title', 'slug']);
        });
    }

    public function clearCache(?string $pageKey = null): void
    {
        Cache::forget(self::CACHE_SETTINGS_KEY);
        Cache::forget(self::CACHE_CONSULT_SERVICES_KEY);

        $keys = $pageKey
            ? [$pageKey]
            : ['home', 'about', 'projects', 'services', 'news', 'careers'];

        foreach ($keys as $key) {
            Cache::forget(self::CACHE_PAGES_PREFIX . $key);
        }
    }

    /**
     * Convert `[[highlighted]]` markers into safe HTML spans/marks.
     */
    public static function formatHighlightMarkup(?string $text, string $tag = 'mark', string $class = 'manifesto-highlight'): string
    {
        $escaped = e((string) $text);

        return (string) preg_replace(
            '/\[\[(.+?)\]\]/u',
            '<' . $tag . ' class="' . e($class) . '">$1</' . $tag . '>',
            $escaped
        );
    }

    /**
     * Normalize image path so both local storage paths and external URLs work seamlessly.
     */
    public static function resolveImageUrl(?string $path, string $fallback = ''): string
    {
        if (! $path) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return asset($path);
    }

    /**
     * Resolve a YouTube, Vimeo, or direct video URL into embed metadata.
     *
     * @return array{type: 'iframe'|'video', src: string}|null
     */
    public static function resolveVideoEmbed(?string $url): ?array
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return [
                'type' => 'iframe',
                'src' => 'https://www.youtube.com/embed/' . $m[1] . '?rel=0',
            ];
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $url, $m)) {
            return [
                'type' => 'iframe',
                'src' => 'https://player.vimeo.com/video/' . $m[1],
            ];
        }

        return [
            'type' => 'video',
            'src' => self::resolveImageUrl($url),
        ];
    }
}

