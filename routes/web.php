<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\GuestController;
use App\Models\Room;
use App\Models\Booking;

/*
|--------------------------------------------------------------------------
| Web Routes - Grand Hotel (Final Fixed Version)
|--------------------------------------------------------------------------
*/

// 1. Halaman Landing / Utama (PERBAIKAN: Menggunakan HomeController agar variabel $rooms terisi)
Route::get('/', [HomeController::class, 'index'])->name('welcome');

// 2. Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// 3. Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 4. Grup Route KHUSUS ADMIN (Prefix: /admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', function () {
        $roomCount = Room::count(); 
        $pendingBookings = Booking::where('status', 'pending')->count();
        $todayCheckIn = Booking::whereDate('check_in', now())->count();
        
        try {
            $totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');
            $totalRevenueToday = Booking::where('status', 'confirmed')
                                    ->whereDate('updated_at', now())
                                    ->sum('total_price');
        } catch (\Exception $e) {
            $totalRevenue = 0; 
            $totalRevenueToday = 0;
        }

        return view('admin.dashboard', compact('roomCount', 'pendingBookings', 'todayCheckIn', 'totalRevenue', 'totalRevenueToday'));
    })->name('admin.dashboard');

    // Manajemen Kamar (CRUD)
    Route::get('/rooms', [RoomController::class, 'index'])->name('admin.rooms.index');
    Route::get('/rooms/create', [RoomController::class, 'create'])->name('admin.rooms.create');
    Route::post('/rooms/store', [RoomController::class, 'store'])->name('admin.rooms.store');
    Route::get('/rooms/{id}/edit', [RoomController::class, 'edit'])->name('admin.rooms.edit');
    Route::put('/rooms/{id}', [RoomController::class, 'update'])->name('admin.rooms.update');
    Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->name('admin.rooms.destroy');

    // Manajemen Reservasi
    Route::get('/bookings', [RoomController::class, 'bookings'])->name('admin.bookings.index');
    Route::patch('/bookings/{id}/{status}', [RoomController::class, 'updateBookingStatus'])->name('admin.bookings.update');

    // Manajemen Tamu
    Route::get('/guests', [GuestController::class, 'index'])->name('admin.guests.index');
});

// 5. Grup Route KHUSUS CUSTOMER (Prefix: /customer)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->group(function () {
    
    // Dashboard Customer
    Route::get('/dashboard', function () {
        // Ambil booking aktif yang kamarnya TIDAK NULL untuk menghindari error
        $activeBooking = Booking::with('room')
                            ->where('user_id', auth()->id())
                            ->whereIn('status', ['pending', 'confirmed'])
                            ->latest()
                            ->first();

        $recommendedRooms = Room::inRandomOrder()->take(3)->get();

        return view('customer.dashboard', compact('activeBooking', 'recommendedRooms'));
    })->name('customer.dashboard');

    // Booking & Kamar
    Route::get('/rooms', [RoomController::class, 'showUserRooms'])->name('customer.rooms');
    Route::get('/booking', [AuthController::class, 'showBooking'])->name('customer.booking');
    Route::post('/booking/store', [AuthController::class, 'storeBooking'])->name('booking.store');
    Route::get('/invoice/{id}', [AuthController::class, 'showInvoice'])->name('customer.invoice');
    
    // Pembayaran
    Route::get('/booking/payment/{id}', [AuthController::class, 'showPayment'])->name('booking.payment');
    Route::post('/booking/payment/update/{id}', [AuthController::class, 'updatePayment'])->name('booking.payment.update');

    // Riwayat & Fasilitas
    Route::get('/history', [CustomerController::class, 'history'])->name('customer.history');
    Route::get('/facilities', function () {
        return view('customer.facilities');
    })->name('customer.facilities');
});
