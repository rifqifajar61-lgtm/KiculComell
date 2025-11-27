<div>
    <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stasiun Suka Maju - Pesan Tiket Kereta Api Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Identitas Website di Kiri -->
                <div class="flex items-center space-x-2">
                    <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    <div>
                        <span class="text-2xl font-bold text-red-600">Stasiun Suka Maju</span>
                        <p class="text-xs text-gray-500">Melayani Perjalanan Anda dengan Hati</p>
                    </div>
                </div>
                
                <!-- Tombol Login/Register di Kanan -->
                <div class="flex items-center space-x-4">
                    <button class="text-gray-700 hover:text-red-600 font-medium transition">Masuk</button>
                    <button class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">Daftar</button>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-600" id="menuBtn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden mt-4 pb-4 space-y-3">
                <a href="#" class="block text-gray-700 hover:text-red-600 font-medium">Beranda</a>
                <a href="#layanan" class="block text-gray-700 hover:text-red-600 font-medium">Layanan</a>
                <a href="#rute" class="block text-gray-700 hover:text-red-600 font-medium">Rute Populer</a>
                <a href="#tentang" class="block text-gray-700 hover:text-red-600 font-medium">Tentang</a>
                <div class="flex space-x-2 pt-2">
                    <button class="w-1/2 border border-red-600 text-red-600 px-4 py-2 rounded-lg hover:bg-red-50 transition">Masuk</button>
                    <button class="w-1/2 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">Daftar</button>
                </div>
            </div>
        </div>
    </nav>
</div>