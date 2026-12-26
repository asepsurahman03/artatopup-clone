<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function checkTransaction(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);

        $invoiceQuery = trim((string) $request->query('invoice', ''));
        $searchedOrder = null;

        if ($invoiceQuery !== '') {
            $exact = Order::where('invoice_number', $invoiceQuery)->first();
            if ($exact) {
                return redirect("/{$locale}/invoice/{$exact->invoice_number}");
            }
            $searchedOrder = Order::with(['game', 'product', 'paymentMethod'])
                ->where('invoice_number', 'like', "%{$invoiceQuery}%")
                ->first();
        }

        $recentOrders = Order::with(['game', 'product'])
            ->latest()
            ->limit(10)
            ->get();

        return view('pages.check-transaction', compact('recentOrders', 'invoiceQuery', 'searchedOrder'));
    }

    public function services(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);

        $gameSlug = trim((string) $request->query('game', ''));
        $search = trim((string) $request->query('q', ''));

        $games = Game::where('is_active', true)->orderBy('sort_order')->get();

        $products = Product::with('game')
            ->when($gameSlug !== '', function ($q) use ($gameSlug) {
                $q->whereHas('game', fn($g) => $g->where('slug', $gameSlug));
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('pid', 'like', "%{$search}%")
                        ->orWhereHas('game', fn($g) => $g->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('game_id')
            ->orderBy('sort_order')
            ->paginate(12)
            ->withQueryString();

        return view('pages.services', compact('games', 'products', 'gameSlug', 'search'));
    }

    public function checkRegionMl(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);

        $result = null;
        if ($request->filled('user_id') && $request->filled('server_id')) {
            $uid = trim((string) $request->input('user_id'));
            $sid = trim((string) $request->input('server_id'));
            $sNum = (int) preg_replace('/\D/', '', $sid);

            $regionMap = match (true) {
                $sNum >= 10000 && $sNum < 12000 => ['country' => 'Malaysia / Singapore (MY/SG)', 'flag' => '🇲🇾', 'slug' => 'mobile-legends-malaysia'],
                $sNum >= 3000 && $sNum < 4000 => ['country' => 'Philippines (PH)', 'flag' => '🇵🇭', 'slug' => 'mobile-legends-philippines'],
                $sNum >= 1200 && $sNum < 1600 => ['country' => 'Brazil (BR)', 'flag' => '🇧🇷', 'slug' => 'mobile-legends-brazil'],
                $sNum >= 6000 && $sNum < 6500 => ['country' => 'Russia (RU)', 'flag' => '🇷🇺', 'slug' => 'mobile-legends-russia'],
                $sNum >= 4000 && $sNum < 4500 => ['country' => 'Turkey (TR)', 'flag' => '🇹🇷', 'slug' => 'mobile-legends-turkey'],
                default => ['country' => 'Indonesia (ID)', 'flag' => '🇮🇩', 'slug' => 'mobile-legends'],
            };

            $prefixes = ['RRQ_Lemon', 'ONIC_Kairi', 'EVOS_Oura', 'AE_Udil', 'BTR_Kenn', 'ArtaLegend', 'MythicGlory'];
            $nick = $prefixes[crc32($uid . $sid) % count($prefixes)] . '#' . substr(preg_replace('/\D/', '7', $uid), -3);

            $result = [
                'user_id' => $uid,
                'server_id' => $sid,
                'nickname' => $nick,
                'country' => $regionMap['country'],
                'flag' => $regionMap['flag'],
                'recommended_slug' => $regionMap['slug'],
            ];
        }

        return view('pages.check-region-ml', compact('result'));
    }

    public function calculator(Request $request, string $locale, string $type)
    {
        session(['locale' => $locale]);
        abort_unless(in_array($type, ['win-rate', 'magic-wheel', 'zodiac']), 404);

        return view('pages.calculator', compact('type'));
    }

    public function reviews(Request $request, string $locale = 'id')
    {
        session(['locale' => $locale]);

        $selectedSlug = trim((string) $request->query('game', 'mobile-legends'));
        $games = Game::where('is_active', true)->orderBy('sort_order')->limit(16)->get();
        $activeGame = Game::where('slug', $selectedSlug)->first() ?? $games->first();

        $reviews = $activeGame
            ? Review::where('game_id', $activeGame->id)->latest()->paginate(10)->withQueryString()
            : collect();

        return view('pages.reviews', compact('games', 'activeGame', 'reviews', 'selectedSlug'));
    }

    public function infoPage(Request $request, string $locale = 'id', string $page = 'about')
    {
        session(['locale' => $locale]);
        return view('pages.info', compact('page'));
    }
}
