<?php

use App\Http\Controllers\BoardController;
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

Route::get('/boards',           [BoardController::class, 'index']
)->name('boards.index');
Route::post('/boards/new',      [BoardController::class, 'store_board']
)->name('boards.store_board');

Route::get('/boards/{id}',      [BoardController::class, 'kanban']
)->name('boards.kanban');
Route::post('/boards/{id}',      [BoardController::class, 'store_task']
)->name('boards.store_task');
Route::put('/boards/{id}',      [BoardController::class, 'update_task']
)->name('boards.update_task');
Route::put('/boards/{id}/tasks/reorder',[BoardController::class, 'update_task_order']
)->name('boards.update_task_order');

Route::get('/boards/{id}/edit', [BoardController::class, 'edit']
)->name('boards.edit');
Route::post('/boards/{id}/edit', [BoardController::class, 'store_column']
)->name('boards.store_column');
Route::put('/boards/{id}/edit',      [BoardController::class, 'update_board_and_col']
)->name('boards.update_board_and_col');

Route::delete('/boards/{id}',   [BoardController::class, 'destroy']
)->name('boards.destroy');
