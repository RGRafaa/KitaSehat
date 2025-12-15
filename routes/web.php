<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ComplaintController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::view('/', 'home')->name('home');

// Auth Pages
Route::middleware('isGuest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.post');
    Route::view('/register', 'register')->name('register');
    Route::post('/register', [UserController::class, 'store'])->name('register.post');
});

Route::post('/logout', [UserController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


// ADMIN AREA
Route::middleware('isAdmin')
    ->prefix('/admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function() {return view('admin.dashboard');
        })->name('dashboard');
        Route::get('/dashboard/chart', [UserController::class, 'chartUsers'])->name('dashboard.chart');

        // USERS CRUD
        Route::prefix('/users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/store', [UserController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('destroy');
            Route::get('/export', [UserController::class, 'exportExcel'])->name('export');
            Route::get('/datatables', [UserController::class, 'dataForDatatables'])->name('datatables');

            // Recycle Bin
            Route::get('/trash', [UserController::class, 'trash'])->name('trash');
            Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
            Route::delete('/force-delete/{id}', [UserController::class, 'forceDelete'])->name('force-delete');
            Route::delete('/empty-trash', [UserController::class, 'emptyTrash'])->name('empty-trash');
        });

    });

    Route::prefix('staff')->name('staff.')->middleware(['auth', 'isStaff'])->group(function () {
        Route::get('/dashboard', function() {return view('staff.dashboard');
        })->name('dashboard');
        Route::get('/dashboard/chart', [ComplaintController::class, 'chartDashboard'])->name('dashboard.chart');
        // Complaints tapi buat staff
        Route::prefix('complaints')->name('complaints.')->group(function () {
            Route::get('/', [ComplaintController::class, 'indexStaff'])->name('index');
            Route::get('/{id}/edit', [ComplaintController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ComplaintController::class, 'update'])->name('update');
            Route::delete('/{id}', [ComplaintController::class, 'delete'])->name('delete');
            Route::get('/datatables', [ComplaintController::class, 'dataForDataTables'])->name('datatables');

        });
    });

// buat client bruh
Route::prefix('client')->name('client.')->middleware('auth')->group(function () {
    Route::get('/client/complaints', [ComplaintController::class, 'indexClient'])->name('index');
    Route::get('/client/complaints/create', [ComplaintController::class, 'create'])->name('create');
    Route::post('/client/complaints/store', [ComplaintController::class, 'store'])->name('store');
});

?>
