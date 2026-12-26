<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Slider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);

        $sliders = Slider::where('is_active', true)->orderBy('sort_order')->get();

        $popularGames = Game::where('is_active', true)
            ->where('is_popular', true)
            ->orderBy('popular_order')
            ->get();

        $newReleaseGames = Game::where('is_active', true)
            ->where('is_new_release', true)
            ->orderBy('new_release_order')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['games' => function ($q) {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->get();

        $flashSaleEnabled = SiteSetting::getValue('flash_sale_enabled', '0') === '1';
        $flashSaleEndsAt = SiteSetting::getValue('flash_sale_ends_at', now()->addHours(8)->toDateTimeString());
        $flashSaleItems = $flashSaleEnabled
            ? Product::with('game')->where('is_flash_sale', true)->where('is_active', true)->get()
            : collect();

        return view('home', compact(
            'sliders',
            'popularGames',
            'newReleaseGames',
            'categories',
            'flashSaleEnabled',
            'flashSaleEndsAt',
            'flashSaleItems'
        ));
    }

    public function allProducts(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->with('games')
            ->get();

        return view('pages.products', compact('categories'));
    }

    public function apiSearch(Request $request)
    {
        $q = trim((string) $request->input('search', ''));
        $games = Game::where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('sub_name', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('is_popular')
            ->orderBy('sort_order')
            ->limit(18)
            ->get(['name', 'sub_name', 'slug', 'thumbnail', 'app_icon']);

        return response()->json(['statusCode' => 200, 'data' => $games]);
    }
}
