<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function history()
{
    // Mengambil semua booking milik user yang sedang login, diurutkan dari yang terbaru
    $bookings = \App\Models\Booking::where('user_id', auth()->id())
                ->with('room') // Memuat data kamar agar tidak error "null"
                ->latest()
                ->get();

    return view('customer.history', compact('bookings'));
}
}
