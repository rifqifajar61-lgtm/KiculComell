<!DOCTYPE html>
<html class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Stasiun Suka Maju</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-train text-red-600 text-2xl"></i>
                    <span class="text-xl font-bold text-red-600">Stasiun Suka Maju</span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('trains.search') }}" class="text-gray-700 hover:text-red-600 font-medium">Daftar Kereta</a>
                    <a href="{{ route('tickets.index') }}" class="text-gray-700 hover:text-red-600 font-medium">Tiket Saya</a>
                    <a href="{{ route('tickets.create') }}" class="text-gray-700 hover:text-red-600 font-medium">Pesan Tiket</a>
                    
                    <!-- User Dropdown -->
                    <div class="relative">
                        <button class="flex items-center space-x-2 text-gray-700">
                            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-red-600"></i>
                            </div>
                            <span>{{ Auth::user()->username }}</span>
                            <a href="/auth/logout" class="text-white bg-red-800 p-2 rounded">Logout</a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
<main class="flex-grow">
    @yield('content')
</main>


    <!-- Footer -->
<footer class="bg-gray-800 text-white py-8">

        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2024 Stasiun Suka Maju. All rights reserved.</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>