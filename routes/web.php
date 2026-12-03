<?php

use App\Http\Controllers\DepartmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Main Pages (Frontend First)
|--------------------------------------------------------------------------
| Using named routes exclusively so subdirectory deployments
| (e.g. https://demo2.gov.mw/mofepd/public) resolve cleanly.
*/

Route::view('/', 'pages.home')->name('home');

// Placeholder views for the remaining top-level pages we will build next
Route::view('/about', 'pages.home')->name('about');
Route::view('/departments', 'pages.home')->name('departments');
Route::view('/news', 'pages.news')->name('news');
Route::view('/resources', 'pages.resources')->name('resources');
Route::view('/related-systems', 'pages.home')->name('systems');
Route::view('/faqs', 'pages.home')->name('faqs');
Route::view('/contact', 'pages.home')->name('contact');

Route::get('/departments/treasury', [DepartmentController::class, 'treasury'])->name('departments.treasury');
Route::get('/departments/economic-planning-and-decentralization', [DepartmentController::class, 'economicPlanningAndDecentralization'])->name('departments.economic-planning-and-decentralization');
Route::get('/departments/accountant-general', [DepartmentController::class, 'accountantGeneral'])->name('departments.accountant-general');
Route::get('/departments/national-statistical-office', [DepartmentController::class, 'nationalStatisticalOffice'])->name('departments.national-statistical-office');
