<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;



Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class);
});


Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return view('dashboard', [
        'totalTasks'     => $user->tasks()->count(),
        'pendingTasks'   => $user->tasks()->where('status', 'pending')->count(),
        'completedTasks' => $user->tasks()->where('status', 'completed')->count(),
        'overdueTasks'   => $user->tasks()
                                 ->where('status', 'pending')
                                 ->whereDate('due_date', '<', now())
                                 ->count(),
    ]);
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

