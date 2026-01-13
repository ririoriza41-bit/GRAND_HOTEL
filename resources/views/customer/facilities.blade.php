<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <title>Fasilitas & Layanan - Grand Hotel</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .modal-active { overflow: hidden; }
        /* Custom Scrollbar untuk Modal Menu */
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #C5A059; border-radius: 10px; }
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

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-center max-w-2xl mx-auto mb-20">
            <p class="text-[#C5A059] text-[10px] font-black uppercase tracking-[0.5em] mb-4">World Class Amenities</p>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-[#1A1A1A] mb-6 italic">Fasilitas Eksklusif</h2>
            <p class="text-gray-500 leading-relaxed text-sm">Setiap fasilitas dirancang untuk memberikan kenyamanan maksimal selama Anda menginap di Grand Hotel.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            
            <div class="group bg-white rounded-[2.5rem] overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.03)] border border-gray-100">
                <div class="h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                </div>
                <div class="p-8 text-center">
                    <h3 class="text-xl font-serif font-bold text-[#1A1A1A] mb-2 italic">Infinity Pool</h3>
                    <p class="text-gray-400 text-[11px] mb-6 leading-relaxed px-4">Berenang dengan pemandangan cakrawala yang menakjubkan.</p>
                    <span class="text-[9px] font-black uppercase tracking-widest text-[#C5A059] bg-[#C5A059]/5 px-4 py-2 rounded-full">Buka: 06:00 - 20:00</span>
                </div>
            </div>

            <div class="group bg-white rounded-[2.5rem] overflow-hidden shadow-[0_25px_60px_rgba(197,160,89,0.1)] border-2 border-[#C5A059]/20 transform hover:-translate-y-2 transition-all duration-500">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                </div>
                <div class="p-8 text-center">
                    <h3 class="text-xl font-serif font-bold text-[#1A1A1A] mb-2 italic">Royal Wellness Spa</h3>
                    <p class="text-gray-400 text-[11px] mb-6 leading-relaxed px-4">Pulihkan energi Anda dengan perawatan spa premium kami.</p>
                    <button onclick="toggleSpaModal()" class="w-full bg-[#1A1A1A] text-[#C5A059] py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-[#C5A059] hover:text-white transition-all shadow-xl active:scale-95">
                        Booking Layanan
                    </button>
                </div>
            </div>

            <div class="group bg-white rounded-[2.5rem] overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.03)] border border-gray-100">
                <div class="h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                </div>
                <div class="p-8 text-center">
                    <h3 class="text-xl font-serif font-bold text-[#1A1A1A] mb-2 italic">The G-Restaurant</h3>
                    <p class="text-gray-400 text-[11px] mb-6 leading-relaxed px-4">Sajian kuliner internasional dari Chef terbaik kami.</p>
                    <button onclick="toggleMenuModal()" class="inline-block text-[10px] font-black uppercase tracking-widest text-[#C5A059] bg-[#C5A059]/5 px-6 py-3 rounded-xl hover:bg-[#C5A059] hover:text-white transition cursor-pointer">
                        Lihat Menu →
                    </button>
                </div>
            </div>
        </div>
    </main>

    <div id="spaModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-[#1A1A1A]/80 backdrop-blur-sm" onclick="toggleSpaModal()"></div>
        <div class="bg-white w-full max-w-lg rounded-[3rem] overflow-hidden shadow-2xl relative z-10 border border-gray-100">
            <div class="bg-[#1A1A1A] p-8 text-center">
                <h3 class="text-[#C5A059] font-serif text-2xl italic mb-2">Reservasi Spa</h3>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.3em]">Royal Wellness Experience</p>
            </div>
            <form class="p-10 space-y-6">
                <div>
                    <label class="text-[9px] font-black uppercase tracking-widest text-gray-400 block mb-2">Pilih Layanan</label>
                    <select class="w-full bg-gray-50 border border-gray-100 px-6 py-4 rounded-2xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C5A059]/20">
                        <option>Aromatherapy Massage (60 Menit)</option>
                        <option>Traditional Javanese Spa (90 Menit)</option>
                        <option>Facial & Skin Rejuvenation</option>
                    </select>
                </div>
                <button type="button" onclick="sendToWhatsapp()" class="w-full bg-[#C5A059] text-white py-5 rounded-[2rem] font-black text-xs uppercase tracking-[0.3em] hover:bg-[#1A1A1A] transition-all">
    Konfirmasi via WhatsApp
</button>
            </form>
        </div>
    </div>

    <div id="menuModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-[#1A1A1A]/80 backdrop-blur-sm" onclick="toggleMenuModal()"></div>
        <div class="bg-white w-full max-w-2xl rounded-[3rem] overflow-hidden shadow-2xl relative z-10 border border-gray-100 flex flex-col max-h-[90vh]">
            
            <div class="bg-[#C5A059] p-8 text-center relative">
                <button onclick="toggleMenuModal()" class="absolute top-6 right-6 text-white/50 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
                <h3 class="text-white font-serif text-3xl italic mb-1">The G-Restaurant Menu</h3>
                <p class="text-white/70 text-[9px] font-black uppercase tracking-[0.4em]">Fine Dining Selection</p>
            </div>

            <div class="p-10 overflow-y-auto custom-scroll space-y-10">
                
                <div>
                    <h4 class="text-[#C5A059] text-[10px] font-black uppercase tracking-[0.3em] mb-6 border-b border-gray-100 pb-2">Starters & Appetizers</h4>
                    <div class="space-y-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h5 class="text-sm font-bold text-[#1A1A1A]">Truffle Mushroom Soup</h5>
                                <p class="text-[11px] text-gray-400 mt-1 italic">Creamy forest mushroom with white truffle oil & garlic bread.</p>
                            </div>
                            <span class="text-[#C5A059] font-bold text-sm">Rp 85k</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h5 class="text-sm font-bold text-[#1A1A1A]">Classic Caesar Salad</h5>
                                <p class="text-[11px] text-gray-400 mt-1 italic">Romaine lettuce, parmesan flakes, and herb croutons.</p>
                            </div>
                            <span class="text-[#C5A059] font-bold text-sm">Rp 75k</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="text-[#C5A059] text-[10px] font-black uppercase tracking-[0.3em] mb-6 border-b border-gray-100 pb-2">Signature Main Course</h4>
                    <div class="space-y-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h5 class="text-sm font-bold text-[#1A1A1A]">Wagyu Ribeye MB9+</h5>
                                <p class="text-[11px] text-gray-400 mt-1 italic">Grilled wagyu with potato dauphinoise & red wine reduction.</p>
                            </div>
                            <span class="text-[#C5A059] font-bold text-sm">Rp 450k</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h5 class="text-sm font-bold text-[#1A1A1A]">Lobster Thermidor</h5>
                                <p class="text-[11px] text-gray-400 mt-1 italic">Atlantic lobster with creamy mustard sauce & melted gruyere.</p>
                            </div>
                            <span class="text-[#C5A059] font-bold text-sm">Rp 380k</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="text-[#C5A059] text-[10px] font-black uppercase tracking-[0.3em] mb-6 border-b border-gray-100 pb-2">Premium Drinks</h4>
                    <div class="space-y-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h5 class="text-sm font-bold text-[#1A1A1A]">Grand Gold Mocktail</h5>
                                <p class="text-[11px] text-gray-400 mt-1 italic">Pineapple, passion fruit, and edible gold flakes.</p>
                            </div>
                            <span class="text-[#C5A059] font-bold text-sm">Rp 65k</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="p-8 border-t border-gray-50 text-center">
                <p class="text-[10px] text-black-400 italic italic">Tersedia untuk In-Room Dining. Hubungi 0812134 untuk pesanan.</p>
            </div>
        </div>
    </div>

   <script>
    function toggleSpaModal() {
        const modal = document.getElementById('spaModal');
        modal.classList.toggle('hidden');
    }

    function sendToWhatsapp() {
        // Ambil data layanan dari select menggunakan ID
        const serviceElement = document.getElementById('spa_service');
        const layanan = serviceElement ? serviceElement.value : "Layanan tidak terpilih";
        
        // Buat pesan teks
        const pesan = `Halo Resepsionis Grand Hotel,%0A%0ASaya ingin melakukan reservasi layanan Spa:%0A- *Layanan:* ${layanan}%0A%0AMohon info ketersediaan waktunya. Terima kasih.`;
        
        // Ganti nomor ini dengan nomor WA Admin Anda (Gunakan format 62...)
        const nomorWA = "6289516009620"; 
        
        // Buka link WhatsApp
        window.open(`https://wa.me/${nomorWA}?text=${pesan}`, '_blank');
    }
</script>

    <footer class="py-12 text-center">
        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.4em]">© 2026 Grand Hotel Luxury Experience</p>
    </footer>
</body>
</html>