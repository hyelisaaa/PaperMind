<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GrammarController;
use App\Http\Controllers\ParaphraseController;
use App\Http\Controllers\DetectorController;
use App\Http\Controllers\HumanizerController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlagiarismController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FileUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));
Route::get('/papermind-login', fn() => view('auth.login'));
Route::get('/papermind-register', fn() => view('auth.register'));
Route::get('/premium', fn() => view('premium.index'))->name('premium');
Route::get('/checkout', fn() => view('checkout'))->name('checkout');
Route::get('/terms', fn() => view('terms'));
Route::get('/privacy-policy', fn() => view('privacy-policy'));

Route::get('/payment-success', [PaymentController::class, 'success'])
    ->middleware('auth')
    ->name('payment.success');

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');

    // Chat
    Route::get('/chat', [ChatController::class, 'index']);
    Route::post('/chat/send', [ChatController::class, 'send']);

    // Grammar
    Route::get('/grammar', [GrammarController::class, 'index']);
    Route::post('/grammar/check', [GrammarController::class, 'check']);
    Route::post('/grammar/fix', [GrammarController::class, 'fixGrammar']);

    // Paraphrase
    Route::get('/paraphrase', [ParaphraseController::class, 'index']);
    Route::post('/paraphrase/run', [ParaphraseController::class, 'paraphrase']);

    // Humanizer
    Route::get('/humanizer', [HumanizerController::class, 'index']);
    Route::post('/humanizer/run', [HumanizerController::class, 'humanize']);

    // Detector
    Route::get('/detector', [DetectorController::class, 'index']);
    Route::post('/detector/run', [DetectorController::class, 'detect']);
    Route::post('/detector/check', [DetectorController::class, 'detect']);
    Route::post('/detector/detect', [DetectorController::class, 'detect']);
    Route::post('/detector/remove', [DetectorController::class, 'removeAI']);
    Route::post('/detector/remove-ai', [DetectorController::class, 'removeAI']);

    // Plagiarism
    Route::get('/plagiarism', [PlagiarismController::class, 'index']);
    Route::post('/plagiarism/run', [PlagiarismController::class, 'run']);
    Route::post('/plagiarism/fix', [PlagiarismController::class, 'fix']);

    // History
    Route::get('/history/{type}', [HistoryController::class, 'index']);

    // File Upload
    Route::post('/extract-text', [FileUploadController::class, 'extract']);

});

require __DIR__ . '/auth.php';