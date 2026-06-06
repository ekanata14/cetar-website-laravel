<?php

use App\Livewire\Admin\CategoryManager;
// Auth Routes
use App\Livewire\Admin\ContentLibrary;
use App\Livewire\Admin\ContentManager;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\GlobalSearch;
use App\Livewire\Admin\PackageGroupAnalytics;
use App\Livewire\Admin\PlanManager;
use App\Livewire\Admin\QuestionImporter;
use App\Livewire\Admin\RoadmapBuilder;
use App\Livewire\Admin\TransactionManager;
use App\Livewire\Admin\User\Index as AdminUserIndex;
// Email Verification Routes
use App\Livewire\Auth\ForgotPassword;
// Route khusus untuk handle klik link dari email (Laravel Handle Otomatis)
use App\Livewire\Auth\Login;
// Settings Route
use App\Livewire\Auth\Register;
// Admin Routes
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\VerifyEmail;
use App\Livewire\Dashboard\Home as UserHome;
use App\Livewire\Learning\HasilPembelajaran;
use App\Livewire\Learning\LearningRoadmap;
use App\Livewire\Learning\MateriViewer;
use App\Livewire\Learning\PackageSelector;
use App\Livewire\Onboarding\PaymentStatus as OnboardingPaymentStatus;
use App\Livewire\Onboarding\PaymentSummary as OnboardingPaymentSummary;
use App\Livewire\Onboarding\SelectPlan as OnboardingSelectPlan;
use App\Livewire\Quiz\ExamEngine;
use App\Livewire\Quiz\PreExam;
use App\Livewire\Quiz\Result;
use App\Livewire\Settings;
use App\Livewire\Subscription\PricingPage;
use App\Livewire\User\Profile as UserProfile;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
// User Routes
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Route khusus untuk halaman "Please Verify"
Route::get('/email/verify', VerifyEmail::class)
    ->middleware('auth')
    ->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    if ($request->user()->activeSubscription()) {
        return redirect()->route('user.dashboard');
    }

    session(['onboarding_in_progress' => true]);

    return redirect()->route('onboarding.select-plan');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::middleware(['auth'])->group(function () {
    // ... route dashboard lainnya

    // Route Settings (Bisa diakses semua user yang login)
    Route::get('/settings', Settings::class)->name('settings');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');

    // Halaman Request Link
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');

    // Halaman Input Password Baru (Link dari Email akan mengarah kesini)
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::get('/register', Register::class)->name('register')->middleware('guest');

Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/global-search', GlobalSearch::class)->name('global-search');

    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/users', AdminUserIndex::class)->name('users');
    Route::get('/categories', CategoryManager::class)->name('categories');
    Route::get('/contents', ContentManager::class)->name('contents');
    Route::get('/question-importer', QuestionImporter::class)->name('question-importer');
    Route::get('/transactions', TransactionManager::class)->name('transactions');
    Route::get('/plans', PlanManager::class)->name('plans');
    Route::get('/roadmap/{planId}', RoadmapBuilder::class)->name('roadmap');
    Route::get('/content-library', ContentLibrary::class)->name('content-library');
    Route::get('/analytics', PackageGroupAnalytics::class)->name('analytics');
});

Route::middleware(['auth', 'verified', 'role:user'])
    ->prefix('onboarding')->name('onboarding.')
    ->group(function () {
        Route::get('/select-plan', OnboardingSelectPlan::class)->name('select-plan');
        Route::get('/summary', OnboardingPaymentSummary::class)->name('summary');
        Route::get('/payment/success', OnboardingPaymentStatus::class)->name('payment.success')->defaults('status', 'success');
        Route::get('/payment/failed', OnboardingPaymentStatus::class)->name('payment.failed')->defaults('status', 'failed');
    });

Route::middleware(['auth', 'verified', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', UserHome::class)->name('dashboard')->middleware('subscribed');
    Route::get('/profile', UserProfile::class)->name('profile');
    Route::get('/pricing', PricingPage::class)->name('pricing');
    Route::get('/quiz/{quiz}/pre-exam', PreExam::class)->name('quiz.pre-exam');
    Route::get('/quiz/{attempt}/exam', ExamEngine::class)->name('quiz.exam');
    Route::get('/quiz/{attempt}/result', Result::class)->name('quiz.result');
});

Route::middleware(['auth', 'verified', 'role:user'])->prefix('belajar')->name('learning.')->group(function () {
    Route::get('/', PackageSelector::class)->name('packages');
    Route::get('/roadmap/{categoryId}', LearningRoadmap::class)->name('roadmap');
    Route::get('/materi/{contentId}', MateriViewer::class)->name('materi');
    Route::get('/hasil/{categoryId}', HasilPembelajaran::class)->name('hasil');
});
