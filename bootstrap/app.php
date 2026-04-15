<?php

use App\Http\Middleware\ActiveUser;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web:[ 
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/admin.php',
         ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            /**** OTHER MIDDLEWARE ALIASES ****/
            'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
            'Alert' => RealRashid\SweetAlert\Facades\Alert::class,
            'activeUser'=>App\Http\Middleware\ActiveUser::class,
            'adminUser'=>App\Http\Middleware\AdminUser::class,
        ]);
        
        $middleware->web(append: [
            \RealRashid\SweetAlert\ToSweetAlert::class,
        ]);       
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
