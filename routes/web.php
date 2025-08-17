<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\EmployerDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JobController::class, 'index'])->name('home');
Route::resource('jobs', JobController::class)->only(['index','show']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::get('/employer/jobs', fn () => redirect()->route('employer.index'));

    Route::resource('employer/jobs', JobController::class)
        ->parameters(['jobs' => 'job'])
        ->except(['index','show'])
        ->names([
            'create'=>'employer.jobs.create',
            'store'=>'employer.jobs.store',
            'edit'=>'employer.jobs.edit',
            'update'=>'employer.jobs.update',
            'destroy'=>'employer.jobs.destroy',
        ]);

    Route::post('/jobs/{job}/apply', [ApplicationController::class,'store'])
        ->name('applications.store');

    Route::get('/employer', [EmployerDashboardController::class,'index'])->name('employer.index');
    Route::get('/employer/jobs/{job}/applications', [EmployerDashboardController::class,'applications'])
        ->name('employer.jobs.applications');

    // Breeze profile routes...
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';

