<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SubjectController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
define ('pageCount', 20);


/*
==========================
* DASHBOARD
==========================
*/

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale() . '/dashboard/admin', 'namespace' => 'Admin',
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    }
);

/*
==========================
* SUBJECTS
==========================
*/

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale() . '/admin/sujects', 'namespace' => 'Admin',
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/', [SubjectController::class, 'index'])->name('admin.subject.index');
        
        Route::get('/create', [SubjectController::class, 'create'])->name('admin.subject.create');
        
        Route::post('/store', [SubjectController::class, 'store'])->name('admin.subject.store');
        
        Route::get('/edit-{subject}', [SubjectController::class, 'edit'])->name('admin.subject.edit');
        
        Route::post('/update', [SubjectController::class, 'update'])->name('admin.subject.update');
    }
);
