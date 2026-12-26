<?php

namespace App\Providers;

use App\Models\News;
use App\Support\SiteSettings;
use App\Support\VisitorCounter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        DB::prohibitDestructiveCommands($this->app->isProduction());
        Password::defaults(fn (): Password => Password::min(10)->letters()->numbers());
        Paginator::useBootstrapFive();

        View::composer(['layouts.public', 'public.*', 'partials.public.*'], function ($view): void {
            $settings = request()->attributes->get('site_settings');
            if (! $settings) {
                $settings = new SiteSettings;
                request()->attributes->set('site_settings', $settings);
            }
            $view->with('siteSettings', $settings);
        });

        View::composer('partials.public.ticker', fn ($view) => $view->with('tickerNews', News::published()
            ->orderByDesc('published_at')->orderByDesc('id')->limit(7)->get(['id', 'title', 'slug', 'published_at'])));
        View::composer('layouts.public', fn ($view) => $view->with('visitorStats', VisitorCounter::stats()));
    }
}
