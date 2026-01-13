<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Reservasi - Admin Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F8F9FA] font-['Inter'] flex min-h-screen">

    <div class="w-72 bg-[#1A1A1A] text-white flex flex-col shadow-2xl sticky top-0 h-screen">
        <div class="p-8">
            <h1 class="text-[#C5A059] text-3xl font-serif italic font-bold tracking-tighter">Grand Hotel</h1>
        </div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition group">
                <span class="text-xl">🏠</span>
                <span class="font-semibold">Dashboard</span>
            </a>
            <a href="{{ route('admin.rooms.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition group">
                <span class="text-xl">🛏️</span>
                <span class="font-semibold">Data Kamar</span>
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#C5A059]/10 text-[#C5A059] border border-[#C5A059]/20 shadow-lg shadow-[#C5A059]/5">
                <span class="text-xl">📅</span>
                <span class="font-bold">Reservasi</span>
            </a>
            <a href="{{ route('admin.guests.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition">
                <span class="text-xl">👥</span>
                <span class="font-semibold">Tamu</span>
            </a>
        </nav>
        <div class="p-8 border-t border-white/5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="flex items-center space-x-4 text-[#E67E7E] hover:scale-105 transition font-bold w-full text-left">
                    <span>🚪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <div class="flex-1 flex flex-col">
        <header class="h-24 bg-white border-b border-gray-100 flex items-center justify-between px-10">
            <h2 class="text-2xl font-bold text-[#1A1A1A]">Manajemen Reservasi</h2>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm font-bold text-[#1A1A1A]">admin (Admin)</p>
                    <p class="text-[10px] text-gray-400 uppercase tracking-widest">Administrator</p>
                </div>
                <div class="w-10 h-10 bg-[#C5A059] rounded-full flex items-center justify-center text-white font-bold shadow-lg shadow-[#C5A059]/30">A</div>
            </div>
        </header>

        <main class="p-10">
            <div class="mb-10">
                <h3 class="text-3xl font-bold text-[#1A1A1A]">Daftar Pesanan Masuk</h3>
                <p class="text-gray-400 mt-1 text-sm italic">Pantau dan kelola konfirmasi check-in tamu hotel Anda.</p>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest">Data Tamu & Kamar</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest">Durasi Menginap</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest">Status</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest text-center">Tindakan Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50/30 transition group">
                            <td class="p-6">
                                <div class="font-bold text-[#1A1A1A] text-lg">{{ $booking->user->name ?? 'Tamu Tidak Dikenal' }}</div>
                                <div class="text-xs text-[#C5A059] font-semibold uppercase">
                                    {{ $booking->room->room_type ?? 'Kamar Tidak Tersedia' }}
                                </div> 
                                <div class="flex items-center text-gray-400 text-xs mt-1">
                                    <span class="mr-2">📞</span> {{ $booking->phone }}
                                </div>
                            </td>

                            <td class="p-6">
                                <div class="flex items-center space-x-3">
                                    <div class="text-center bg-green-50 px-3 py-1 rounded-lg">
                                        <p class="text-[9px] uppercase text-green-600 font-bold">In</p>
                                        <p class="text-sm font-bold text-green-700">{{ $booking->check_in }}</p>
                                    </div>
                                    <span class="text-gray-300">→</span>
                                    <div class="text-center bg-red-50 px-3 py-1 rounded-lg">
                                        <p class="text-[9px] uppercase text-red-600 font-bold">Out</p>
                                        <p class="text-sm font-bold text-red-700">{{ $booking->check_out }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="p-6">
                                <span class="px-5 py-2 rounded-xl text-[10px] font-black tracking-tighter uppercase
                                    {{ $booking->status == 'pending' ? 'bg-amber-100 text-amber-600 border border-amber-200' : '' }}
                                    {{ $booking->status == 'confirmed' ? 'bg-emerald-100 text-emerald-600 border border-emerald-200' : '' }}
                                    {{ $booking->status == 'cancelled' ? 'bg-rose-100 text-rose-600 border border-rose-200' : '' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>

                            <td class="p-6 text-center">
                                <div class="flex flex-col items-center space-y-3">
                                    @if(!empty($booking->proof))
                                        <a href="{{ asset('images/proof/' . $booking->proof) }}" target="_blank" 
                                           class="text-[10px] bg-blue-50 text-blue-600 px-4 py-1.5 rounded-lg border border-blue-200 hover:bg-blue-100 transition font-bold flex items-center">
                                            LIHAT BUKTI BAYAR
                                        </a>
                                    @else
                                        <span class="text-[9px] text-gray-300 italic">Belum ada bukti</span>
                                    @endif

                                    <div class="flex items-center justify-center space-x-2">
                                        @if($booking->status == 'pending')
                                            <form action="{{ route('admin.bookings.update', [$booking->id, 'confirmed']) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="bg-[#1A1A1A] text-[#C5A059] px-6 py-2 rounded-xl text-[11px] font-bold hover:bg-black transition border border-[#C5A059]/20 shadow-lg">
                                                    TERIMA
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.bookings.update', [$booking->id, 'cancelled']) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="bg-white text-gray-400 px-6 py-2 rounded-xl text-[11px] font-bold hover:bg-gray-50 transition border border-gray-100">
                                                    TOLAK
                                                </button>
                                            </form>
                                        @else
                                            <div class="text-gray-400 italic text-[11px] font-medium flex items-center bg-gray-50 px-4 py-2 rounded-lg">
                                                <span class="mr-2 text-emerald-500">✔</span> Proses Selesai
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-6xl mb-4">📬</span>
                                    <p class="text-gray-400 italic font-medium">Belum ada reservasi masuk untuk saat ini.</p>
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