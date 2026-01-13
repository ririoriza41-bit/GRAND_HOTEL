<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Reservasi - Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-[#FDFCF0] font-['Inter']">

    <div class="max-w-6xl mx-auto px-6 py-12">
        <a href="{{ route('customer.rooms') }}" class="text-gray-500 hover:text-[#C5A059] flex items-center mb-8 transition group">
            <span class="mr-2 group-hover:-translate-x-1 transition-transform">←</span> Kembali ke Katalog Kamar
        </a>

        {{-- Proteksi: Jika variabel $room tidak ada --}}
        @if(!isset($room))
            <div class="bg-red-50 border border-red-200 text-red-700 px-8 py-6 rounded-3xl text-center">
                <h2 class="text-2xl font-bold mb-2">Kamar Tidak Ditemukan</h2>
                <p>Silakan pilih kamar kembali dari katalog untuk melanjutkan pemesanan.</p>
                <a href="{{ route('customer.rooms') }}" class="inline-block mt-4 bg-red-600 text-white px-6 py-2 rounded-xl">Lihat Kamar</a>
            </div>
        @else

        {{-- Tampilkan Error Validasi (Penting untuk menghindari Error 419) --}}
        @if ($errors->any())
            <div class="mb-8 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-xl">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h1 class="text-4xl font-serif text-[#1A1A1A] mb-8 italic">Detail Reservasi</h1>
                
                <form action="{{ route('booking.store') }}" method="POST" class="space-y-8">
                    @csrf
                    {{-- Pastikan room_id terkirim --}}
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    
                    {{-- Hidden input untuk promo jika ada --}}
                    @if(request('promo') == 'DELUXE25' && $room->room_type == 'Deluxe')
                        <input type="hidden" name="promo_code" value="DELUXE25">
                    @endif

                    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold mb-6 flex items-center">
                            <span class="w-2 h-6 bg-[#C5A059] mr-3 rounded-full"></span> Informasi Tamu
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-400 mb-2 tracking-widest">Nama Lengkap</label>
                                <input type="text" value="{{ Auth::user()->name }}" readonly 
                                    class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-500 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-400 mb-2 tracking-widest">Alamat Email</label>
                                <input type="email" value="{{ Auth::user()->email }}" readonly 
                                    class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-500 cursor-not-allowed">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold uppercase text-gray-400 mb-2 tracking-widest">Nomor Telepon (WhatsApp)</label>
                                <input type="text" name="phone" placeholder="+62 812..." required 
                                    class="w-full px-5 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C5A059] outline-none transition">
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold mb-6 flex items-center">
                            <span class="w-2 h-6 bg-[#C5A059] mr-3 rounded-full"></span> Detail Kunjungan
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-400 mb-2 tracking-widest">Check-In</label>
                                <input type="date" name="check_in" min="{{ date('Y-m-d') }}" required 
                                    class="w-full px-5 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C5A059] outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-400 mb-2 tracking-widest">Check-Out</label>
                                <input type="date" name="check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required 
                                    class="w-full px-5 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C5A059] outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold uppercase text-gray-400 mb-2 tracking-widest">Catatan Tambahan (Opsional)</label>
                                <textarea name="note" rows="3" placeholder="Contoh: Minta kamar di lantai atas, alergi makanan, dll." 
                                    class="w-full px-5 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C5A059] outline-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#1A1A1A] text-[#C5A059] py-5 rounded-2xl font-bold text-lg hover:bg-[#2d2d2d] transition-all shadow-xl tracking-[0.2em]">
                        KONFIRMASI PEMESANAN
                    </button>
                </form>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 overflow-hidden sticky top-8">
                    {{-- Path Gambar Terkoneksi ke folder public/images/rooms/ --}}
                    <img src="{{ asset('images/rooms/' . $room->image) }}" 
                         class="w-full h-56 object-cover" alt="{{ $room->room_type }}">
                    
                    <div class="p-8">
                        <h3 class="text-2xl font-serif text-[#1A1A1A] mb-2 italic">{{ $room->room_type }}</h3>
                        <p class="text-gray-400 text-sm mb-6">WiFi Gratis • Layanan 24 Jam • Sarapan</p>
                        
                        <div class="space-y-4 border-t border-gray-50 pt-6">
                            @php
                                $isPromo = (request('promo') == 'DELUXE25' && $room->room_type == 'Deluxe');
                                $discount = $isPromo ? 0.25 : 0;
                                $priceAfterDiscount = $room->price * (1 - $discount);
                                $tax = $priceAfterDiscount * 0.1;
                                $total = $priceAfterDiscount + $tax;
                            @endphp

                            <div class="flex justify-between text-gray-600">
                                <span class="text-sm">Harga per Malam</span>
                                <div class="text-right">
                                    @if($isPromo)
                                        <span class="text-xs line-through text-red-400 block">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                        <span class="font-bold text-green-600">Rp {{ number_format($priceAfterDiscount, 0, ',', '.') }}</span>
                                    @else
                                        <span class="font-bold">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex justify-between text-gray-600">
                                <span class="text-sm">Pajak & Layanan (10%)</span>
                                <span class="font-bold">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>

                            @if($isPromo)
                                <div class="bg-green-50 p-3 rounded-xl border border-green-100 flex justify-between items-center text-green-700">
                                    <span class="text-[10px] font-bold uppercase tracking-widest italic">Promo: DELUXE25</span>
                                    <span class="text-xs font-bold">-25% OFF</span>
                                </div>
                            @endif

                            <hr class="border-dashed">
                            <div class="flex justify-between items-center text-xl font-bold text-[#1A1A1A]">
                                <span>Total Bayar</span>
                                <span class="text-[#C5A059]">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="mt-8 p-4 bg-amber-50 rounded-2xl border border-amber-100 border-dashed">
                            <p class="text-[11px] text-amber-700 leading-relaxed italic text-center">
                                * Pembayaran dilakukan saat Anda tiba di hotel atau melalui konfirmasi Admin nantinya.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

</body>
</html>