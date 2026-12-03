<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\Content\Menu;
use App\Models\Content\MenuItem;
use App\Services\MenuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->middleware('admin');
        $this->menuService = $menuService;
    }

    public function index()
    {
        $menus = Menu::with('items.children')->orderBy('name')->get();
        return view('admin.content.menus.index', compact('menus'));
    }

    public function create()
    {
        $routes = $this->getAvailableRoutes();
        return view('admin.content.menus.create', compact('routes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        Menu::create($data);

        $this->menuService->clearCache();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu created successfully.');
    }

    public function edit(Menu $menu)
    {
        $menu->load('allItems.children');
        $routes = $this->getAvailableRoutes();
        return view('admin.content.menus.edit', compact('menu', 'routes'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        $menu->update($data);

        // Handle menu items
        if ($request->has('items')) {
            $this->syncMenuItems($menu, $request->items);
        }

        $this->menuService->clearCache();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        $this->menuService->clearCache();
        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu deleted successfully.');
    }

    protected function syncMenuItems(Menu $menu, array $items, $parentId = null)
    {
        $existingIds = [];
        $order = 0;

        foreach ($items as $itemData) {
            $order++;

            if (isset($itemData['id']) && $itemData['id'] > 0) {
                $item = MenuItem::find($itemData['id']);
                if ($item) {
                    $item->update([
                        'parent_id' => $parentId,
                        'label' => $itemData['label'],
                        'url' => $itemData['url'] ?? null,
                        'route' => $itemData['route'] ?? null,
                        'route_params' => !empty($itemData['route_params']) ? json_decode($itemData['route_params'], true) : null,
                        'icon' => $itemData['icon'] ?? null,
                        'target' => $itemData['target'] ?? '_self',
                        'order' => $order,
                        'is_active' => isset($itemData['is_active']),
                    ]);
                    $existingIds[] = $item->id;
                }
            } else {
                $item = $menu->allItems()->create([
                    'parent_id' => $parentId,
                    'label' => $itemData['label'],
                    'url' => $itemData['url'] ?? null,
                    'route' => $itemData['route'] ?? null,
                    'route_params' => !empty($itemData['route_params']) ? json_decode($itemData['route_params'], true) : null,
                    'icon' => $itemData['icon'] ?? null,
                    'target' => $itemData['target'] ?? '_self',
                    'order' => $order,
                    'is_active' => isset($itemData['is_active']),
                ]);
                $existingIds[] = $item->id;
            }

            // Handle children recursively
            if (isset($itemData['children']) && is_array($itemData['children'])) {
                $this->syncMenuItems($menu, $itemData['children'], $item->id);
            }
        }

        // Remove items that are no longer in the list
        if ($parentId === null) {
            $menu->allItems()->whereNull('parent_id')
                ->whereNotIn('id', $existingIds)
                ->each(function ($item) {
                    $item->children()->each(function ($child) {
                        $child->delete();
                    });
                    $item->delete();
                });
        }
    }

    protected function getAvailableRoutes()
    {
        return [
            'home' => 'Home',
            'packages.index' => 'Packages',
            'hotels.index' => 'Hotels',
            'transports.index' => 'Transports',
            'rentals.index' => 'Rentals',
            'guides.index' => 'Guides',
            'blog.index' => 'Blog',
            'faqs.index' => 'FAQs',
            'photos.index' => 'Photo Gallery',
            'contact.index' => 'Contact',
            'booking.checkout' => 'Booking Checkout',
            'booking.status' => 'Booking Status',
            'calculator.index' => 'Travel Calculator',
        ];
    }
}
