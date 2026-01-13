<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F8F9FA] font-['Inter'] flex min-h-screen">

    <div class="w-72 bg-[#1A1A1A] text-white flex flex-col shadow-2xl sticky top-0 h-screen">
        <div class="p-8">
            <h1 class="text-[#C5A059] text-3xl font-serif italic font-bold tracking-tighter">Grand Hotel</h1>
        </div>
        
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#C5A059]/10 text-[#C5A059] border border-[#C5A059]/20 shadow-lg shadow-[#C5A059]/5">
                <span class="text-xl">🏠</span>
                <span class="font-bold">Dashboard</span>
            </a>
            <a href="{{ route('admin.rooms.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition group">
                <span class="text-xl">🛏️</span>
                <span class="font-semibold">Data Kamar</span>
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition group">
                <span class="text-xl">📅</span>
                <span class="font-semibold">Reservasi</span>
            </a>
            <a href="{{ route('admin.guests.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition group">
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
            <h2 class="text-2xl font-bold text-[#1A1A1A]">Ringkasan Operasional</h2>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm font-bold text-[#1A1A1A]">{{ Auth::user()->name }} (Admin)</p>
                    <p class="text-[10px] text-gray-400 uppercase tracking-widest">Administrator</p>
                </div>
                <div class="w-10 h-10 bg-[#C5A059] rounded-full flex items-center justify-center text-white font-bold shadow-lg shadow-[#C5A059]/30">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <main class="p-10">
            <div class="mb-10">
                <h3 class="text-3xl font-bold text-[#1A1A1A]">Dashboard Utama</h3>
                <p class="text-gray-400 mt-1 text-sm italic">Data ini diperbarui secara otomatis berdasarkan aktivitas hotel.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Kamar</p>
                    <h3 class="text-4xl font-bold mt-2 text-[#1A1A1A]">{{ $roomCount }}</h3>
                </div>
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Check-In Hari Ini</p>
                    <h3 class="text-4xl font-bold mt-2 text-emerald-600">{{ $todayCheckIn }}</h3>
                </div>
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Booking Menunggu</p>
                    <h3 class="text-4xl font-bold mt-2 text-amber-500">{{ $pendingBookings }}</h3>
                </div>
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
    <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Pendapatan</p>
    <h3 class="text-4xl font-bold mt-2 text-[#1A1A1A]">
        @if($totalRevenue >= 1000000)
            Rp {{ number_format($totalRevenue / 1000000, 1, ',', '.') }}jt
        @else
            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
        @endif
    </h3>
</div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <h3 class="font-black text-gray-700 uppercase text-xs tracking-widest">Aktivitas Terakhir</h3>
                    <a href="{{ route('admin.bookings.index') }}" class="text-[#C5A059] text-[10px] font-black uppercase tracking-widest hover:underline">Kelola Reservasi</a>
                </div>
                <div class="p-20 text-center">
                    @if($pendingBookings > 0)
                        <div class="inline-block p-6 rounded-full bg-amber-50 mb-6 text-5xl">🔔</div>
                        <p class="text-gray-600 font-bold text-lg">Ada {{ $pendingBookings }} pesanan menunggu konfirmasi!</p>
                        <p class="text-gray-400 italic">Segera periksa bukti bayar di menu Reservasi.</p>
                    @else
                        <div class="inline-block p-6 rounded-full bg-gray-50 mb-6 text-5xl">📭</div>
                        <p class="text-gray-400 italic font-medium">Semua tugas administrasi sudah selesai untuk saat ini.</p>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>