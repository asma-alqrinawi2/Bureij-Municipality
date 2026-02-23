<?php

namespace App\Providers;

use App\Models\TickerItem;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Assets\Css;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Menu;



class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        FilamentAsset::register([
            Css::make('filament-rtl', public_path('css/filament-rtl.css')),
        ]);


        if (! app()->runningInConsole()) {
            $tickerItems = Cache::remember('ticker_items', 60, function () {
                return TickerItem::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(['text', 'url', 'open_in_new_tab']);
            });

            View::share('tickerItems', $tickerItems);
        }

        View::composer('layouts.partials.header', function ($view) {
        $headerMenus = Menu::query()
            ->active()
            ->location('header')
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->get();

        $view->with('headerMenus', $headerMenus);
    });
    }
}
