<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use App\Models\Booking;

class RoomController extends Controller
{
    public function index() {
    $rooms = Room::all(); // Mengambil semua data kamar
    return view('admin.rooms.index', compact('rooms'));
}

    public function create() {
        return view('admin.rooms.create');
    }

    public function store(Request $request) {
        $request->validate([
            'room_type' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images/rooms'), $imageName);
        }

        Room::create([
            'room_type' => $request->room_type,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Kamar berhasil ditambahkan!');
    }
        public function showUserRooms() {
    // Mengambil semua data kamar dari database
            $rooms = Room::all(); 
    
    // Kirim data $rooms ke view customer
         return view('customer.rooms', compact('rooms'));
    }

    public function showBookingForm(Request $request) {
    // Mencari data kamar berdasarkan parameter 'room' di URL
    $room = Room::where('room_type', $request->room)->firstOrFail();
    
    return view('customer.booking', compact('room'));
}
    // Menampilkan halaman form edit
public function edit($id) {
    $room = Room::findOrFail($id);
    return view('admin.rooms.edit', compact('room'));
}

// Menyimpan perubahan data
public function update(Request $request, $id) {
    $room = Room::findOrFail($id);
    
    $request->validate([
        'room_type' => 'required',
        'price' => 'required|numeric',
        'description' => 'required',
    ]);

    if ($request->hasFile('image')) {
        // Hapus foto lama jika ada foto baru
        if($room->image && file_exists(public_path('images/rooms/'.$room->image))){
            unlink(public_path('images/rooms/'.$room->image));
        }
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images/rooms'), $imageName);
        $room->image = $imageName;
    }

    $room->update([
        'room_type' => $request->room_type,
        'price' => $request->price,
        'description' => $request->description,
    ]);

    return redirect()->route('admin.rooms.index')->with('success', 'Data kamar berhasil diperbarui!');
}

// Menghapus data
public function destroy($id) {
    $room = Room::findOrFail($id);
    // Hapus file gambar dari folder
    if($room->image && file_exists(public_path('images/rooms/'.$room->image))){
        unlink(public_path('images/rooms/'.$room->image));
    }
    $room->delete();
    return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dihapus!');
}
public function bookings() {
    $bookings = Booking::with('user')->latest()->get();
    return view('admin.bookings.index', compact('bookings'));
}

// Mengubah status booking menjadi 'Confirmed' atau 'Cancelled'
public function updateBookingStatus($id, $status)
{
    // 1. Ambil data booking beserta data kamarnya
    $booking = \App\Models\Booking::with('room')->findOrFail($id);
    
    // 2. Update status sesuai tombol yang diklik admin
    $booking->status = $status;

    // 3. LOGIKA PENDAPATAN: Hanya hitung jika statusnya 'confirmed'
    if ($status == 'confirmed') {
        // Ambil harga kamar (misal: 500.000)
        $hargaKamar = $booking->room->price;
        
        // Hitung selisih hari antara Check-in dan Check-out
        $checkIn = \Carbon\Carbon::parse($booking->check_in);
        $checkOut = \Carbon\Carbon::parse($booking->check_out);
        $durasi = $checkIn->diffInDays($checkOut);
        
        // Jika check-in & check-out di hari yang sama, hitung 1 hari
        if ($durasi <= 0) $durasi = 1;

        // SIMPAN HASILNYA ke kolom total_price
        $booking->total_price = $hargaKamar * $durasi;
    } else {
        // Jika dibatalkan (rejected), pastikan harganya 0
        $booking->total_price = 0;
    }

    $booking->save();

    return back()->with('success', 'Status diperbarui dan pendapatan telah dicatat!');
}


public function updateStatus($id, $status)
{
    $booking = \App\Models\Booking::findOrFail($id);
    $booking->update(['status' => $status]);

    return back()->with('success', 'Status reservasi berhasil diperbarui menjadi ' . $status);
}
}
