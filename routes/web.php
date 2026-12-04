<?php

use App\Http\Controllers\CashClassController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ConfirmController;
use App\Http\Controllers\MessageContactControler;
use App\Http\Controllers\PiketLogController;
use App\Http\Controllers\piketScheduleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SayStudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarningController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
})->name('login.welcome');

// Route::get('/', [RoomController::class, 'landing'])->name('landing');

// Route::middleware(['IsAdmin'])->group(function () {
//     Route::prefix('admin')->name('admin.')->group(function () {
//         // return view('#');
//     })->name('dashboard');
// });

Route::post('payments/midtrans-notification', [CheckoutController::class, 'receive']);

Route::middleware(['IsLoggedIn'])->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/home', [UserController::class, 'home'])->name('home');
    Route::get('/absent-students', [UserController::class, 'absentStudents'])->name('absent_students');
    Route::get('/schedulePiket/piket', [UserController::class, 'set_job'])->name('schedulePiket.piket');
    Route::get('/api/piket-data', [UserController::class, 'piketData'])->name('api.piket.data');
    Route::post('/attendance/{id}/confirm', [UserController::class, 'confirmAttendance'])->name('attendance.confirm')->middleware('IsAdmin');
    Route::post('/attendance/{id}/absent', [UserController::class, 'markAbsent'])->name('attendance.absent')->middleware('IsAdmin');
    Route::get('/kas', [UserController::class, 'kas'])->name('kas');
    Route::get('/warningLog', [WarningController::class, 'warningLog'])->name('warningLog');
    Route::patch('/warningLog/{id}/read', [WarningController::class, 'read'])->name('warning.read');
    Route::post('/warningLog/evaluate', [WarningController::class, 'evaluate'])->name('warning.evaluate');
    Route::get('/payKas', [UserController::class, 'payKas'])->name('payKas');
    Route::post('/payKas', [UserController::class, 'createSnapToken'])->name('payKas.store');
    Route::get('/piketLog', [PiketLogController::class, 'piketLog'])->name('piketLog');
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
    Route::post('/attendance', [UserController::class, 'attendance'])->name('attendance');
    Route::get('/confirm', [ConfirmController::class, 'confirm'])->name('confirm');
    Route::post('/message', [MessageContactControler::class, 'message'])->name('messageContact');
    Route::get('/sayStudent', [SayStudentController::class, 'sayStudent'])->name('sayStudent');
    Route::post('/sayStudent', [SayStudentController::class, 'store'])->name('sayStudent.store');

    // route untuk CRUD jadwal piket
    Route::get('/piket-schedule/{id}', [piketScheduleController::class, 'edit'])->name('piketSchedule.edit');
    Route::put('/piket-schedule/{id}', [piketScheduleController::class, 'update'])->name('piketSchedule.update');
    Route::delete('/piket-schedule/{id}', [piketScheduleController::class, 'destroy'])->name('piketSchedule.destroy');
    Route::get('/piket-schedule', [piketScheduleController::class, 'index'])->name('piketSchedule.index');
    Route::post('/piket-schedule', [piketScheduleController::class, 'store'])->name('piketSchedule.store');
    Route::post('/jobdesk', [piketScheduleController::class, 'storeJobdesk'])->name('jobdesk.store');

    // route untuk kas kelas
    Route::post('/cash-class-out', [CashClassController::class, 'pengeluaran'])->name('cashClass.out');
    Route::post('/cash-class-in', [CashClassController::class, 'pemasukan'])->name('cashClass.in');
    Route::get('/cash-class-total', [CashClassController::class, 'totalKas'])->name('cashClass.total');

    // export
    Route::get('/cash-class-export', [CashClassController::class, 'export'])->name('cashClass.export');
    Route::get('/log-piket-export', [UserController::class, 'createExcel'])->name('piketLog.export');

    // midtrans
    Route::get('/midtrans', [UserController::class, 'payKas'])->name('midtrans');
    Route::post('/midtrans', [UserController::class, 'createSnapToken'])->name('midtrans.store');

    Route::get('/about', function () {
        return view('about');
    })->name('about');
});

Route::middleware(['IsGuest'])->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/login', [UserController::class, 'login'])->name('login.store')->middleware('throttle:5.1');
    Route::post('/register', [UserController::class, 'register'])->name('register.store')->middleware('throttle:5.1');
});

// Route publik untuk fitur room (bisa diakses guest maupun user login)
Route::post('/room/join', [RoomController::class, 'join'])->name('room.join');
Route::get('/room/{room}', [RoomController::class, 'show'])->name('room.show');
