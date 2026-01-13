<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <title>Invoice #{{ $booking->id }}</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; background: white; }
            .max-w-3xl { max-width: 100%; border: none; shadow: none; }
            .bg-gray-50 { background-color: transparent !important; border: 1px solid #eee; }
        }
    </style>
</head>
<body class="bg-[#FDFCF0] py-12 px-4">

    @php
        $checkIn = \Carbon\Carbon::parse($booking->check_in);
        $checkOut = \Carbon\Carbon::parse($booking->check_out);
        $duration = $checkIn->diffInDays($checkOut);
        if($duration <= 0) $duration = 1; 
        
        // Gunakan total_price dari database agar akurat dengan diskon
        $totalHarga = $booking->total_price;
    @endphp

    <div class="max-w-3xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 px-2 no-print">
            <a href="{{ route('customer.dashboard') }}" 
               class="group flex items-center gap-3 bg-white border border-gray-200 px-6 py-3 rounded-2xl shadow-sm hover:bg-[#1A1A1A] transition-all duration-300">
                <span class="text-[#C5A059] group-hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </span>
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-gray-500 group-hover:text-white transition-colors">Kembali ke Dashboard</span>
            </a>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">Grand Hotel Luxury</p>
        </div>

        <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_rgba(0,0,0,0.05)] overflow-hidden border border-gray-100">
            
            @if(session('payment_success'))
            <div class="bg-emerald-500 text-white p-4 text-center font-bold tracking-widest text-xs uppercase no-print">
                {{ session('payment_success') }}
            </div>
            @endif

            <div class="p-12">
                <div class="flex justify-between items-start mb-12">
                    <div>
                        <h1 class="text-[#C5A059] text-3xl font-serif font-bold tracking-tighter italic">Grand Hotel</h1>
                        <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.3em] mt-1">Official Reservation Invoice</p>
                    </div>
                    <div class="text-right">
                        <p class="font-extrabold text-[#1A1A1A] text-lg tracking-tight">#INV-{{ $booking->id }}{{ date('Ymd') }}</p>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">{{ $booking->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8 mb-10 border-y border-gray-50 py-10">
                    <div>
                        <p class="text-[9px] uppercase font-black text-[#C5A059] tracking-[0.2em] mb-3">Detail Tamu</p>
                        <p class="font-extrabold text-[#1A1A1A] text-lg">{{ $booking->user->name }}</p>
                        <p class="text-gray-500 text-sm font-medium mt-1">{{ $booking->phone }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] uppercase font-black text-[#C5A059] tracking-[0.2em] mb-3">Detail Kamar</p>
                        <p class="font-extrabold text-[#1A1A1A] text-lg uppercase">{{ $booking->room->room_type }}</p>
                        <p class="text-gray-500 text-sm font-medium mt-1 italic font-semibold">Rp {{ number_format($booking->room->price, 0, ',', '.') }} / malam</p>
                    </div>
                </div>

                {{-- INSTRUKSI BAYAR: Hanya tampil jika BELUM upload bukti dan TIDAK ditolak --}}
                @if(!$booking->proof && strtolower($booking->status) != 'cancelled')
                <div class="mb-12 bg-[#1A1A1A] rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden no-print">
                    <div class="relative z-10">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-[#C5A059] text-[10px] font-black uppercase tracking-[0.4em]">Instruksi Pembayaran</h3>
                            <span class="bg-rose-500 text-white text-[9px] font-black px-3 py-1 rounded-full uppercase">Belum Dibayar</span>
                        </div>
                        
                        <div class="flex flex-col md:flex-row gap-8 items-center justify-between">
                            <div class="space-y-3 w-full md:w-auto text-center md:text-left">
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Bank Mandiri (Transfer)</p>
                                <div class="flex items-center justify-center md:justify-start gap-4">
                                    <p id="norek" class="text-3xl font-black tracking-[0.15em] text-white">123-000-456-7890</p>
                                    <button onclick="copyToClipboard()" class="group flex items-center gap-2 bg-white/10 hover:bg-[#C5A059] px-3 py-2 rounded-xl transition-all duration-300">
                                        <span id="copyText" class="text-[9px] font-black uppercase tracking-widest group-hover:text-white">Salin</span>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-400 font-medium italic">a/n Grand Hotel Luxury Group</p>
                            </div>
                            <div class="text-right hidden md:block">
                                <div class="bg-white/10 p-5 rounded-3xl border border-white/10">
                                    <p class="text-[9px] text-[#C5A059] font-black uppercase mb-1 tracking-widest">Total Bayar</p>
                                    <p class="text-2xl font-black italic tracking-tight text-white">Rp {{ number_format($totalHarga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <table class="w-full mb-10">
                    <thead>
                        <tr class="text-left text-gray-400 text-[10px] font-black uppercase tracking-widest border-b border-gray-50">
                            <th class="pb-6">Deskripsi Layanan</th>
                            <th class="pb-6">Durasi</th>
                            <th class="pb-6 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr class="text-[#1A1A1A]">
                            <td class="py-6 font-bold uppercase text-sm tracking-tight italic">Stay at {{ $booking->room->room_type }} Room</td>
                            <td class="py-6 text-sm font-semibold text-gray-500">{{ $duration }} Malam</td>
                            <td class="py-6 text-right font-black text-[#1A1A1A] text-lg">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="bg-gray-50 p-8 rounded-[2rem] border border-gray-100">
                    {{-- JIKA BELUM UPLOAD BUKTI DAN TIDAK DITOLAK --}}
                    @if(!$booking->proof && strtolower($booking->status) != 'cancelled')
                        <div class="flex flex-col md:flex-row justify-between items-center gap-6 no-print">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 bg-white rounded-2xl flex items-center justify-center shadow-sm">
                                    <span class="text-rose-500 font-black text-xl italic">!</span>
                                </div>
                                <div>
                                    <p class="text-[11px] font-black text-[#1A1A1A] uppercase tracking-widest">Konfirmasi Pembayaran</p>
                                    <p class="text-[10px] text-gray-400 font-medium italic">Unggah bukti transfer Anda di sini</p>
                                </div>
                            </div>
                            
                            <form action="{{ route('booking.payment.update', $booking->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                                @csrf
                                <input type="file" name="proof" required class="w-full sm:w-auto text-[10px] font-bold uppercase file:mr-4 file:py-2 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-[#1A1A1A] file:text-[#C5A059] cursor-pointer">
                                <button type="submit" class="w-full sm:w-auto bg-[#C5A059] text-white px-8 py-3 rounded-xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-[#1A1A1A] transition-all shadow-lg active:scale-95">
                                    Upload Sekarang
                                </button>
                            </form>
                        </div>
                    @else
                        {{-- TAMPILAN STATUS AKHIR (LUNAS / DITOLAK / PENDING) --}}
                        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Status Invoice</p>
                                
                                @if(strtolower($booking->status) == 'confirmed')
                                    <p class="text-emerald-600 font-black uppercase italic text-2xl flex items-center gap-3">
                                        <span class="h-3 w-3 bg-emerald-600 rounded-full animate-pulse"></span> Lunas (Verified)
                                    </p>
                                @elseif(strtolower($booking->status) == 'cancelled')
                                    <p class="text-red-600 font-black uppercase italic text-2xl flex items-center gap-3">
                                        <span class="h-3 w-3 bg-red-600 rounded-full"></span> Pesanan Ditolak
                                    </p>
                                @else
                                    <p class="text-amber-600 font-black uppercase italic text-lg tracking-widest flex items-center gap-2">
                                         Verifikasi Admin...
                                    </p>
                                @endif
                            </div>

                            {{-- Tombol Cetak Hanya Aktif Jika Confirmed --}}
                            @if(strtolower($booking->status) == 'confirmed')
                                <button onclick="window.print()" class="no-print bg-[#1A1A1A] text-[#C5A059] px-10 py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.3em] hover:shadow-2xl transition-all shadow-xl active:scale-95">
                                    Cetak Invoice
                                </button>
                            @else
                                <button disabled class="no-print bg-gray-200 text-gray-400 px-10 py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.3em] cursor-not-allowed">
                                    Cetak Nonaktif
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard() {
            const norek = "1230004567890";
            const copyText = document.getElementById('copyText');
            navigator.clipboard.writeText(norek).then(() => {
                copyText.innerText = 'Tersalin!';
                setTimeout(() => { copyText.innerText = 'Salin'; }, 2000);
            });
        }
    </script>
</body>
</html>