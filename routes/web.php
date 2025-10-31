<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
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

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    /*
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    */

    Route::get('/guide-book/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/guide-book', [BookController::class, 'store'])->name('books.store');
    Route::get('/guide-book/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/guide-book/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/guide-book/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    
    Route::get('/guide-book', [BookController::class, 'index'])->name('books.index');
    Route::get('/guide-book/{book}', [BookController::class, 'show'])->name('books.show');
    
    /*/ Routes Kontak Kami
    Route::get('/kontak-kami', function () {
        return view('kontak-kami');
    })->name('contact.page');
    
    Route::post('/kontak-kami/send', [ContactController::class, 'send'])->name('contact.send');
    
    // Routes Tentang Kami
    Route::get('/tentang-kami', function () {
        return view('tentang-kami');
    })->name('about.page');
    */
});

require __DIR__.'/auth.php';