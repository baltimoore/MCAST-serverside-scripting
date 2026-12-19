<?php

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
    return view('index');
})->name('index');

Route::get('/boards', function () {}
)->name('boards.index');

Route::post('/boards/new', function () {}
)->name('boards.create');

Route::get('/boards/{id}', function () {}
)->name('boards.kanban');

Route::get('/boards/{id}/edit', function () {}
)->name('boards.edit');

Route::put('/boards/{id}', function () {}
)->name('boards.update');

Route::delete('/boards/{id}', function () {}
)->name('boards.delete');
