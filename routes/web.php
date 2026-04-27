<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DocumentVerifyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Resident;
use App\Models\Announcement;
use App\Models\LandingPage;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    $page          = LandingPage::settings();
    $announcements = Announcement::active()->latest()->limit(3)->get();
    $officials     = \App\Models\BarangayOfficial::orderBy('sort_order')->orderBy('id')->get();
    return view('welcome', compact('page', 'announcements', 'officials'));
})->name('home');
Route::get('/verify/{controlNumber}', [DocumentVerifyController::class, 'verify'])->name('verify.document');
Route::post('/chatbot', [ChatbotController::class, 'reply'])->name('chatbot.reply')->middleware('throttle:30,1');
Route::post('/feedback', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('feedback.store')->middleware('throttle:5,1');

// Auth routes (Breeze)
require __DIR__ . '/auth.php';

// Profile (all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Resident portal
Route::middleware(['auth', 'verified'])->prefix('portal')->name('resident.')->group(function () {
    Route::get('/dashboard', [Resident\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('requests', Resident\DocumentRequestController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['requests' => 'documentRequest']);
    Route::get('requests/{documentRequest}/download', [Resident\DocumentRequestController::class, 'download'])->name('requests.download');

    Route::resource('appointments', Resident\AppointmentController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::get('messages', [Resident\MessageController::class, 'index'])->name('messages.index');
    Route::post('messages', [Resident\MessageController::class, 'store'])->name('messages.store');

    Route::get('ai/track', [Resident\AiRequestTrackerController::class, 'analyze'])->name('ai.track');

    Route::get('reports/create', [Resident\ReportController::class, 'create'])->name('reports.create');
    Route::post('reports', [Resident\ReportController::class, 'store'])->name('reports.store');
});

// Admin/Staff panel
Route::middleware(['auth', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('residents', Admin\ResidentController::class);
    Route::post('residents/{resident}/approve', [Admin\ResidentController::class, 'approve'])->name('residents.approve');
    Route::post('residents/{resident}/reject',  [Admin\ResidentController::class, 'reject'])->name('residents.reject');
    Route::resource('requests', Admin\DocumentRequestController::class)
        ->only(['index', 'show'])
        ->parameters(['requests' => 'documentRequest']);
    Route::post('requests/{documentRequest}/approve', [Admin\DocumentRequestController::class, 'approve'])->name('requests.approve');
    Route::post('requests/{documentRequest}/reject', [Admin\DocumentRequestController::class, 'reject'])->name('requests.reject');
    Route::get('requests/{documentRequest}/pdf', [Admin\DocumentRequestController::class, 'generatePdf'])->name('requests.pdf');

    Route::get('document-types', [Admin\DocumentTypeController::class, 'index'])->name('document-types.index');
    Route::post('document-types', [Admin\DocumentTypeController::class, 'store'])->name('document-types.store');
    Route::put('document-types/{documentType}', [Admin\DocumentTypeController::class, 'update'])->name('document-types.update');
    Route::delete('document-types/{documentType}', [Admin\DocumentTypeController::class, 'destroy'])->name('document-types.destroy');

    Route::resource('appointments', Admin\AppointmentController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('blotters', Admin\BlotterController::class);
    Route::resource('announcements', Admin\AnnouncementController::class)->only(['index', 'store', 'destroy']);

    Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [Admin\ReportController::class, 'exportPdf'])->name('reports.export');

    Route::get('landing', [Admin\LandingPageController::class, 'edit'])->name('landing.edit');
    Route::put('landing', [Admin\LandingPageController::class, 'update'])->name('landing.update');

    Route::get('officials', [Admin\OfficialsController::class, 'index'])->name('officials.index');
    Route::post('officials', [Admin\OfficialsController::class, 'store'])->name('officials.store');
    Route::put('officials/{official}', [Admin\OfficialsController::class, 'update'])->name('officials.update');
    Route::delete('officials/{official}', [Admin\OfficialsController::class, 'destroy'])->name('officials.destroy');

    Route::get('feedbacks', [Admin\FeedbackController::class, 'index'])->name('feedbacks.index');
    Route::put('feedbacks/{feedback}', [Admin\FeedbackController::class, 'update'])->name('feedbacks.update');
    Route::delete('feedbacks/{feedback}', [Admin\FeedbackController::class, 'destroy'])->name('feedbacks.destroy');

    Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{user}', [Admin\MessageController::class, 'show'])->name('messages.show');
    Route::post('messages', [Admin\MessageController::class, 'store'])->name('messages.store');

    // All staff can view users and approve/reject registrations
    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('users/{user}/approve', [Admin\UserController::class, 'approve'])->name('users.approve');
    Route::post('users/{user}/reject',  [Admin\UserController::class, 'reject'])->name('users.reject');

    // Admin-only: create, edit, delete users
    Route::middleware('admin')->group(function () {
        Route::get('users/create', [Admin\UserController::class, 'create'])->name('users.create');
        Route::post('users', [Admin\UserController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [Admin\UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
    });
});

// Redirect after login based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isStaff()) return redirect()->route('admin.dashboard');
    return redirect()->route('resident.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
