<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // $menus = Menu::active()
        //     ->rootMenus()
        //     ->with(['children' => function ($query) {
        //         $query->active()->orderBy('order');
        //     }])
        //     ->get();

        $menus =Menu::all();  
        return response()->json($menus,200);
    }

    public function tree()
    {
        $menus = Menu::active()
            ->rootMenus()
            ->with('children')
            ->get()
            ->map(function ($menu) {
                return $this->buildTree($menu);
            });

        return response()->json($menus);
    }

    private function buildTree($menu)
    {
        return [
            'id' => $menu->id,
            'title' => $menu->title,
            'url' => $menu->url,
            'icon' => $menu->icon,
            'children' => $menu->children->map(function ($child) {
                return $this->buildTree($child);
            })
        ];
    }
}
?>