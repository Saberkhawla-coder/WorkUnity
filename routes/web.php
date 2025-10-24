<?php

use App\Http\Controllers\employesController;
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

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return view('home');
})->name('home');


Route::resource('/employee', EmployesController::class);

Route::get('/add', function () {
    return view('CRUD/add');
})->name('add');

Route::get('/show', function () {
    return view('CRUD/show');
})->name('show');
Route::get('/edit', function () {
    return view('CRUD/edit');
})->name('edit');