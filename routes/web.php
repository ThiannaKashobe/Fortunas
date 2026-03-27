<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\ContactController; // ✅ Il manquait ça

/*
|--------------------------------------------------------------------------
| Routes protégées par auth pour l'administration
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::resource('projects', ProjectController::class)->only(['create', 'store']);
});
/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/apropos', function () {
    return view('Apropos');
})->name('apropos');

Route::get('/service', function () {
    return view('Service');
})->name('service');

use App\Http\Controllers\Front\ProjectDisplayController;

Route::get('/projet', [ProjectDisplayController::class, 'index'])->name('projet');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
