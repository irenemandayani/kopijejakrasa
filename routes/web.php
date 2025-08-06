<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/visi-misi', [PageController::class, 'visiMisi']);
Route::get('/produk', [PageController::class, 'produk']);
Route::get('/galeri', [PageController::class, 'galeri']);
Route::get('/artikel/{kategori}', [PageController::class, 'artikel']);
Route::get('/event', [PageController::class, 'event']);
Route::get('/klien', [PageController::class, 'klien']);
Route::get('/kontak', [PageController::class, 'kontak']);
Route::get('/profil', [PageController::class, 'profil']);


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/upload-artikel', [AdminController::class, 'uploadArtikel']);
    Route::post('/upload-galeri', [AdminController::class, 'uploadGaleri']);
    Route::post('/upload-klien', [AdminController::class, 'uploadKlien']);
});

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EventController;

Route::get('/artikel', [ArticleController::class, 'index'])->name('artikel.index');
Route::get('/event', [EventController::class, 'publicIndex'])->name('event.index');
Route::get('/artikel/{kategori}', [ArticleController::class, 'kategori'])->name('artikel.kategori');

Route::get('/artikel/detail/{id}', [ArticleController::class, 'show'])->name('artikel.show');

