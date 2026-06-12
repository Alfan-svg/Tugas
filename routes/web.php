<?php

use App\Http\Controllers\CrudController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');     
});

Route::get('/crud', [CrudController::class, 'index'])->name('crud.index');
Route::post('/crud', [CrudController::class, 'store'])->name('crud.store');
Route::get('/crud/{nim}/edit', [CrudController::class, 'edit'])->name('crud.edit');
Route::put('/crud/{nim}', [CrudController::class, 'update'])->name('crud.update');
Route::delete('/crud/{nim}', [CrudController::class, 'destroy'])->name('crud.destroy');
