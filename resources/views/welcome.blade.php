@extends('layouts.app')

@section('content')
<div class="bg-[#FDFCF0] min-h-screen">
    <header class="relative h-[90vh] flex items-center justify-center text-center text-white overflow-hidden">
        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80" 
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 scale-105 hover:scale-100" alt="Grand Hotel Luxury">
        <div class="absolute inset-0 bg-black/40"></div>
        
        <div class="relative z-10 px-4">
            <span class="uppercase tracking-[0.5em] text-[10px] md:text-xs mb-4 block font-black text-[#C5A059]">The Art of Luxury Living</span>
            <h1 class="text-5xl md:text-8xl font-serif mb-6 italic">Nikmati Kemewahan Sejati</h1>
            <p class="text-sm md:text-lg mb-10 max-w-2xl mx-auto font-light tracking-wide opacity-90">
                Pengalaman menginap tak terlupakan dengan pelayanan bintang lima di jantung kota.
            </p>
            <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                <a href="{{ route('customer.rooms') }}" class="bg-[#C5A059] text-white px-10 py-4 rounded-full text-[10px] font-black uppercase tracking-[0.2em] hover:bg-white hover:text-[#1A1A1A] transition-all duration-500 shadow-xl">
                    Lihat Kamar
                </a>
                <a href="{{ route('register') }}" class="border border-white/50 text-white px-10 py-4 rounded-full text-[10px] font-black uppercase tracking-[0.2em] hover:bg-white/10 transition-all duration-500 backdrop-blur-sm">
                    Daftar Member
                </a>
            </div>
        </div>
    </header>

    <div class="max-w-6xl mx-auto -mt-20 relative z-30 px-4">
        <div class="bg-white p-6 md:p-8 shadow-[0_20px_60px_rgba(0,0,0,0.15)] rounded-[2.5rem] border border-gray-100">
            <form action="{{ route('customer.rooms') }}" method="GET" class="flex flex-col md:flex-row items-end gap-6">
                <div class="flex-1 w-full grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase text-[#C5A059] tracking-widest ml-1">Check In</label>
                        <div class="relative bg-gray-50 rounded-2xl p-4 border border-gray-100">
                            <input type="date" name="check_in" required class="w-full bg-transparent text-sm font-bold focus:outline-none text-[#1A1A1A]">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase text-[#C5A059] tracking-widest ml-1">Check Out</label>
                        <div class="relative bg-gray-50 rounded-2xl p-4 border border-gray-100">
                            <input type="date" name="check_out" required class="w-full bg-transparent text-sm font-bold focus:outline-none text-[#1A1A1A]">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase text-[#C5A059] tracking-widest ml-1">Tamu</label>
                        <div class="relative bg-gray-50 rounded-2xl p-4 border border-gray-100">
                            <select name="guests" class="w-full bg-transparent text-sm font-bold focus:outline-none appearance-none text-[#1A1A1A]">
                                <option value="1">1 Orang</option>
                                <option value="2">2 Orang</option>
                                <option value="4">4 Orang (Family)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-auto">
                    <button type="submit" class="w-full bg-[#1A1A1A] text-[#C5A059] px-12 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-[#C5A059] hover:text-white transition-all shadow-lg">
                        Cek Ketersediaan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <section class="py-24 max-w-7xl mx-auto px-4" id="rooms">
        <div class="flex flex-col md:flex-row justify-between items-center md:items-end mb-16 gap-4 text-center md:text-left">
            <div>
                <span class="text-[#C5A059] text-xs font-black uppercase tracking-[0.4em]">Signature Collection</span>
                <h2 class="text-4xl md:text-5xl font-serif italic text-[#1A1A1A] mt-2">Pilihan Kamar Terbaik</h2>
            </div>
            <a href="{{ route('customer.rooms') }}" class="group text-[#1A1A1A] font-black text-xs uppercase tracking-widest border-b-2 border-[#C5A059] pb-2 hover:text-[#C5A059] transition-all">
                Lihat Semua Katalog <span class="inline-block transition-transform group-hover:translate-x-2">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @forelse($rooms as $room)
                <div class="group">
                    <div class="relative h-[450px] overflow-hidden rounded-[2.5rem] shadow-2xl mb-8">
                        <img src="{{ asset('images/rooms/' . $room->image) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110" onerror="this.src='https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-end p-10">
                            <a href="{{ route('customer.rooms') }}" class="bg-white text-black w-full py-4 rounded-2xl text-center font-black text-[10px] uppercase tracking-widest hover:bg-[#C5A059] hover:text-white transition-colors">
                                Lihat Detail Kamar
                            </a>
                        </div>
                    </div>
                    <div class="px-2">
                        <h3 class="text-2xl font-serif italic text-[#1A1A1A]">{{ $room->room_type }}</h3>
                        <div class="flex items-center justify-between mt-3">
                            <p class="text-[#C5A059] font-black text-sm tracking-widest">IDR {{ number_format($room->price, 0, ',', '.') }}</p>
                            <span class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Per Malam</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-20 border-2 border-dashed border-gray-200 rounded-[3rem]">
                    <p class="text-gray-400 font-serif italic">Belum ada data kamar tersedia.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="bg-[#1A1A1A] py-32 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-[#C5A059]/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <span class="text-[#C5A059] text-6xl font-serif opacity-50 block mb-6">“</span>
            <p class="text-white text-2xl md:text-3xl font-serif italic leading-relaxed mb-10">
                "Setiap sudut Grand Hotel memancarkan kemewahan. Dari pelayanan hingga kenyamanan tempat tidur, semuanya melebihi ekspektasi saya. Benar-benar standar baru dalam hospitality."
            </p>
            <div class="flex flex-col items-center gap-4">
                <div class="w-12 h-[2px] bg-[#C5A059]"></div>
                <h4 class="text-[#C5A059] text-xs font-black uppercase tracking-[0.3em]">Alexander Rivera, Member Exclusive</h4>
            </div>
        </div>
    </section>

    <section class="py-24 text-center">
        <div class="max-w-2xl mx-auto px-4">
            <h2 class="text-[#1A1A1A] font-serif italic text-3xl mb-6">Siap Menikmati Kemewahan?</h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-10 px-10">
                Pesan kamar Anda hari ini dan jadilah bagian dari eksklusivitas Grand Hotel. Kami siap menyambut kedatangan Anda.
            </p>
            <a href="{{ route('customer.rooms') }}" class="inline-block bg-[#1A1A1A] text-white px-12 py-5 rounded-full text-[10px] font-black uppercase tracking-[0.3em] hover:bg-[#C5A059] transition-all shadow-xl">
                Mulai Reservasi Sekarang
            </a>
        </div>
    </section>

    <footer class="bg-white py-16 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-10">
                <div class="text-center md:text-left">
                    <h2 class="text-2xl font-serif italic text-[#1A1A1A]">Grand Hotel</h2>
                    <p class="text-[#C5A059] text-[9px] font-black uppercase tracking-[0.4em] mt-1">Luxury Experience</p>
                </div>
                <div class="flex flex-wrap justify-center gap-10">
                    <a href="{{ route('customer.rooms') }}" class="text-gray-400 hover:text-[#1A1A1A] text-[10px] font-black uppercase tracking-widest transition-colors">Cari Kamar</a>
                    <a href="{{ route('customer.facilities') }}" class="text-gray-400 hover:text-[#1A1A1A] text-[10px] font-black uppercase tracking-widest transition-colors">Fasilitas</a>
                    <a href="#" class="text-gray-400 hover:text-[#1A1A1A] text-[10px] font-black uppercase tracking-widest transition-colors">Hubungi Kami</a>
                </div>
                <p class="text-gray-300 text-[9px] font-bold uppercase tracking-widest">© 2026 Grand Hotel All Rights Reserved</p>
            </div>
        </div>
    </footer>
</div>
@endsection