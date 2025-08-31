<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */



public function boot()
{
    View::composer('*', function ($view) {
        $currentRoute = Route::currentRouteName();

        $map = [
            'dashboard'             => 'dashboard',
            'tables'                => 'tables',
            'routers.*'             => 'routers',
            'access-points.*'       => 'access-points',
            'locations.*'           => 'locations',
            'customers.*'           => 'customers',
            'billing.index'         => 'billing',
            'billing.invoices.*'    => 'invoices',
            'billing.payments.*'    => 'payments',
            'plans.*'               => 'plans',
            'subscriptions.*'       => 'subscriptions',
            'sms-templates.*'       => 'sms-templates',
            'sms-logs.*'            => 'sms-logs',
            'users.*'               => 'users',
            'roles.*'               => 'roles',
            'activity-logs.*'       => 'activity-logs',
            'profile'               => 'profile',
        ];

        $activePage = '';
        foreach ($map as $pattern => $page) {
            if (Str::is($pattern, $currentRoute)) {
                $activePage = $page;
                break;
            }
        }

        $view->with('activePage', $activePage);
    });
}

}
