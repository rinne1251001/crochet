<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatternController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookmarkController;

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

Route::get('/', [PatternController::class, 'makingCreate'])->name('patterns.makingCreate');
Route::get('/howtomake', function () {
    return view('howtomake');
})->name('howtomake');


Route::group(['middleware' => ['auth']], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('/patterns', PatternController::class);
    Route::get('/patterns/making', [PatternController::class, 'makingCreate'])->name('patterns.makingCreate');
    Route::get('/patterns/{pattern}/making', [PatternController::class, 'makingEdit'])->name('patterns.makingEdit');
    Route::post('/patterns/create-from-making', [PatternController::class, 'storeFromMaking'])->name('patterns.createFromMaking');
    Route::post('/patterns/{pattern}/bookmark', [BookmarkController::class, 'store'])->name('bookmark.store');
    Route::delete('/patterns/{pattern}/unbookmark', [BookmarkController::class, 'destroy'])->name('bookmark.destroy');
});

Route::get('/login-register', function () {
    return view('auth.login-register');
})->name('auth.login-register');
Route::get('/login', function () {
    return redirect()->route('auth.login-register');
})->name('login');
Route::get('/register', function () {
    return redirect()->route('auth.login-register');
})->name('register');