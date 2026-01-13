<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;

class AuthController extends Controller
{
    // --- AUTHENTICATION FUNCTIONS ---

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer', 
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->intended('admin/dashboard');
            }

            return redirect()->intended('customer/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // --- BOOKING FUNCTIONS ---

    /**
     * Menampilkan form reservasi dengan data kamar yang dipilih
     */
    public function showBooking(Request $request)
{
    $roomId = $request->query('room_id');
    $promoCode = $request->query('promo');
    
    $room = \App\Models\Room::find($roomId);
    
    $discount = 0;
    // Cek jika ada promo khusus Deluxe25
    if ($promoCode === 'DELUXE25' && $room && $room->room_type === 'Deluxe') {
        $discount = 0.25; // Diskon 25%
    }

    return view('customer.booking', compact('room', 'discount', 'promoCode'));
}

    /**
     * Menyimpan data reservasi ke database
     */
    // AuthController.php

public function storeBooking(Request $request)
{
    $request->validate([
        'room_id'   => 'required|exists:rooms,id',
        'phone'     => 'required',
        'check_in'  => 'required|date',
        'check_out' => 'required|date',
    ]);

    $room = \App\Models\Room::findOrFail($request->room_id);
    
    // Hitung total harga
    $discount = ($request->promo_code === 'DELUXE25' && $room->room_type === 'Deluxe') ? 0.25 : 0;
    $priceAfterDiscount = $room->price * (1 - $discount);
    $totalPrice = $priceAfterDiscount + ($priceAfterDiscount * 0.1);

    // Simpan data dan tangkap ID-nya
    $booking = \App\Models\Booking::create([
        'user_id'     => auth()->id(), // MEMPERBAIKI ERROR 'user_id'
        'room_id'     => $room->id,
        'phone'       => $request->phone,
        'check_in'    => $request->check_in,
        'check_out'   => $request->check_out,
        'total_price' => $totalPrice, // MEMPERBAIKI ERROR 'total_price'
        'note'        => $request->note,
        'status'      => 'pending',
    ]);

    // ARAHKAN KE HALAMAN PEMBAYARAN dengan membawa ID booking
    return redirect()->route('booking.payment', $booking->id);
}

public function showInvoice($id)
{
    $booking = Booking::with(['user', 'room'])->findOrFail($id);
    
    // Pastikan hanya pemilik booking yang bisa melihat invoice ini
    if ($booking->user_id !== Auth::id()) {
        abort(403);
    }

    return view('customer.invoice', compact('booking'));
}
public function uploadProof(Request $request, $id)
{
    $request->validate(['proof' => 'required|image|max:2048']);
    
    $booking = Booking::findOrFail($id);
    
    if ($request->hasFile('proof')) {
        $file = $request->file('proof');
        // Gunakan nama file asli atau random
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/proofs'), $filename);
        
        // UPDATE kolom proof di database dengan nama file tersebut
        $booking->update([
            'proof' => $filename
        ]);
    }

    return back()->with('payment_success', 'Bukti berhasil dikirim!');
}
public function showPayment($id)
{
    $booking = \App\Models\Booking::with('room')->findOrFail($id);
    return view('customer.payment', compact('booking'));
}
public function updatePayment(Request $request, $id)
{
    $request->validate([
        'proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $booking = \App\Models\Booking::findOrFail($id);

    if ($request->hasFile('proof')) {
        $file = $request->file('proof');
        $fileName = $booking->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        
        // SIMPAN KE: public/images/proof/ (Sesuai struktur folder Anda)
        $file->move(public_path('images/proof'), $fileName);

        $booking->update([
            'proof' => $fileName,
            'status' => 'pending'
        ]);

        return redirect()->route('customer.dashboard')->with('success', 'Bukti berhasil diunggah.');
    }
    return back();
}
}
