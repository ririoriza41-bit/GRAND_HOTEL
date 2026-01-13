<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * PERBAIKAN UTAMA:
     * Hapus atau komentari middleware('auth') agar tamu 
     * bisa melihat halaman welcome tanpa harus login dulu.
     */
    public function __construct()
    {
        // $this->middleware('auth'); // Matikan ini agar tidak error saat belum login
    }

    /**
     * Menampilkan halaman depan dengan data kamar.
     */
    public function index()
    {
        // Mengambil data kamar yang sudah Anda input di admin
        $rooms = Room::all(); 

        // Sekarang variabel ini akan terkirim dengan aman ke baris 75 di welcome.blade.php
        return view('welcome', compact('rooms'));
    }
}
