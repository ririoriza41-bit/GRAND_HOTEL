<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran - Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDFCF0] py-12">
    <div class="max-w-2xl mx-auto bg-white p-10 rounded-[2rem] shadow-xl border border-gray-100">
        <h1 class="text-3xl font-serif mb-6 text-center italic">Instruksi Pembayaran</h1>
        
        <div class="bg-amber-50 p-6 rounded-2xl mb-8 border border-dashed border-amber-200 text-center">
            <p class="text-gray-600 mb-2">Total yang harus dibayar:</p>
            <h2 class="text-4xl font-bold text-[#C5A059]">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h2>
        </div>

        <div class="space-y-4 mb-8">
            <div class="flex justify-between p-4 bg-gray-50 rounded-xl">
                <span>Bank Mandiri</span>
                <span class="font-bold">123-000-456-7890</span>
            </div>
            <p class="text-xs text-center text-gray-400 italic">* Atas nama PT. Grand Hotel International</p>
        </div>

        <form action="{{ route('booking.payment.update', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-3 tracking-widest text-center">Upload Bukti Transfer</label>
                <input type="file" name="proof" required class="w-full p-3 border-2 border-dashed border-gray-200 rounded-2xl">
            </div>
            <button type="submit" class="w-full bg-[#1A1A1A] text-[#C5A059] py-4 rounded-xl font-bold hover:bg-black transition">
                KONFIRMASI PEMBAYARAN
            </button>
        </form>
    </div>
</body>
</html>