<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar - Admin Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gray-50 flex min-h-screen">
    
    <div class="w-72 bg-[#1A1A1A] text-white p-8 flex flex-col shadow-2xl">
        <div class="mb-12">
            <h1 class="text-[#C5A059] text-3xl font-serif font-bold italic leading-none">Grand Hotel</h1>
            <p class="text-[9px] text-gray-500 font-black uppercase tracking-[0.4em] mt-2">Management System</p>
        </div>
        
        <nav class="flex-1 space-y-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 py-3 px-4 text-gray-400 hover:text-[#C5A059] hover:bg-white/5 rounded-2xl transition-all group">
                <span class="text-sm font-bold uppercase tracking-widest">Dashboard</span>
            </a>
            <a href="{{ route('admin.rooms.index') }}" class="flex items-center gap-4 py-3 px-4 bg-[#C5A059] text-white rounded-2xl shadow-lg shadow-[#C5A059]/20">
                <span class="text-sm font-bold uppercase tracking-widest">Data Kamar</span>
            </a>
        </nav>

        <a href="{{ route('admin.dashboard') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-500 hover:text-white transition">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="flex-1 p-12 overflow-y-auto">
        <div class="max-w-4xl mx-auto">
            <div class="mb-10 text-center md:text-left">
                <h2 class="text-4xl font-serif text-[#1A1A1A] italic">Tambah Koleksi Kamar</h2>
                <p class="text-gray-400 text-sm mt-2">Lengkapi detail kamar untuk ditampilkan pada katalog tamu.</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-[#C5A059] py-8 px-10 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold uppercase tracking-tighter">Formulir Input Kamar</h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-2xl backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                </div>

                <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest px-1">Nama Kamar (Judul)</label>
                            <input type="text" name="name" placeholder="Contoh: Classic Royal King" required 
                                class="w-full px-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-4 focus:ring-[#C5A059]/10 focus:border-[#C5A059] outline-none transition-all text-sm font-bold">
                        </div>

                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest px-1">Klasifikasi Tipe</label>
                            <select name="room_type" class="w-full px-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-4 focus:ring-[#C5A059]/10 focus:border-[#C5A059] outline-none transition-all text-sm font-bold appearance-none cursor-pointer">
                                <option value="Standard">Standard Room</option>
                                <option value="Deluxe">Deluxe Room</option>
                                <option value="Suite">Suite Room</option>
                                <option value="Penthouse">Royal Penthouse</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest px-1">Harga / Malam (IDR)</label>
                            <div class="relative">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">Rp</span>
                                <input type="number" name="price" placeholder="1500000" required 
                                    class="w-full pl-14 pr-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-4 focus:ring-[#C5A059]/10 focus:border-[#C5A059] outline-none transition-all text-sm font-bold">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest px-1">Unggah Foto Kamar</label>
                            <div class="relative group">
                                <input type="file" name="image" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-2 border-dashed border-gray-200 group-hover:border-[#C5A059] transition-colors flex items-center justify-center gap-3">
                                    <svg class="w-5 h-5 text-[#C5A059]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <span class="text-[11px] font-bold text-gray-400 uppercase">Pilih File Gambar</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest px-1">Deskripsi & Fasilitas</label>
                        <textarea name="description" rows="5" placeholder="Sebutkan detail seperti: 45 sqm, City View, King Koil Bed, Rain Shower..." required
                            class="w-full px-6 py-4 rounded-3xl bg-gray-50 border border-gray-100 focus:bg-white focus:ring-4 focus:ring-[#C5A059]/10 focus:border-[#C5A059] outline-none transition-all text-sm font-medium leading-relaxed"></textarea>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full bg-[#1A1A1A] text-[#C5A059] font-black py-5 rounded-2xl hover:bg-black transition shadow-2xl uppercase tracking-[0.3em] text-[11px] active:scale-95 transition-transform">
                            Publikasikan Kamar Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>