<?php

namespace App\Services;

use App\Models\Content\Menu;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    /**
     * Retrieve an active menu as a lightweight plain object tree.
     * Only plain arrays are cached so Laravel 13's `serializable_classes => false`
     * never deserializes into __PHP_Incomplete_Class on database/file/redis stores.
     */
    public function getMenu(string $location): ?object
    {
        $cacheKey = 'menu_' . $location;

        try {
            $payload = Cache::get($cacheKey);
        } catch (\Throwable $e) {
            $payload = null;
        }

        // Self-heal missing or legacy serialized-model cache entries.
        if (!is_array($payload) || ($payload['v'] ?? null) !== 2) {
            $menu = Menu::active()
                ->byLocation($location)
                ->with(['items' => function ($query) {
                    $query->active()->orderBy('order');
                }, 'items.children' => function ($query) {
                    $query->active()->orderBy('order');
                }])
                ->first();

            $payload = [
                'v' => 2,
                'menu' => $menu ? [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'location' => $menu->location,
                    'items' => $menu->items->map(fn ($item) => $this->serializeItem($item))->values()->all(),
                ] : null,
            ];

            Cache::put($cacheKey, $payload, 3600);
        }

        if (empty($payload['menu']) || !is_array($payload['menu'])) {
            return null;
        }

        return (object) [
            'id' => $payload['menu']['id'] ?? null,
            'name' => $payload['menu']['name'] ?? '',
            'location' => $payload['menu']['location'] ?? $location,
            'items' => $this->hydrateItems((array) ($payload['menu']['items'] ?? [])),
        ];
    }

    protected function serializeItem($item): array
    {
        return [
            'id' => $item->id,
            'label' => (string) $item->label,
            'url' => (string) $item->url,
            'target' => (string) ($item->target ?: '_self'),
            'icon' => (string) ($item->icon ?? ''),
            'children' => $item->relationLoaded('children')
                ? $item->children->map(fn ($child) => $this->serializeItem($child))->values()->all()
                : [],
        ];
    }

    protected function hydrateItems(array $items): Collection
    {
        return collect($items)->map(function (array $row) {
            return (object) [
                'id' => $row['id'] ?? null,
                'label' => (string) ($row['label'] ?? ''),
                'url' => (string) ($row['url'] ?? '#'),
                'target' => (string) ($row['target'] ?? '_self'),
                'icon' => (string) ($row['icon'] ?? ''),
                'children' => $this->hydrateItems((array) ($row['children'] ?? [])),
            ];
        });
    }

    public function renderNav(string $location, string $class = '', string $linkClass = ''): string
    {
        $menu = $this->getMenu($location);
        if (!$menu || $menu->items->isEmpty()) {
            return '';
        }

        $html = '<ul class="' . e($class) . '">';
        foreach ($menu->items as $item) {
            $hasChildren = $item->children->count() > 0;
            $liClass = $hasChildren ? 'relative group' : '';
            $html .= '<li class="' . $liClass . '">';

            $safeUrl = $this->sanitizeUrl((string) $item->url);
            $safeIcon = $this->sanitizeIconClass((string) ($item->icon ?? ''));
            $icon = $safeIcon !== '' ? '<i class="' . e($safeIcon) . ' mr-1"></i>' : '';
            $target = $item->target === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';

            $html .= '<a href="' . e($safeUrl) . '" class="' . e($linkClass) . '"' . $target . '>' . $icon . e($item->label) . '</a>';

            if ($hasChildren) {
                $html .= '<ul class="absolute left-0 top-full mt-2 bg-white shadow-xl rounded-xl py-2 min-w-[200px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">';
                foreach ($item->children as $child) {
                    $childUrl = $this->sanitizeUrl((string) $child->url);
                    $childIconClass = $this->sanitizeIconClass((string) ($child->icon ?? ''));
                    $childIcon = $childIconClass !== '' ? '<i class="' . e($childIconClass) . ' mr-2"></i>' : '';
                    $childTarget = $child->target === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
                    $html .= '<li><a href="' . e($childUrl) . '" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-[var(--accent)] transition"' . $childTarget . '>' . $childIcon . e($child->label) . '</a></li>';
                }
                $html .= '</ul>';
            }

            $html .= '</li>';
        }
        $html .= '</ul>';

        return $html;
    }

    public function clearCache(): void
    {
        $locations = Menu::query()
            ->whereNotNull('location')
            ->distinct()
            ->pluck('location')
            ->merge(['header', 'footer', 'sidebar'])
            ->unique();

        foreach ($locations as $location) {
            Cache::forget('menu_' . $location);
        }
    }

    protected function sanitizeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '#';
        }

        $lower = strtolower($url);
        foreach (['javascript:', 'vbscript:', 'data:', 'file:'] as $blocked) {
            if (str_starts_with($lower, $blocked)) {
                return '#';
            }
        }

        if (preg_match('#^(https?:|mailto:|tel:|/|\#|\./|\.\./)#i', $url) || !preg_match('#^[a-z][a-z0-9+.-]*:#i', $url)) {
            return $url;
        }

        return '#';
    }

    protected function sanitizeIconClass(string $icon): string
    {
        return trim((string) preg_replace('/[^a-zA-Z0-9\-\s_]/', '', $icon));
    }
}
