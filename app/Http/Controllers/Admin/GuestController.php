<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // Pastikan model User ada
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        // Mengambil user dengan role 'customer' dan menghitung jumlah bookingnya
        $users = User::where('role', 'customer')
                     ->withCount('bookings')
                     ->get();

        return view('admin.guests.index', compact('users'));
    }
}
