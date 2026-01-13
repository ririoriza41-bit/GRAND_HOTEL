<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kamar Terbaik - Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .font-serif { font-family: 'Playfair Display', serif; }
        /* Custom Hover Effect */
        .room-card:hover .room-image { transform: scale(1.08); }
    </style>
</head>
<body class="bg-[#FDFCF0]">

    <nav class="bg-white border-b-2 border-gray-100 sticky top-0 z-50 shadow-md">
    <div class="max-w-7xl mx-auto px-8 h-24 flex justify-between items-center">
        
        <a href="/" class="flex flex-col group">
            <span class="text-[#C5A059] text-3xl font-serif font-bold tracking-tighter italic leading-none">Grand Hotel</span>
            <span class="text-[10px] text-gray-500 font-black uppercase tracking-[0.4em] mt-1">Luxury Experience</span>
        </a>

        <div class="hidden md:flex items-center gap-10">
            @php
                // Helper untuk styling link aktif
                $activeClass = "text-[#C5A059] border-b-4 border-[#C5A059] pb-2 px-1";
                $inactiveClass = "text-gray-700 hover:text-[#C5A059] border-b-4 border-transparent pb-2 px-1";
                $textStyle = "text-[13px] font-bold uppercase tracking-[0.15em] transition-all duration-300";
            @endphp

            <a href="{{ route('customer.rooms') }}" class="{{ $textStyle }} {{ Request::is('customer/rooms*') ? $activeClass : $inactiveClass }}">
                Cari Kamar
            </a>
            <a href="{{ route('customer.facilities') }}" class="{{ $textStyle }} {{ Request::is('customer/facilities*') ? $activeClass : $inactiveClass }}">
                Fasilitas
            </a>
            
            @auth
                <a href="{{ route('customer.history') }}" class="{{ $textStyle }} {{ Request::is('customer/history*') ? $activeClass : $inactiveClass }}">
                    Riwayat
                </a>
            @endauth
        </div>

        <div class="flex items-center gap-4">
            @guest
                <a href="{{ route('login') }}" class="text-[13px] font-bold uppercase tracking-widest text-gray-700 hover:text-[#C5A059] px-4 transition-all">
                    Log in
                </a>
                <a href="{{ route('register') }}" class="bg-[#1A1A1A] text-[#C5A059] px-8 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest hover:bg-[#C5A059] hover:text-white transition-all shadow-lg active:scale-95">
                    Register
                </a>
            @else
                <a href="{{ route('customer.dashboard') }}" class="bg-[#C5A059] text-white px-8 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest hover:bg-[#1A1A1A] transition-all shadow-md active:scale-95">
                    Dashboard
                </a>
                
                <form action="{{ route('logout') }}" method="POST" class="ml-2">
                    @csrf
                    <button type="submit" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-rose-100 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Logout">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            @endguest
        </div>
    </div>
</nav>

    <div class="max-w-7xl mx-auto px-8 pt-20 pb-10">
        <div class="text-center">
            <h2 class="text-[#C5A059] text-[11px] font-black uppercase tracking-[0.6em] mb-4">Luxurious Living</h2>
            <h1 class="text-5xl md:text-7xl font-serif text-[#1A1A1A] italic leading-tight">Temukan Ruang Istirahat Anda</h1>
            <p class="mt-6 text-gray-400 font-medium tracking-wide">Pilihan kamar eksklusif dengan standar kenyamanan bintang lima.</p>
            <div class="mt-10 w-24 h-[1px] bg-[#C5A059] mx-auto opacity-30"></div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-8 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($rooms as $room)
            <div class="room-card group bg-white rounded-[3rem] overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.03)] hover:shadow-2xl transition-all duration-700 border border-gray-100">
                
                <div class="relative overflow-hidden h-80">
                    @if($room->image)
                       <img src="{{ asset('images/rooms/' . $room->image) }}" alt="{{ $room->room_type }}" class="room-image w-full h-full object-cover transition duration-1000">
                    @else
                        <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=1000&auto=format&fit=crop" class="room-image w-full h-full object-cover transition duration-1000">
                    @endif
                    <div class="absolute top-6 left-6">
                        <span class="bg-white/90 backdrop-blur-sm text-[#1A1A1A] text-[9px] font-black uppercase tracking-widest px-5 py-2 rounded-full shadow-sm">
                            {{ $room->room_type }}
                        </span>
                    </div>
                </div>

                <div class="p-10">
                    <h3 class="text-2xl font-serif font-bold text-[#1A1A1A] italic group-hover:text-[#C5A059] transition-colors mb-3">
                        {{ $room->room_type }} Room
                    </h3>
                    
                    <div class="flex gap-4 mb-6">
                        <span class="text-[9px] text-gray-400 font-bold uppercase tracking-widest flex items-center gap-1">
                            <svg class="w-3 h-3 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"></path></svg>
                            King Bed
                        </span>
                        <span class="text-[9px] text-gray-400 font-bold uppercase tracking-widest flex items-center gap-1">
                            <svg class="w-3 h-3 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"></path></svg>
                            Free WiFi
                        </span>
                    </div>

                    <p class="text-gray-400 text-xs leading-relaxed mb-8 line-clamp-2">
                        {{ $room->description }}
                    </p>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50">
                        <div>
                            <span class="text-[9px] text-gray-400 uppercase font-black tracking-widest block mb-1">Mulai Dari</span>
                            <span class="text-[#C5A059] font-black text-2xl italic tracking-tight">
                                Rp {{ number_format($room->price, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <a href="{{ route('customer.booking', ['room_id' => $room->id]) }}" 
                           class="bg-[#1A1A1A] text-white w-14 h-14 rounded-2xl flex items-center justify-center hover:bg-[#C5A059] transition-all shadow-xl active:scale-95 group/btn">
                           <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#C5A059] group-hover/btn:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                           </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer class="bg-white border-t border-gray-100 py-12 text-center">
        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.5em]">© 2026 Grand Hotel Luxury Experience</p>
    </footer>

</body>
</html>