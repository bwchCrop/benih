<?php

use App\Models\Faq;
use App\Models\Doctor;
use App\Models\Banners;
use App\Models\Content;
use App\Models\Promotion;
use App\Settings\HomeSettings;
use App\Settings\FaqPageSettings;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LocaleController;
use App\Models\Services;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('lang/{lang}', [LocaleController::class, 'change'])->name('locale.change');

Route::get('/', function (HomeSettings $settings) {
    $doctor = Doctor::where('id', 1)->with('featured_image')->get();
    $faqs = Faq::where('featured', true)
        ->orderBy('order_column')
        ->take(3)
        ->get();

    $services = Services::with('featured_image')->get();

    $promotions = Promotion::with('featured_image')->get();

    $banners = Banners::with('featured_image')->get();

    $doctors = Doctor::with('featured_image')->get();

    return view(
        'pages.home',
        compact(
            'faqs',
            'settings',
            'promotions',
            'doctors',
            'banners',
            'services'
        )
    );
})->name('home');

Route::get('/faq', function (FaqPageSettings $settings) {
    return view(
        'pages.faq',
        compact(
            'settings'
        )
    );
})->name('faq');

Route::get('/services', function() {

    $services = Services::with('featured_image')->get();

    return view(
        'pages.services',
        compact(
            'services'
        )
        );
})->name('services');


Route::post('/contact', [ContactController::class, 'store'])
    ->name('storeMessage');
