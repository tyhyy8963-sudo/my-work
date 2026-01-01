
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileEditController;
use App\Http\Controllers\PasswordController;

/* الصفحة الرئيسية */
Route::get('/', function () {
    return view('welcome0');
});

/* ===== إنشاء حساب ===== */
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register/send-otp', [RegisterController::class, 'sendOtp'])->name('register.sendOtp');

/* ===== التحقق بالكود (OTP) ===== */
Route::post('/register/verify-otp', [RegisterController::class, 'verifyOtp'])->name('register.verifyOtp');

/* ===== تسجيل الدخول ===== */
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

/* ===== تسجيل الخروج ===== */
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/* ===== Dashboard (محمي) ===== */
Route::middleware('auth')->group(function () {
    Route::get('/dashbord', [StudentController::class, 'index'])->name('dashbord');
    Route::post('/dashbord/create', [StudentController::class, 'create'])->name('students.create');
    Route::patch('/dashbord/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/dashbord/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
});

/* ===== الملف الشخصي ===== */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileEditController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/edit', [ProfileEditController::class, 'update'])->name('profile.update');
});


Route::get('/forgot-password', [PasswordController::class, 'showCurrentPasswordForm'])
    ->name('password.request')
    ->middleware('auth');


/* ===== تحديث كلمة المرور ===== */
Route::middleware('auth')->group(function () {
    // صفحة إدخال كلمة المرور الحالية (editpass1.blade.php)
    Route::get('/edit-password', [PasswordController::class, 'showCurrentPasswordForm'])
        ->name('edit.password');

    // تحقق من كلمة المرور الحالية (يُستدعى عبر fetch في editpass1.blade.php)
    Route::post('/verify-current-password', [PasswordController::class, 'verifyCurrentPassword'])
        ->name('verify.current.password');

    // صفحة إدخال كلمة المرور الجديدة (editpass2.blade.php)
    Route::get('/edit-password/new', [PasswordController::class, 'showEditPasswordForm'])
        ->name('edit.password.new');

    // حفظ كلمة المرور الجديدة (إن لم تكن مضافة لديك)
    Route::post('/edit-password/update', [PasswordController::class, 'updatePassword'])
        ->name('password.update');
});
