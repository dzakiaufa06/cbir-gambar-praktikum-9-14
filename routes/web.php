<?php

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', fn () => redirect()->route('images.index'));

// Fallback asset route for environments where Windows blocks storage symlinks.
Route::get('/storage/images/{filename}', function (string $filename) {
    abort_unless(basename($filename) === $filename, 404);
    $path = 'images/'.$filename;
    abort_unless(Storage::disk('public')->exists($path), 404);
    $contents = Storage::disk('public')->get($path);
    return response($contents)->header('Content-Type', Storage::disk('public')->mimeType($path));
})->where('filename', '[^/]+');

Route::get('/images/search', [ImageController::class, 'searchForm'])->name('images.search.form');
Route::post('/images/search', [ImageController::class, 'search'])->name('images.search');
Route::post('/images/reindex', [ImageController::class, 'reindex'])->name('images.reindex');

Route::resource('images', ImageController::class)->except(['destroy']);
Route::delete('/images/{image}', [ImageController::class, 'destroy'])->name('images.destroy');
