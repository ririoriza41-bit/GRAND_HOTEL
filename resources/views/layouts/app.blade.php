<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grand Hotel - Luxury Experience</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #FDFCF0; 
        }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="text-[#1A1A1A]">
    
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

    <main>
        @yield('content')
    </main>

    <footer class="py-12 bg-white border-t border-gray-100 text-center mt-20">
        <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.4em]">&copy; 2024 Grand Hotel Management. All Rights Reserved.</p>
    </footer>

</body>
</html>