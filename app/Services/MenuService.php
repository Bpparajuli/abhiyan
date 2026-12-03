<?php

namespace App\Services;

use App\Models\Content\Menu;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    public function getMenu($location)
    {
        return Cache::remember('menu_' . $location, 3600, function () use ($location) {
            return Menu::active()
                ->byLocation($location)
                ->with(['items' => function ($query) {
                    $query->active()->orderBy('order');
                }, 'items.children' => function ($query) {
                    $query->active()->orderBy('order');
                }])
                ->first();
        });
    }

    public function renderNav($location, $class = '', $linkClass = '')
    {
        $menu = $this->getMenu($location);
        if (!$menu || $menu->items->isEmpty()) {
            return '';
        }

        $html = '<ul class="' . $class . '">';
        foreach ($menu->items as $item) {
            $hasChildren = $item->children->count() > 0;
            $liClass = $hasChildren ? 'relative group' : '';
            $html .= '<li class="' . $liClass . '">';
            
            $icon = $item->icon ? '<i class="' . $item->icon . ' mr-1"></i>' : '';
            $target = $item->target === '_blank' ? ' target="_blank"' : '';
            
            $html .= '<a href="' . $item->url . '" class="' . $linkClass . '"' . $target . '>' . $icon . e($item->label) . '</a>';

            if ($hasChildren) {
                $html .= '<ul class="absolute left-0 top-full mt-2 bg-white shadow-xl rounded-xl py-2 min-w-[200px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">';
                foreach ($item->children as $child) {
                    $childIcon = $child->icon ? '<i class="' . $child->icon . ' mr-2"></i>' : '';
                    $childTarget = $child->target === '_blank' ? ' target="_blank"' : '';
                    $html .= '<li><a href="' . $child->url . '" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-[var(--accent)] transition"' . $childTarget . '>' . $childIcon . e($child->label) . '</a></li>';
                }
                $html .= '</ul>';
            }

            $html .= '</li>';
        }
        $html .= '</ul>';

        return $html;
    }

    public function clearCache()
    {
        $locations = ['header', 'footer', 'sidebar'];
        foreach ($locations as $location) {
            Cache::forget('menu_' . $location);
        }
    }
}
