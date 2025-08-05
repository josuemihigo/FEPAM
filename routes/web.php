<?php

use App\Http\Livewire\ContactPage;
use App\Livewire\ContactPage as LivewireContactPage;
use App\Livewire\ShowAbout;
use App\Livewire\ShowArticle;
use App\Livewire\ShowArticles;
use App\Livewire\ShowContacts;
use App\Livewire\ShowFaq;
use App\Livewire\ShowHome;
use App\Livewire\ShowOprhelin;
use App\Livewire\ShowOprhelinsliste;
use App\Livewire\ShowService;
use App\Livewire\ShowServices;
use App\Models\About;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

///Route::get('/', function () {
// return view('welcome');
//});
Route::get('/', ShowHome::class)->name('home');
//route pages
Route::get('/about', ShowAbout::class)->name('about');
Route::get('/article', ShowArticles::class)->name('article');
Route::get('/article', ShowArticles::class)->name('article');
Route::get('/services', ShowServices::class)->name('servicesPage');
Route::get('/orphelins', ShowOprhelinsliste::class)->name('Orphelins');
Route::get('/faq', ShowFaq::class)->name('faq');
Route::get('/contacts', ShowContacts::class)->name('contacts');

//get id

Route::get('/article/{id}', ShowArticle::class)->name('articlepage');
Route::get('/service/{id}', ShowService::class)->name('servicesPg');
Route::get('/orphelin/{id}', ShowOprhelin::class)->name('Orphelin');
Route::get('/aboutpage/{id}', ShowAbout::class)->name('aboutpage');
Route::get('/contact', LivewireContactPage::class)->name('contact');
