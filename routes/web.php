<?php
use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;

// Arahkan ke halaman survey index langsung tanpa login
Route::get('/', [SurveyController::class, 'index'])->name('survey.index'); // ini ganti view ke controller agar data $questions dikirim

// Route untuk submit survei tanpa login
Route::post('/survey-submit', [SurveyController::class, 'submit'])->name('survey.submit');

// Login nah ini semua untuk login ya ada untuk menampilkan, mengirimkan dan mengisi dan juga logout
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Setelah login, redirect berdasarkan role
Route::get('/redirect', function () {
    return redirect()->route('admin.dashboard');
})->middleware('auth')->name('redirect'); // nah disini itu ada middleware auth nah artinya ngecek ini udah login belum

// Admin dashboard
Route::middleware(['auth', 'admin'])->group(function () { // nah ini itu kayak semua yang ada di group ini itu adalah ketika dia admin maka bisa akses semua yang ada di grup ini
   // dan ini pengecekan login pakek middleware auth
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('questions', QuestionController::class);
    Route::get('/admin/export-pdf', [AdminController::class, 'exportPDF'])->name('admin.export-PDF');
});


