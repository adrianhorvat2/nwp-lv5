<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

// Preusmjeri na login ako nije prijavljen, inače na dashboard prema ulozi
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.users.index');
    } elseif ($user->isNastavnik()) {
        return redirect()->route('tasks.index');
    } elseif ($user->isStudent()) {
        return redirect()->route('student.tasks.available');
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin rute
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
});

Route::middleware(['auth', 'nastavnik'])->group(function () {
    Route::resource('tasks', TaskController::class);
    Route::get('/tasks/{task}/applications', [TaskController::class, 'applications'])->name('tasks.applications');
    Route::post('/tasks/{task}/accept/{application}', [TaskController::class, 'acceptStudent'])->name('tasks.accept');
});

Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/tasks', [TaskController::class, 'available'])->name('tasks.available');
    Route::post('/tasks/{task}/apply', [TaskController::class, 'apply'])->name('tasks.apply');
    Route::get('/my-applications', [TaskController::class, 'myApplications'])->name('my-applications');
    Route::post('/applications/priorities', [TaskController::class, 'updatePriorities'])->name('applications.priorities');
    Route::delete('/applications/{application}/withdraw', [TaskController::class, 'withdraw'])->name('applications.withdraw');
});


require __DIR__.'/auth.php';
