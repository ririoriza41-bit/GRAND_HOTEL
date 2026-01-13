<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDFCF0] flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
        <div class="bg-[#1A1A1A] py-8 text-center">
            <h1 class="text-[#C5A059] text-2xl font-serif tracking-widest uppercase">Join Grand Hotel</h1>
            <p class="text-gray-400 text-xs mt-1">Buat akun untuk mulai memesan</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="p-8 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C5A059] outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C5A059] outline-none transition">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C5A059] outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Konfirmasi</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C5A059] outline-none transition">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#1A1A1A] text-[#C5A059] font-bold py-4 rounded-xl hover:bg-[#2d2d2d] transition-all uppercase tracking-widest shadow-lg mt-4">
                Daftar Sekarang
            </button>

            <p class="text-center text-sm text-gray-500 mt-4">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-[#C5A059] font-bold hover:underline">Login di sini</a>
            </p>
        </form>
    </div>
</body>
</html>