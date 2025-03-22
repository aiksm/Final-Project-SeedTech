<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SharingController;
use App\Http\Controllers\HomeController;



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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();


Route::get('/home', [HomeController::class, 'home'])->name('home');




Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/mypage', [UserController::class, 'show'])->name('mypage');
    Route::get('/mypage/edit', [UserController::class, 'edit'])->name('mypage.edit');
    Route::post('/mypage/update', [UserController::class, 'update'])->name('mypage.update');
});

Route::match(['post', 'put'], '/mypage/update', [UserController::class, 'update'])->name('mypage.update');


Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::get('/mypage', [UserController::class, 'mypage'])->middleware('auth')->name('mypage');

Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search', [SearchController::class, 'search'])->name('search');


Route::get('/sharing', [SharingController::class, 'index'])->name('sharing');
Route::get('home', [PostController::class, 'index'])->name('home'); // ホーム＆検索


Route::resource('posts', PostController::class);
Route::get('/posts/filter', [PostController::class, 'filter'])->name('posts.filter');
Route::put('/posts/{id}', [PostController::class ,'update'])->name('posts.update');
Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');














// Route::get('/home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');
// Route::get('/home', [HomeController::class, 'index']);
// Route::get('/home', [HomeController::class, 'home']);
// Route::get('/home', [HomeController::class, 'index'])->name('home');



// Route::get('/mypage', [UserController::class, 'index'])->name('mypage.index');  //←.index追加
// Route::put('/mypage/update', [UserController::class, 'update'])->name('mypage.update');

// Route::put('/mypage/update/{id}', [UserController::class, 'update'])->name('mypage.update');
// Route::match(['PUT', 'POST'], '/mypage/update', [UserController::class, 'update'])->name('mypage.update');
// Route::get('/mypage', [PostController::class, 'mypage'])->middleware('auth');






// Route::get('/posts', [PostController::class, 'home'])->name('home');

