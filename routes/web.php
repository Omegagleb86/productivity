<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect('/task');
});

// Route::get('/hello', function () {
//     return view('hello', ['title' => 'Hello World!' ]);
// });

// Route::get('/layout', function () {
//     return view('layout');
// });

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/auth', [LoginController::class, 'authenicate']);

// Route::get('category', [CategoryController::class, 'index']);
// Route::get('category/{id}', [CategoryController::class, 'show']);

Route::get('task/create', [TaskController::class, 'create'])->middleware('auth');
Route::get('task/destroy/{id}', [TaskController::class, 'destroy'])->middleware('auth');
Route::get('task/edit/{id}', [TaskController::class, 'edit'])->middleware('auth');
Route::post('task/update/{id}', [TaskController::class, 'update'])->middleware('auth');
Route::post('task', [TaskController::class, 'store']);
Route::get('task', [TaskController::class, 'index'])->middleware('auth');
// Route::get('task/{id}', [TaskController::class, 'show'])->middleware('auth');

Route::get('/error', function () {
    return view('error', ['message' => session('message')]);
});

Route::get('/task/{id}/repeat', [TaskController::class, 'repeat'])
    ->name('task.repeat')->middleware('auth');

Route::post('/task/{id}/repeat', [TaskController::class, 'storeRepeat'])
    ->name('task.repeat.store')->middleware('auth');

Route::get(
    '/task/repeat/{parent_id}/edit',
    [TaskController::class, 'editRepeat']
)
    ->middleware('auth')
    ->name('task.repeat.edit');

Route::put(
    '/task/repeat/{parent_id}',
    [TaskController::class, 'updateRepeat']
)
    ->middleware('auth')
    ->name('task.repeat.update');

Route::delete(
    '/task/repeat/{parent_id}',
    [TaskController::class, 'destroyRepeat']
)
    ->middleware('auth')
    ->name('task.repeat.destroy');

Route::patch('/user/theme', [UserController::class, 'updateTheme'])
    ->middleware('auth')
    ->name('user.theme');
