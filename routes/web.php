<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortailController;
use App\Http\Controllers\AdminController;

/*
|----------------------------------------------------------
| ROUTE PUBLIQUE
|----------------------------------------------------------
*/
Route::get('/', [PortailController::class, 'index'])->name('portails.index');
Route::get('/visiter/{id}', [PortailController::class, 'visiter'])->name('portail.visiter');


/*
|----------------------------------------------------------
| ROUTES ADMIN — AUTHENTIFICATION
|----------------------------------------------------------
*/
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

/*
|----------------------------------------------------------
| ROUTES ADMIN — PROTÉGÉES PAR MIDDLEWARE
|----------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/applications/create', [AdminController::class, 'create'])->name('applications.create');
    Route::post('/applications', [AdminController::class, 'store'])->name('applications.store');
    Route::get('/applications/{id}/edit', [AdminController::class, 'edit'])->name('applications.edit');
    Route::put('/applications/{id}', [AdminController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{id}', [AdminController::class, 'destroy'])->name('applications.destroy');
    Route::patch('/applications/{id}/statut', [AdminController::class, 'toggleStatut'])->name('applications.statut');


    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});

