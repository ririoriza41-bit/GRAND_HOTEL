<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Grand Hotel Luxury</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at center, #ffffff 0%, #FDFCF0 100%); }
        .font-serif { font-family: 'Playfair Display', serif; }
        .gold-gradient { background: linear-gradient(135deg, #C5A059 0%, #8E6D2F 100%); }
        .input-focus:focus { border-color: #C5A059; box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.1); }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#FDFCF0] flex items-center justify-center min-h-screen relative">
    
    <div class="absolute top-8 left-8">
        <a href="/" class="group flex items-center gap-3 px-5 py-2.5 bg-white/80 backdrop-blur-sm border border-gray-100 rounded-full shadow-sm hover:shadow-md hover:border-[#C5A059] transition-all duration-300">
            <div class="h-7 w-7 flex items-center justify-center rounded-full bg-[#1A1A1A] group-hover:bg-[#C5A059] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#C5A059] group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </div>
            <span class="text-[11px] font-black text-[#1A1A1A] uppercase tracking-[0.2em]">
                Beranda Utama
            </span>
        </a>
    </div>

    <div class="w-full max-w-[420px] p-4 mt-12">
        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden border border-gray-50">
            <div class="bg-[#1A1A1A] py-10 text-center">
                <h1 class="text-[#C5A059] text-3xl font-serif tracking-widest uppercase">Grand Hotel</h1>
                <p class="text-gray-400 text-[10px] mt-2 tracking-[0.4em] uppercase font-bold">Administration</p>
            </div>
            
            <form action="{{ route('login') }}" method="POST" class="p-10 space-y-6">
                @csrf
                <div class="space-y-4">
                    <input type="email" name="email" placeholder="EMAIL ADDRESS" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#C5A059] outline-none text-xs font-bold tracking-widest">
                    <input type="password" name="password" placeholder="PASSWORD" class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#C5A059] outline-none text-xs font-bold tracking-widest">
                </div>

                <button type="submit" class="w-full bg-[#1A1A1A] text-[#C5A059] font-black py-5 rounded-2xl hover:bg-black transition-all shadow-xl tracking-[0.3em] uppercase text-[11px]">
                    Login
                </button>
            </form>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('register') }}" class="text-[10px] font-bold text-gray-400 hover:text-[#C5A059] transition uppercase tracking-[0.3em]">
                Belum punya akun? <span class="text-[#C5A059] underline underline-offset-4">Daftar Sekarang</span>
            </a>
        </div>
    </div>
</body>
</html>