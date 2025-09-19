<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\AjaxController;

/*
|-------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');

});*/


Route::get('/',[PagesController::class, 'index'])->name('home');
Route::get('/about-us',[PagesController::class, 'about'])->name('about-us');
Route::get('/about-us',[PagesController::class, 'about'])->name('about-us');
Route::get('/services',[PagesController::class, 'services'])->name('services');
Route::get('/packages',[PagesController::class, 'packages'])->name('packages');
Route::get('/blog',[PagesController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}',[PagesController::class, 'blogDetails'])->name('blog-details');
Route::get('/page/{slug}',[PagesController::class, 'page'])->name('page');
Route::get('/contact-us',[PagesController::class, 'contactUs'])->name('contact-us');
Route::get('/gallery',[PagesController::class, 'gallery'])->name('gallery');
Route::post('/contact-send',[PagesController::class, 'contactsave'])->name('contactsave');
Route::post('/newsletter',[PagesController::class, 'newsletterSave'])->name('newsletter');
Route::get('/package/{slug}',[PagesController::class, 'packageDetail'])->name('package-detail');

Route::post('/save-booking',[PagesController::class, 'saveBooking'])->name('save-booking');

require "api.php";
require "admin.php";
require "export.php";
require "import.php";