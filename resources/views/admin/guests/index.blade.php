<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tamu - Admin Grand Hotel</title>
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
            <a href="{{ route('admin.bookings.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-white/5 transition group">
                <span class="text-xl">📅</span>
                <span class="font-semibold">Reservasi</span>
            </a>
            <a href="{{ route('admin.guests.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#C5A059]/10 text-[#C5A059] border border-[#C5A059]/20 shadow-lg shadow-[#C5A059]/5">
                <span class="text-xl">👥</span>
                <span class="font-bold">Tamu</span>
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
            <h2 class="text-2xl font-bold text-[#1A1A1A]">Manajemen Tamu</h2>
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
                <h3 class="text-3xl font-bold text-[#1A1A1A]">Daftar Tamu Terdaftar</h3>
                <p class="text-gray-400 mt-1 text-sm italic">Pantau data profil pelanggan dan riwayat reservasi mereka.</p>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest">Profil Tamu</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest">Kontak</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest text-center">Total Reservasi</th>
                            <th class="p-6 text-gray-400 uppercase text-[10px] font-black tracking-widest text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50/30 transition group">
                            <td class="p-6">
                                <div class="font-bold text-[#1A1A1A] text-lg">{{ $user->name }}</div>
                                <div class="text-[10px] text-[#C5A059] font-bold uppercase tracking-wider">Member Pelanggan</div>
                            </td>

                            <td class="p-6">
                                <div class="text-sm font-semibold text-[#1A1A1A]">{{ $user->email }}</div>
                                <div class="flex items-center text-gray-400 text-xs mt-1">
                                    <span class="mr-2">📞</span> {{ $user->phone ?? '-' }}
                                </div>
                            </td>

                            <td class="p-6 text-center">
                                <div class="inline-block bg-gray-50 px-4 py-1.5 rounded-xl border border-gray-100">
                                    <span class="text-sm font-bold text-[#1A1A1A]">{{ $user->bookings_count ?? 0 }}</span>
                                    <span class="text-[10px] text-gray-400 font-bold uppercase ml-1">Pesanan</span>
                                </div>
                            </td>

                            <td class="p-6 text-center">
                                <span class="px-5 py-2 rounded-xl text-[10px] font-black tracking-tighter uppercase bg-emerald-100 text-emerald-600 border border-emerald-200">
                                    Verified
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-6xl mb-4">👥</span>
                                    <p class="text-gray-400 italic font-medium">Belum ada data tamu yang terdaftar.</p>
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