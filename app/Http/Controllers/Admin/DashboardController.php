<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    // Mengambil data asli dari database
    $roomCount = \App\Models\Room::count(); // Memperbaiki error $roomCount
    $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
    $todayCheckIn = \App\Models\Booking::whereDate('check_in', now())->count();
    
    // Total pendapatan dari yang statusnya 'confirmed'
    $totalRevenue = \App\Models\Booking::where('status', 'confirmed')->sum('total_price');

    // Kirim semua variabel ke view menggunakan compact
    return view('admin.dashboard', compact('roomCount', 'pendingBookings', 'todayCheckIn', 'totalRevenue'));
}
}
