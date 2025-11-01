<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;

Route::get('/', [SubmissionController::class, 'create'])->name('submission.create');
Route::post('/submit', [SubmissionController::class, 'store'])->name('submission.store');

// admin routes (simple, not auth-protected - for production add auth!)
Route::get('/admin/submissions', [SubmissionController::class, 'index'])->name('admin.submissions');
Route::get('/admin/submissions/{submission}', [SubmissionController::class, 'show'])->name('admin.submissions.show');
Route::post('/admin/submissions/{submission}/reply', [SubmissionController::class, 'reply'])->name('admin.submissions.reply');
Route::get('/admin/submissions/{submission}/qr', [SubmissionController::class, 'qr'])->name('admin.submissions.qr');