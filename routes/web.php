<?php

use App\Http\Controllers\ErrorController;
use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
Route::get('/', function () {
    return view('welcome');
});



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

*/
Route::get('/', function () {
    //return view('auth.sign');
    return redirect()->route('user.login');
});

Auth::routes();

/*
==========================
* Erros
==========================
*/

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale() , 'namespace' => 'Admin',
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/404', [ErrorController::class, 'er404'])->name('error.404');
    }
);

/*
==========================
HOME
==========================
*/

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale() , 'namespace' => 'Front',
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/login', [HomeController::class, 'login'])->name('user.login');
    }
);


