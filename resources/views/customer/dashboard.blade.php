@extends('layouts.app')

@section('content')
<div class="bg-[#FDFCF0] min-h-screen">
    <main class="max-w-7xl mx-auto px-4 py-10">
        <section class="mb-12">
            <h1 class="text-4xl font-serif text-[#1A1A1A] mb-2">
                Selamat Datang Kembali, {{ Auth::user()->name }}!
            </h1>
            <p class="text-gray-500 font-medium">Temukan kenyamanan terbaik untuk istirahat Anda berikutnya di Grand Hotel.</p>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2 space-y-10">
                
                <div class="relative h-64 rounded-3xl overflow-hidden shadow-2xl group">
                    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1000&q=80" 
                         class="absolute inset-0 w-full h-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#1A1A1A] to-transparent flex items-center p-10">
                        <div class="text-white">
                            <span class="bg-[#C5A059] px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Member Exclusive</span>
                            <h2 class="text-3xl font-serif mt-3 italic">Diskon 25% untuk <br> Kamar Deluxe</h2>
                            <div class="mt-5">
                                <a href="https://wa.me/085225252692" 
   class="inline-block bg-white text-[#1A1A1A] px-8 py-3 rounded-full font-black text-xs uppercase tracking-widest hover:bg-[#C5A059] hover:text-white transition-all shadow-lg">
   TANYA PROMO VIA WHATSAPP
</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-[#1A1A1A] mb-6 flex items-center uppercase tracking-widest text-sm">
                        <span class="w-8 h-[2px] bg-[#C5A059] mr-3"></span> Rekomendasi Kamar
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        @foreach($recommendedRooms as $room)
                        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100">
                            <img src="{{ asset('images/rooms/' . $room->image) }}" 
                                 class="h-48 w-full object-cover rounded-t-3xl" 
                                 alt="{{ $room->room_type }}"
                                 onerror="this.src='https://placehold.co/600x400?text=Kamar+Hotel'">
                            <div class="p-6">
                                <h4 class="font-bold text-lg text-gray-900">{{ $room->room_type }}</h4>
                                <p class="text-gray-500 text-sm mt-1">Rp {{ number_format($room->price, 0, ',', '.') }}/malam</p>
                                
                                <a href="{{ route('customer.booking', ['room_id' => $room->id]) }}" 
                                   class="mt-4 block text-center py-2 bg-gray-900 text-white rounded-xl text-sm font-bold">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4 uppercase text-xs tracking-widest">Status Pesanan Aktif</h3>
                    
                    @if($activeBooking && $activeBooking->room)
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-500">
                                <span>🛎️</span>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">{{ $activeBooking->room->room_type }}</p>
                                <p class="text-sm text-gray-500">Status: 
                                    <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase 
                                        {{ $activeBooking->status == 'confirmed' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                                        {{ $activeBooking->status }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('customer.history') }}" class="block text-center mt-4 text-xs font-bold text-[#C5A059] hover:underline">LIHAT DETAIL →</a>
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-400 text-sm italic">Belum ada pesanan aktif</p>
                            <a href="{{ route('customer.rooms') }}" class="text-[#C5A059] font-bold text-xs mt-2 block hover:underline">CARI KAMAR SEKARANG →</a>
                        </div>
                    @endif
                </div>

                <div class="bg-[#1A1A1A] p-8 rounded-[2.5rem] text-white shadow-2xl relative overflow-hidden border border-white/5">
                    <div class="relative z-10">
                        <h3 class="font-serif text-xl text-[#C5A059] italic">Butuh Bantuan?</h3>
                        <p class="text-gray-400 text-xs mt-3 leading-relaxed font-medium">Layanan Concierge Grand Hotel siap membantu Anda 24 jam sehari.</p>
                        <div class="mt-8 flex items-center space-x-4 bg-white/5 p-4 rounded-2xl border border-white/10">
                            <span class="text-xl">📞</span>
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold text-[#C5A059] uppercase tracking-widest">Official Support</span>
                                <span class="font-black text-sm tracking-widest">021-555-888</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-[#C5A059] opacity-10 rounded-full"></div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection