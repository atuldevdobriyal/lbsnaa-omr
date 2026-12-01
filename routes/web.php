<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\SheetController;
use App\Http\Controllers\SheetDesignController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('exams', ExamController::class);
    Route::get('exams/{exam}/grid', [ExamController::class, 'grid'])->name('exams.grid');
    Route::get('exams/{exam}/omr-sheet', [SheetDesignController::class, 'show'])->name('exams.designer');
    Route::post('exams/{exam}/omr-sheet/key', [SheetDesignController::class, 'saveKey'])->name('exams.designer.key');
    Route::post('exams/{exam}/omr-sheet/preview', [SheetDesignController::class, 'preview'])->name('exams.designer.preview');
    Route::post('exams/{exam}/omr-sheet/design', [SheetDesignController::class, 'saveDesign'])->name('exams.designer.save');
    Route::post('exams/{exam}/omr-sheet/logo', [SheetDesignController::class, 'logo'])->name('exams.designer.logo');
    Route::post('exams/{exam}/omr-sheet/standard', [SheetDesignController::class, 'useStandard'])->name('exams.designer.standard');
    Route::get('exams/{exam}/omr-sheet/print', [SheetDesignController::class, 'print'])->name('exams.designer.print');
    Route::get('exams/{exam}/key-scan', [ExamController::class, 'keyScan'])->name('exams.key-scan');
    Route::post('exams/{exam}/rescore', [ExamController::class, 'rescore'])->name('exams.rescore');

    Route::get('exams/{exam}/candidates', [CandidateController::class, 'index'])->name('exams.candidates');
    Route::post('exams/{exam}/candidates', [CandidateController::class, 'import'])->name('exams.candidates.import');
    Route::delete('exams/{exam}/candidates', [CandidateController::class, 'clear'])->name('exams.candidates.clear');
    Route::post('exams/{exam}/dedupe', [ExamController::class, 'dedupe'])->name('exams.dedupe');
    Route::get('exams/{exam}/upload', [UploadController::class, 'create'])->name('exams.upload');
    Route::post('exams/{exam}/upload/chunk', [UploadController::class, 'chunk'])->name('exams.upload.chunk');
    Route::get('exams/{exam}/status', [SheetController::class, 'status'])->name('exams.status');
    Route::post('exams/{exam}/reprocess-failed', [SheetController::class, 'reprocessFailed'])->name('exams.reprocess-failed');

    Route::get('exams/{exam}/export/results', [ExportController::class, 'summary'])->name('exams.export.summary');
    Route::get('exams/{exam}/export/all', [ExportController::class, 'full'])->name('exams.export.full');

    Route::get('sheets/{sheet}', [SheetController::class, 'show'])->name('sheets.show');
    Route::get('sheets/{sheet}/name-image', [SheetController::class, 'nameImage'])->name('sheets.name-image');
    Route::post('exams/{exam}/reprocess-all', [SheetController::class, 'reprocessAll'])->name('exams.reprocess-all');
    Route::get('sheets/{sheet}/image', [SheetController::class, 'image'])->name('sheets.image');
    Route::put('sheets/{sheet}', [SheetController::class, 'update'])->name('sheets.update');
    Route::post('sheets/{sheet}/reprocess', [SheetController::class, 'reprocess'])->name('sheets.reprocess');
    Route::post('sheets/{sheet}/use-as-key', [SheetController::class, 'useAsKey'])->name('sheets.use-as-key');
    Route::delete('sheets/{sheet}', [SheetController::class, 'destroy'])->name('sheets.destroy');
});
