<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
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

Route::middleware(['guest'])->group(function () {
    Route::get('/sign-up', [AuthController::class, 'showSignUp'])->name('sign_up');
    Route::get('/', [AuthController::class, 'showSignIn'])->name('sign_in');
    Route::post('/sign-up', [AuthController::class, 'signUpPost'])->name('sign_up.post');
    Route::post('/sign-in', [AuthController::class, 'signInPost'])->name('sign_in.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/home', [AuthController::class, 'showHome'])->name('home');
    Route::post('/logout', [AuthController::class, 'logOut'])->name('log_out');

    Route::post('/task', [TaskController::class, 'creatTask'])->name('task.create');
    Route::delete('/task/{id}', [TaskController::class, 'deleteTask'])->name('task.delete');
    Route::patch('/task/{id}/toggle', [TaskController::class, 'toggleTask'])->name('task.toggle');
});


