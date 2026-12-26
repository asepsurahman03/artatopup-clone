<?php

namespace App\Providers;

use App\Models\Game;
use App\Models\PaymentMethod;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $shared = null;

            if ($shared === null) {
                if (Schema::hasTable('site_settings')) {
                    $settings = SiteSetting::allKeyed();
                    $payments = PaymentMethod::orderBy('sort_order')->get();
                    $searchGames = Game::where('is_active', true)
                        ->orderByDesc('is_popular')
                        ->orderBy('popular_order')
                        ->orderBy('sort_order')
                        ->get(['id', 'name', 'sub_name', 'slug', 'thumbnail', 'app_icon']);
                } else {
                    $settings = [];
                    $payments = collect();
                    $searchGames = collect();
                }

                $shared = [
                    'siteSettings' => $settings,
                    'footerPayments' => $payments,
                    'globalSearchGames' => $searchGames,
                ];
            }

            $locale = request()->route('locale') ?? session('locale', 'id');
            $view->with($shared)->with('currentLocale', $locale);
        });
    }
}
