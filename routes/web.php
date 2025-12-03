<?php

use App\Http\Controllers\AcrodingPageController;
use App\Http\Controllers\ClientsPageController;
use App\Http\Controllers\HeroPageController;
use App\Http\Controllers\ImagePageController;
use App\Http\Controllers\MomentPageController;
use App\Http\Controllers\PagesController;
use App\Models\ClientPage;
use Illuminate\Support\Facades\Route;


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

Route::get('/', function () {
    return view('welcome');
});

Route::get('index/page',[PagesController::class,'index']);
Route::get('layout/page',[PagesController::class, 'layout']);
Route::get('dashboard/page',[PagesController::class, 'dashboard'])->name('dashboard.page');

// create hero seciton start

Route::get('hero/page',[HeroPageController::class,'hero'])->name('hero.create');
Route::put('hero/store',[HeroPageController::class, 'store'])->name('hero.store');
Route::get('hero/list',[HeroPageController::class, 'list'])->name('hero.list');

Route::get('hero/edit/{id}',[HeroPageController::class, 'edit'])->name('hero.edit');

Route::put('hero/update/{id}',[HeroPageController::class, 'update'])->name('hero.update');
Route::delete('hero/delete/{id}',[HeroPageController::class, 'delete'])->name('hero.delete');

// create hero section end

// momente page start


Route::get('moment/page',[MomentPageController::class,'moment'])->name('moment.create');

Route::put('moment/update',[MomentPageController::class, 'update'])->name('moment.update');

// image gellary start

Route::get('create/image/page',[ImagePageController::class,'create'])->name('create.image.page');
Route::put('store/image',[ImagePageController::class, 'store'])->name('store.image');
Route::get('list/image',[ImagePageController::class, 'list'])->name('list.image');
Route::get('image/edit/list/{id}',[ImagePageController::class, 'edit'])->name('image.edit.list');
Route::put('image/update/list/{id}',[ImagePageController::class, 'update'])->name('image.update.list');
Route::delete('image/list/delete/{id}',[ImagePageController::class, 'delete'])->name('delete.image');

// image gellary end



// clints start


Route::get('client/create',[ClientsPageController::class,'create'])->name('client.create');
Route::put('store/client',[ClientsPageController::class, 'store'])->name('store.client');
Route::get('list/client',[ClientsPageController::class, 'list'])->name('list.client');
Route::get('client/edit/{id}',[ClientsPageController::class, 'edit'])->name('client.edit');
Route::put('client/update/{id}',[ClientsPageController::class, 'update'])->name('client.update');
Route::delete('client/delete/{id}',[ClientsPageController::class, 'delete'])->name('client.delete');

// client end


// Acroding start


Route::get('acroding/create',[AcrodingPageController::class,'create'])->name('acroding.create');

Route::put('acroding/store',[AcrodingPageController::class, 'store'])->name('acroding.store');

Route::get('list/acroding',[AcrodingPageController::class, 'list'])->name('list.acroding');

Route::get('edit/acroding/{id}',[AcrodingPageController::class, 'edit'])->name('edit.acroding');

Route::put('Acroding/update/{id}',[AcrodingPageController::class, 'update'])->name('Acroding.update');

Route::delete('Acroding/delete/{id}',[AcrodingPageController::class, 'delete'])->name('Acroding.delete');

