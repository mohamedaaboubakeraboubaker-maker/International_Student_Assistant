<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AssignmentController as AdminAssignmentController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\UniversityController as AdminUniversityController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Assistant\ApplicationController as AssistantApplicationController;
use App\Http\Controllers\Assistant\DashboardController as AssistantDashboardController;
use App\Http\Controllers\Assistant\DocumentController as AssistantDocumentController;
use App\Http\Controllers\Assistant\MessageController as AssistantMessageController;
use App\Http\Controllers\Assistant\NotificationController as AssistantNotificationController;
use App\Http\Controllers\Assistant\ProfileController as AssistantProfileController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\ApplicationController as StudentApplicationController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\DocumentController as StudentDocumentController;
use App\Http\Controllers\Student\MessageController as StudentMessageController;
use App\Http\Controllers\Student\NotificationController as StudentNotificationController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LanguageController;
Route::get('/', function () {
    return view('welcome');
});
Route::post('/language/{locale}', [LanguageController::class, 'switch'])
     ->name('language.switch');
Route::middleware('auth')->group(function () {

    
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');
  
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
/*
once  auth middleware calisir bu kullanici login olmus diye kontrol eder
/dashboard geldiginde
✅ Login ise → devam eder degisle /login gider
rle  role middleware calsir  RoleMiddleware calisr
 
kiscaca:
/dashboard isteği geldiğinde:
→ önce login kontrol edilir
→ sonra role kontrol edilir
→ sonra controller çalışır
*/

/*

Route::middleware('auth')->group(function () {
    Route::middleware(['auth', 'role:...'])

*/ 

Route::middleware(['auth', 'role:'.User::ROLE_STUDENT])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
    Route::get('/profile', [StudentProfileController::class, 'create'])
    ->name('profile.create');
    Route::post('/profile/store', [StudentProfileController::class, 'store'])
    ->name('profile.store');
    Route::get('/profile/edit', [StudentProfileController::class, 'edit'])
    ->name('profile.edit');
    Route::patch('/profile/update', [StudentProfileController::class, 'update'])->name('profile.update');
    Route::get('/applications', [StudentApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/create', [StudentApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [StudentApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}', [StudentApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{application}/edit', [StudentApplicationController::class, 'edit'])->name('applications.edit');
    Route::patch('/applications/{application}', [StudentApplicationController::class, 'update'])->name('applications.update');
    Route::get('/applications/{application}/documents/create', [StudentDocumentController::class, 'create'])->name('applications.documents.create');
    Route::post('/applications/{application}/documents', [StudentDocumentController::class, 'store'])->name('applications.documents.store');
    Route::get('/applications/{application}/documents/{document}/download', [StudentDocumentController::class, 'download'])->name('applications.documents.download');
    Route::get('/messages', [StudentMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [StudentMessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [StudentMessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{message}', [StudentMessageController::class, 'show'])->name('messages.show');
    Route::get('/notifications', [StudentNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [StudentNotificationController::class, 'show'])->name('notifications.show');
});

Route::middleware(['auth', 'role:'.User::ROLE_ASSISTANT])->prefix('assistant')->name('assistant.')->group(function () {
    Route::get('/dashboard', AssistantDashboardController::class)->name('dashboard');
    Route::get('/profile', [AssistantProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile/store', [AssistantProfileController::class, 'store'])
    ->name('profile.store');
    
    Route::get('/profile/edit', [AssistantProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AssistantProfileController::class, 'update'])->name('profile.update');
    Route::get('/applications', [AssistantApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [AssistantApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{application}/edit', [AssistantApplicationController::class, 'edit'])->name('applications.edit');
    Route::patch('/applications/{application}', [AssistantApplicationController::class, 'update'])->name('applications.update');
    Route::get('/applications/{application}/documents/{document}/download', [AssistantDocumentController::class, 'download'])->name('applications.documents.download');
    Route::get('/messages', [AssistantMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [AssistantMessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [AssistantMessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{message}', [AssistantMessageController::class, 'show'])->name('messages.show');
    Route::get('/notifications', [AssistantNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [AssistantNotificationController::class, 'show'])->name('notifications.show');
});

Route::middleware(['auth', 'role:'.User::ROLE_ADMIN])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [AdminApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{application}/documents/{document}/download', [AdminDocumentController::class, 'download'])->name('applications.documents.download');
    Route::get('/assignments', [AdminAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/create', [AdminAssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/assignments', [AdminAssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/universities', [AdminUniversityController::class, 'index'])->name('universities.index');
    Route::get('/universities/create', [AdminUniversityController::class, 'create'])->name('universities.create');
    Route::post('/universities', [AdminUniversityController::class, 'store'])->name('universities.store');
    Route::get('/universities/{university}/edit', [AdminUniversityController::class, 'edit'])->name('universities.edit');
    Route::patch('/universities/{university}', [AdminUniversityController::class, 'update'])->name('universities.update');
});



require __DIR__.'/auth.php';
