<?php

use App\Http\Controllers\SubmissionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/submissions', 'as' => 'submissions.'], function () {
    Route::get('/', [SubmissionController::class, 'index'])->name('index');
    Route::post('/', [SubmissionController::class, 'create'])->name('create');
    Route::get('/{id}', [SubmissionController::class, 'show'])->name('show');
    Route::put('/{id}', [SubmissionController::class, 'update'])->name('update');
    Route::delete('/{id}', [SubmissionController::class, 'delete'])->name('delete');
});
