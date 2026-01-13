<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kamar - Admin Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F8F9FA] font-['Inter'] flex min-h-screen">

    <div class="w-72 bg-[#1A1A1A] text-white flex flex-col shadow-2xl">
        <div class="p-8">
            <h1 class="text-[#C5A059] text-3xl font-serif italic font-bold tracking-tighter">Grand Hotel</h1>
        </div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition group">
                <span class="text-xl">🏠</span>
                <span class="font-semibold">Dashboard</span>
            </a>
            <a href="{{ route('admin.rooms.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#C5A059]/10 text-[#C5A059] border border-[#C5A059]/20 shadow-lg shadow-[#C5A059]/5">
                <span class="text-xl">🛏️</span>
                <span class="font-bold">Data Kamar</span>
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition">
                <span class="text-xl">📅</span>
                <span class="font-semibold">Reservasi</span>
            </a>
            <a href="{{ route('admin.guests.index') }}"class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition">
                <span class="text-xl">👥</span>
                <span class="font-semibold">Tamu</span>
            </a>
        </nav>
        <div class="p-8 border-t border-white/5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="flex items-center space-x-4 text-[#E67E7E] hover:scale-105 transition font-bold">
                    <span>🚪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <div class="flex-1 flex flex-col">
        <header class="h-24 bg-white border-b border-gray-100 flex items-center justify-between px-10">
            <h2 class="text-2xl font-bold text-[#1A1A1A]">Manajemen Kamar</h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-400 italic">admin (Admin)</span>
                <div class="w-10 h-10 bg-[#C5A059] rounded-full flex items-center justify-center text-white font-bold">a</div>
            </div>
        </header>

        <main class="p-10">
            <div class="flex justify-between items-end mb-10">
                <div>
                    <h3 class="text-3xl font-bold text-[#1A1A1A]">Daftar Kamar</h3>
                    <p class="text-gray-400 mt-1 text-sm">Kelola semua tipe dan harga kamar hotel Anda.</p>
                </div>
                <a href="{{ route('admin.rooms.create') }}" class="bg-[#C5A059] text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-[#C5A059]/20 hover:bg-[#b08d4a] hover:-translate-y-1 transition-all flex items-center space-x-2">
                    <span>+</span>
                    <span>Tambah Kamar Baru</span>
                </a>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest">Foto</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest">Tipe Kamar</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest">Harga</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($rooms as $room)
                        <tr class="hover:bg-gray-50/50 transition cursor-default group">
                            <td class="p-6">
                                <div class="w-24 h-16 rounded-xl overflow-hidden shadow-md">
                                    <img src="{{ asset('images/rooms/'.$room->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                            </td>
                            <td class="p-6">
                                <div class="font-bold text-[#1A1A1A] text-lg">{{ $room->room_type }}</div>
                                <div class="text-xs text-gray-400 mt-1 line-clamp-1 italic">{{ $room->description }}</div>
                            </td>
                            <td class="p-6 text-[#C5A059] font-black text-lg">
                                Rp {{ number_format($room->price, 0, ',', '.') }}
                            </td>
                            <td class="p-6">
                                <div class="flex items-center justify-center space-x-3">
                                    <button class="bg-blue-50 text-blue-600 p-3 rounded-xl hover:bg-blue-600 hover:text-white transition">
                                        <a href="{{ route('admin.rooms.edit', $room->id) }}" class="bg-blue-50 text-blue-600 p-3 rounded-xl hover:bg-blue-600 hover:text-white transition">✏️</a>
                                    </button>
                                    <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-50 text-red-600 p-3 rounded-xl hover:bg-red-600 hover:text-white transition">🗑️</button>
    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-5xl mb-4">📭</span>
                                    <p class="text-gray-400 italic">Belum ada data kamar. Silakan tambah kamar baru.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>