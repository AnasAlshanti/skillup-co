<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Instructor\InstructorController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// Public ----------------------------------------------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/verify', [VerificationController::class, 'index'])->name('verify.index');
Route::post('/verify', [VerificationController::class, 'verify'])->name('verify.submit');
Route::get('/verify/{certificate_number}', [VerificationController::class, 'show'])->name('verify.show');
Route::get('/certificates/{certificate_number}/print', [VerificationController::class, 'print'])->name('certificates.print');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');

// Auth ------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated (any role) ----------------------------------------------
Route::middleware('auth')->group(function () {
    Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course}/review', [CourseController::class, 'review'])->name('courses.review');
});

// Student ----------------------------------------------------------------
Route::middleware(['auth', 'role:student,admin,instructor'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/learn/{course}/{lesson?}', [StudentController::class, 'learn'])->name('learn');
    Route::post('/lessons/{lesson}/complete', [StudentController::class, 'completeLesson'])->name('lessons.complete');
    Route::get('/quizzes/{quiz}', [StudentController::class, 'takeQuiz'])->name('quiz.take');
    Route::post('/quizzes/{quiz}', [StudentController::class, 'submitQuiz'])->name('quiz.submit');
    Route::get('/certificates', [StudentController::class, 'certificates'])->name('certificates');
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
});

// Instructor -------------------------------------------------------------
Route::middleware(['auth', 'role:instructor,admin'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [InstructorController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses/create', [InstructorController::class, 'createCourse'])->name('courses.create');
    Route::post('/courses', [InstructorController::class, 'storeCourse'])->name('courses.store');
    Route::get('/courses/{course}/edit', [InstructorController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/{course}', [InstructorController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{course}', [InstructorController::class, 'destroyCourse'])->name('courses.destroy');
    Route::get('/courses/{course}/lessons', [InstructorController::class, 'lessons'])->name('lessons');
    Route::post('/courses/{course}/lessons', [InstructorController::class, 'storeLesson'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [InstructorController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [InstructorController::class, 'destroyLesson'])->name('lessons.destroy');
    Route::post('/courses/{course}/quizzes', [InstructorController::class, 'storeQuiz'])->name('quizzes.store');
    Route::delete('/quizzes/{quiz}', [InstructorController::class, 'destroyQuiz'])->name('quizzes.destroy');
    Route::post('/quizzes/{quiz}/questions', [InstructorController::class, 'storeQuestion'])->name('questions.store');
    Route::delete('/questions/{question}', [InstructorController::class, 'destroyQuestion'])->name('questions.destroy');
    Route::get('/students', [InstructorController::class, 'students'])->name('students');
});

// Admin ------------------------------------------------------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', Admin\UserController::class)->except(['show']);
    Route::resource('courses', Admin\CourseController::class)->except(['show']);
    Route::resource('instructors', Admin\InstructorController::class)->except(['show']);

    Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/certificates/export', [Admin\CertificateController::class, 'export'])->name('certificates.export');
    Route::resource('certificates', Admin\CertificateController::class)->except(['show']);
    Route::post('/certificates/{certificate}/qr', [Admin\CertificateController::class, 'regenerateQr'])->name('certificates.qr');

    Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');

    Route::get('/faqs', [Admin\ContentController::class, 'faqs'])->name('faqs.index');
    Route::post('/faqs', [Admin\ContentController::class, 'storeFaq'])->name('faqs.store');
    Route::put('/faqs/{faq}', [Admin\ContentController::class, 'updateFaq'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [Admin\ContentController::class, 'destroyFaq'])->name('faqs.destroy');

    Route::get('/testimonials', [Admin\ContentController::class, 'testimonials'])->name('testimonials.index');
    Route::post('/testimonials', [Admin\ContentController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::put('/testimonials/{testimonial}', [Admin\ContentController::class, 'updateTestimonial'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [Admin\ContentController::class, 'destroyTestimonial'])->name('testimonials.destroy');

    Route::get('/posts', [Admin\ContentController::class, 'posts'])->name('posts.index');
    Route::get('/posts/create', [Admin\ContentController::class, 'createPost'])->name('posts.create');
    Route::post('/posts', [Admin\ContentController::class, 'storePost'])->name('posts.store');
    Route::get('/posts/{post}/edit', [Admin\ContentController::class, 'editPost'])->name('posts.edit');
    Route::put('/posts/{post}', [Admin\ContentController::class, 'updatePost'])->name('posts.update');
    Route::delete('/posts/{post}', [Admin\ContentController::class, 'destroyPost'])->name('posts.destroy');

    Route::get('/reviews', [Admin\ContentController::class, 'reviews'])->name('reviews.index');
    Route::post('/reviews/{review}/approve', [Admin\ContentController::class, 'approveReview'])->name('reviews.approve');
    Route::delete('/reviews/{review}', [Admin\ContentController::class, 'destroyReview'])->name('reviews.destroy');

    Route::get('/messages', [Admin\ContentController::class, 'messages'])->name('messages.index');
    Route::post('/messages/{message}/read', [Admin\ContentController::class, 'markMessageRead'])->name('messages.read');
    Route::delete('/messages/{message}', [Admin\ContentController::class, 'destroyMessage'])->name('messages.destroy');
});
