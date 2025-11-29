<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SlipController; 
use App\Http\Controllers\PelamarController;
use App\Http\Controllers\PublicPelamarController;
 
use Illuminate\Support\Facades\Storage;

        use Yaza\LaravelGoogleDriveStorage\Gdrive; 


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
    //return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/salary-slips', [SlipController::class, 'batchIndex'])->name('salary-slips.index');
    Route::post('/salary-slips/sendbatch', [SlipController::class, 'sendBatch'])->name('salary-slips.send-batch' );
// web.php
    Route::post('/salary-slips/import', [SlipController::class, 'import'])->name('salary-slips.import');
    Route::get('/salary-slips/export-template', [SlipController::class, 'exportTemplate'])->name('salary-slips.export-template');
    Route::resource('pelamar', PelamarController::class);
});

    Route::get('/lamaran', [PublicPelamarController::class, 'create'])->name('public.pelamar.create');
    Route::post('/lamaran', [PublicPelamarController::class, 'store'])->name('public.pelamar.store');
 


require __DIR__.'/auth.php';
