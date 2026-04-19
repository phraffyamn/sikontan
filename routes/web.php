<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PpatController;
use App\Http\Controllers\KalkulatorController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminConsultationController;
use App\Http\Controllers\Admin\AdminPpatController;
use App\Http\Controllers\Admin\AdminChatController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SubscribeController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\KnowledgeBaseController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Subscribe
Route::get('/berlangganan', [SubscribeController::class, 'index'])->name('subscribe');
Route::post('/berlangganan/request', [SubscriptionController::class, 'store'])->name('subscribe.request')->middleware('auth');

// Member Area (subscriber only)
Route::middleware(['auth', 'subscribed'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
    Route::get('/dokumen', [MemberController::class, 'documents'])->name('documents');
    Route::get('/riwayat', [MemberController::class, 'history'])->name('history');
});

// AI Chatbot
Route::get('/chatbot', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chatbot/send', [ChatController::class, 'sendMessage'])->name('chat.send')
    ->middleware('throttle:10,1');
Route::post('/chatbot/new-session', [ChatController::class, 'newSession'])->name('chat.new-session');

// Konsultasi Berbayar
Route::get('/konsultasi', [\App\Http\Controllers\KonsultasiController::class, 'index'])->name('konsultasi.index');
Route::get('/konsultasi/paket', [\App\Http\Controllers\KonsultasiController::class, 'packages'])->name('konsultasi.packages');
Route::middleware(['auth'])->group(function () {
    Route::get('/konsultasi/book/{package}', [\App\Http\Controllers\KonsultasiController::class, 'book'])->name('konsultasi.book');
    Route::post('/konsultasi/book/{package}', [\App\Http\Controllers\KonsultasiController::class, 'bookStore'])->name('konsultasi.book.store');
    Route::get('/konsultasi/payment/{session}', [\App\Http\Controllers\PaymentController::class, 'show'])->name('konsultasi.payment');
    Route::post('/konsultasi/payment/{session}/process', [\App\Http\Controllers\PaymentController::class, 'process'])->name('konsultasi.payment.process');
    Route::get('/konsultasi/room/{session}', [\App\Http\Controllers\KonsultasiController::class, 'room'])->name('konsultasi.room');
    Route::post('/konsultasi/room/{session}/send', [\App\Http\Controllers\KonsultasiController::class, 'sendMessage'])->name('konsultasi.send');
    Route::post('/konsultasi/room/{session}/end', [\App\Http\Controllers\KonsultasiController::class, 'endSession'])->name('konsultasi.end');
    Route::get('/konsultasi/room/{session}/messages', [\App\Http\Controllers\KonsultasiController::class, 'getMessages'])->name('konsultasi.messages');
    Route::get('/konsultasi/{session}/rate', [\App\Http\Controllers\KonsultasiController::class, 'rateForm'])->name('konsultasi.rate.form');
    Route::post('/konsultasi/{session}/rate', [\App\Http\Controllers\KonsultasiController::class, 'rate'])->name('konsultasi.rate');
});
Route::post('/payment/webhook', [\App\Http\Controllers\PaymentController::class, 'webhook'])->name('payment.webhook');

// Konsultan Panel
Route::middleware(['auth', 'consultant'])->prefix('konsultan')->name('konsultan.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\KonsultanController::class, 'dashboard'])->name('dashboard');
    Route::post('/session/{session}/accept', [\App\Http\Controllers\KonsultanController::class, 'accept'])->name('session.accept');
    Route::post('/session/{session}/end', [\App\Http\Controllers\KonsultanController::class, 'end'])->name('session.end');
    Route::get('/session/{session}/messages', [\App\Http\Controllers\KonsultanController::class, 'getMessages'])->name('session.messages');
    Route::post('/session/{session}/send', [\App\Http\Controllers\KonsultanController::class, 'sendMessage'])->name('session.send');
    Route::get('/session/{session}/room', [\App\Http\Controllers\KonsultanController::class, 'room'])->name('session.room');
});

// Informasi Pertanahan
Route::get('/informasi', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/informasi/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Direktori PPAT & Notaris
Route::get('/ppat', [PpatController::class, 'index'])->name('ppat.index');

// Kalkulator Biaya Legalitas
Route::get('/kalkulator/biaya-legalitas', [KalkulatorController::class, 'biayaLegalitas'])->name('kalkulator.biaya-legalitas');
Route::post('/kalkulator/biaya-legalitas/hitung', [KalkulatorController::class, 'hitungBiayaLegalitas'])->name('kalkulator.hitung-biaya-legalitas');

// Kalkulator RAB
Route::get('/kalkulator/rab', [KalkulatorController::class, 'rab'])->name('kalkulator.rab');
Route::post('/kalkulator/rab/hitung', [KalkulatorController::class, 'hitungRAB'])->name('kalkulator.hitung-rab');

// Kalkulator Cash Flow
Route::get('/kalkulator/cashflow', [KalkulatorController::class, 'cashflow'])->name('kalkulator.cashflow');
Route::post('/kalkulator/cashflow/hitung', [KalkulatorController::class, 'hitungCashflow'])->name('kalkulator.hitung-cashflow');

// Admin Auth
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Articles
        Route::resource('articles', AdminArticleController::class)->except(['show']);

        // Consultations
        Route::get('/consultations', [AdminConsultationController::class, 'index'])->name('consultations.index');
        Route::get('/consultations/{consultation}', [AdminConsultationController::class, 'show'])->name('consultations.show');
        Route::post('/consultations/{consultation}/reply', [AdminConsultationController::class, 'reply'])->name('consultations.reply');
        Route::delete('/consultations/{consultation}', [AdminConsultationController::class, 'destroy'])->name('consultations.destroy');

        // PPAT
        Route::resource('ppat', AdminPpatController::class)->except(['show']);

        // Chat Logs
        Route::get('/chats', [AdminChatController::class, 'index'])->name('chats.index');
        Route::get('/chats/{chatSession}', [AdminChatController::class, 'show'])->name('chats.show');
        Route::delete('/chats/{chatSession}', [AdminChatController::class, 'destroy'])->name('chats.destroy');

        // Subscription Requests
        Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('/subscriptions/{user}/approve', [SubscriptionController::class, 'approve'])->name('subscriptions.approve');
        Route::post('/subscriptions/{user}/reject', [SubscriptionController::class, 'reject'])->name('subscriptions.reject');
        Route::post('/subscriptions/{user}/revoke', [SubscriptionController::class, 'revoke'])->name('subscriptions.revoke');

        // Knowledge Base
        Route::resource('knowledge-base', KnowledgeBaseController::class)->except(['show']);
        Route::get('/knowledge-base/{knowledgeBase}', [KnowledgeBaseController::class, 'show'])->name('knowledge-base.show');

        // Admin Konsultasi Berbayar
        Route::get('/konsultasi-berbayar', [\App\Http\Controllers\Admin\AdminKonsultasiController::class, 'index'])->name('konsultasi.index');
        Route::get('/konsultasi-berbayar/{session}', [\App\Http\Controllers\Admin\AdminKonsultasiController::class, 'show'])->name('konsultasi.show');
        Route::resource('consultation-packages', \App\Http\Controllers\Admin\AdminConsultationPackageController::class)->except(['show']);
        Route::get('/consultants', [\App\Http\Controllers\Admin\AdminKonsultasiController::class, 'consultants'])->name('consultants.index');
        Route::post('/consultants/{user}/toggle', [\App\Http\Controllers\Admin\AdminKonsultasiController::class, 'toggleConsultant'])->name('consultants.toggle');
    });
});
