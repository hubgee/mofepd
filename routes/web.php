<?php

use App\Http\Controllers\ContactController;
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
Route::redirect('/about', '/about-us/overview', 301)->name('about');
Route::view('/about-us/overview', 'pages.about.overview')->name('about.overview');
Route::view('/about-us/leadership', 'pages.about.leadership')->name('about.leadership');
Route::view('/about-us/service-charter', 'pages.about.service-charter')->name('about.service-charter');
Route::view('/about-us/partners', 'pages.about.partners')->name('about.partners');
Route::view('/polls', 'pages.about.opinion-polls')->name('polls');
Route::view('/about-us/frequently-asked-questions', 'pages.about.frequently-asked-questions')->name('about.frequently-asked-questions');
Route::view('/about-us/archives', 'pages.about.archives')->name('about.archives');
Route::view('/departments', 'pages.home')->name('departments');
Route::view('/news', 'pages.news')->name('news');
Route::view('/resources', 'pages.resources')->name('resources');
Route::redirect('/related-systems', '/about-us/related-systems', 301)->name('systems');
Route::view('/about-us/related-systems', 'pages.about.related-systems')->name('about.related-systems');
Route::view('/about-us/disclaimer', 'pages.about.disclaimer')->name('about.disclaimer');
Route::view('/about-us/privacy-policy', 'pages.about.privacy-policy')->name('about.privacy-policy');
Route::redirect('/faqs', '/about-us/frequently-asked-questions', 301)->name('faqs');
Route::redirect('/contact', '/contact-us', 301)->name('contact');
Route::get('/contact-us', [ContactController::class, 'show'])->name('contact-us');
Route::post('/contact-us', [ContactController::class, 'send'])->name('contact-us.send');

Route::get('/departments/treasury', [DepartmentController::class, 'treasury'])->name('departments.treasury');
Route::get('/departments/economic-planning-and-decentralization', [DepartmentController::class, 'economicPlanningAndDecentralization'])->name('departments.economic-planning-and-decentralization');
Route::get('/departments/accountant-general', [DepartmentController::class, 'accountantGeneral'])->name('departments.accountant-general');
Route::get('/departments/national-statistical-office', [DepartmentController::class, 'nationalStatisticalOffice'])->name('departments.national-statistical-office');
