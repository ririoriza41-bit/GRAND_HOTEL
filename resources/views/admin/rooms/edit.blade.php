<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - Admin Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F8F9FA] font-['Inter'] flex min-h-screen">

    <div class="w-72 bg-[#1A1A1A] text-white p-8 flex flex-col shadow-2xl">
        <h1 class="text-[#C5A059] text-3xl font-serif italic font-bold mb-10">Grand Hotel</h1>
        <nav class="space-y-4">
            <a href="{{ route('admin.dashboard') }}" class="block py-3 px-4 text-gray-400 hover:bg-white/5 rounded-xl transition">Dashboard</a>
            <a href="{{ route('admin.rooms.index') }}" class="block py-3 px-4 bg-[#C5A059]/10 text-[#C5A059] font-bold rounded-xl border border-[#C5A059]/20">Data Kamar</a>
            <a href="#" class="block py-3 px-4 text-gray-400 hover:bg-white/5 rounded-xl transition">Reservasi</a>
        </nav>
    </div>

    <div class="flex-1 p-10">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-[#1A1A1A]">Edit Data Kamar</h2>
                    <p class="text-gray-400 mt-1">Perbarui informasi kamar secara akurat.</p>
                </div>
                <a href="{{ route('admin.rooms.index') }}" class="text-gray-500 hover:text-[#C5A059] flex items-center transition font-semibold">
                    <span class="mr-2">←</span> Kembali ke Daftar
                </a>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-[#C5A059] p-8 text-white">
                    <h3 class="text-xl font-bold">Informasi Detail Kamar</h3>
                </div>

                <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-400 mb-3 tracking-widest">Tipe Kamar</label>
                            <select name="room_type" class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#C5A059] focus:bg-white outline-none transition">
                                <option value="Standard Room" {{ $room->room_type == 'Standard Room' ? 'selected' : '' }}>Standard Room</option>
                                <option value="Deluxe Room" {{ $room->room_type == 'Deluxe Room' ? 'selected' : '' }}>Deluxe Room</option>
                                <option value="Suite Room" {{ $room->room_type == 'Suite Room' ? 'selected' : '' }}>Suite Room</option>
                                <option value="Royal Penthouse" {{ $room->room_type == 'Royal Penthouse' ? 'selected' : '' }}>Royal Penthouse</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-400 mb-3 tracking-widest">Harga per Malam (Rp)</label>
                            <input type="number" name="price" value="{{ $room->price }}" required 
                                class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#C5A059] focus:bg-white outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-400 mb-3 tracking-widest">Deskripsi Fasilitas</label>
                        <textarea name="description" rows="4" required
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#C5A059] focus:bg-white outline-none transition">{{ $room->description }}</textarea>
                    </div>

                    <div class="pt-4">
                        <label class="block text-xs font-bold uppercase text-gray-400 mb-3 tracking-widest">Foto Kamar</label>
                        <div class="flex items-center space-x-6 bg-gray-50 p-6 rounded-2xl border border-dashed border-gray-300">
                            <div class="w-32 h-20 rounded-xl overflow-hidden shadow-md">
                                <img src="{{ asset('images/rooms/'.$room->image) }}" class="w-full h-full object-cover" alt="Preview">
                            </div>
                            <div class="flex-1">
                                <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:bg-[#C5A059]/10 file:text-[#C5A059] hover:file:bg-[#C5A059]/20 transition cursor-pointer">
                                <p class="text-[10px] text-gray-400 mt-2 italic">*Kosongkan jika tidak ingin mengganti foto</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full bg-[#1A1A1A] text-[#C5A059] font-bold py-5 rounded-2xl hover:bg-black transition-all shadow-xl uppercase tracking-[0.2em] text-sm">
                            Update Data Kamar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>