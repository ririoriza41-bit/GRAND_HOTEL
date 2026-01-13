@extends('layouts.app')

@section('content')
<div class="bg-[#FDFCF0] min-h-screen py-12">
    <div class="max-w-5xl mx-auto px-4">
        
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-serif text-[#1A1A1A] mb-2 italic">Riwayat Reservasi</h1>
                <p class="text-gray-500 font-medium uppercase text-[10px] tracking-[0.3em]">Pantau seluruh perjalanan menginap Anda</p>
            </div>
            <a href="{{ route('customer.rooms') }}" class="bg-[#1A1A1A] text-[#C5A059] px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:shadow-xl transition-all">
                Pesan Kamar Baru
            </a>
        </div>

        <div class="space-y-6">
            @forelse($bookings as $booking)
                @php
                    $checkIn = \Carbon\Carbon::parse($booking->check_in);
                    $checkOut = \Carbon\Carbon::parse($booking->check_out);
                    $duration = $checkIn->diffInDays($checkOut) ?: 1;
                    
                    // PERBAIKAN: Cek keberadaan data kamar sebelum menghitung harga
                    $roomPrice = $booking->room ? $booking->room->price : 0;
                    $totalHarga = $roomPrice * $duration;
                @endphp

                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                        
                        <div class="flex items-center gap-6 w-full md:w-auto">
                            <div class="w-20 h-20 rounded-3xl bg-[#FDFCF0] flex flex-col items-center justify-center border border-gray-50 group-hover:bg-[#1A1A1A] transition-colors duration-500">
                                <span class="text-[10px] font-black text-gray-400 group-hover:text-[#C5A059] uppercase">{{ $checkIn->format('M') }}</span>
                                <span class="text-2xl font-black text-[#1A1A1A] group-hover:text-white">{{ $checkIn->format('d') }}</span>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-[#1A1A1A] text-xl uppercase tracking-tight">
                                    {{ $booking->room ? $booking->room->room_type : 'Kamar Telah Dihapus' }}
                                </h3>
                                <div class="flex items-center gap-3 mt-1">
                                    <span class="text-xs text-gray-400 font-medium italic">{{ $duration }} Malam</span>
                                    <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                                    <span class="text-xs text-[#C5A059] font-bold">
                                        @if($booking->room)
                                            Rp {{ number_format($totalHarga, 0, ',', '.') }}
                                        @else
                                            <span class="text-gray-400 italic font-normal">Harga tidak tersedia</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-8 w-full md:w-auto justify-between md:justify-end border-t md:border-t-0 pt-6 md:pt-0">
                            <div class="text-right">
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Status</p>
                                @if($booking->status == 'confirmed')
                                    <span class="text-emerald-600 font-black text-xs uppercase italic tracking-widest">Lunas & Terverifikasi</span>
                                @elseif($booking->proof)
                                    <span class="text-amber-600 font-black text-xs uppercase italic tracking-widest">Menunggu Validasi</span>
                                @else
                                    <span class="text-rose-500 font-black text-xs uppercase italic tracking-widest animate-pulse">Menunggu Pembayaran</span>
                                @endif
                            </div>

                            <a href="{{ route('customer.invoice', $booking->id) }}" 
                               class="flex items-center gap-3 bg-[#FDFCF0] border border-gray-100 px-6 py-4 rounded-2xl group-hover:bg-[#1A1A1A] transition-all duration-500">
                                <span class="text-[10px] font-black uppercase tracking-widest text-[#1A1A1A] group-hover:text-[#C5A059]">Lihat Invoice</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#C5A059]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

            @empty
                <div class="bg-white rounded-[3rem] p-20 text-center border border-dashed border-gray-200">
                    <div class="text-5xl mb-6">🧳</div>
                    <h3 class="text-xl font-bold text-gray-800">Belum ada petualangan.</h3>
                    <p class="text-gray-400 text-sm mt-2">Daftar pesanan Anda akan muncul di sini setelah Anda memesan kamar.</p>
                    <a href="{{ route('customer.rooms') }}" class="inline-block mt-8 text-[#C5A059] font-black text-xs uppercase tracking-[0.2em] border-b-2 border-[#C5A059]/20 hover:border-[#C5A059] transition-all pb-1">Mulai Reservasi &rarr;</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection