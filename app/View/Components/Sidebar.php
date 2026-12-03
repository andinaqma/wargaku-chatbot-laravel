<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;

class Sidebar extends Component
{
    public $menus;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->menus = $this->createMenus();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sidebar');
    }

    public function createMenus()
    {
        $menus = DB::table('m_menus')
            ->whereNull('deleted_at')
            ->orderBy('parent_id')
            ->orderBy('order')
            ->get();

        $user = auth()->guard('web')->user();

        $menuTree = [];

        // Filter berdasarkan permission user
        $filteredMenus = $menus->filter(function ($menu) use ($user) {
            // Jika menu tidak membutuhkan permission atau user memiliki permission tsb
            return !$menu->permission || $user->can($menu->permission);
        });

        // Group by parent
        $grouped = $filteredMenus->groupBy('parent_id');

        // Recursive function to build nested menu
        $buildTree = function ($parentId) use (&$buildTree, $grouped) {
            $tree = [];

            if (!isset($grouped[$parentId])) {
                return [];
            }

            foreach ($grouped[$parentId] as $menu) {
                $item = [
                    'title' => $menu->title,
                    'icon'  => $menu->icon,
                    'href'  => $menu->href,
                ];

                $children = $buildTree($menu->id);

                if (!empty($children)) {
                    $item['sub_menu'] = $children;
                }

                $tree[] = $item;
            }

            return $tree;
        };

        $menuTree = $buildTree(null); // start from root (parent_id null)

        return $menuTree;
    }
}
