<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stasiun Suka Maju - Pesan Tiket Kereta Api Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-2">
                    <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    <div>
                        <span class="text-2xl font-bold text-red-600">Stasiun Suka Maju</span>
                        <p class="text-xs text-gray-500">Melayani Perjalanan Anda dengan Hati</p>
                    </div>
                </div>
                
                <!-- Auth Section -->
                <div class="flex items-center space-x-4">
                    @guest
                        <!-- Guest Menu -->
                        <a href="/login" class="text-gray-700 hover:text-red-600 font-medium transition">
                            Login
                        </a>
                        <a href="/auth/register">
                            <button class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                                Register
                            </button>
                        </a>
                    @endguest

                    @auth
                        <!-- User Dropdown -->
                        <div class="relative">
                            <!-- Dropdown Trigger -->
                            <button id="userMenuBtn" class="flex items-center space-x-2 hover:text-red-600 transition">
                                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-red-600"></i>
                                </div>
                                <span class="font-medium">{{ Auth::user()->username }}</span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg py-2 z-50">
                                <!-- Admin Menu -->
                                @if(Auth::user()->role === 'admin')
                                    <a href="/admin" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-tachometer-alt mr-2"></i>
                                        Dashboard Admin
                                    </a>
                                @endif

                                <!-- Member Menu -->
                                @if(Auth::user()->role === 'member')
                                    <a href="/member/train" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-user mr-2"></i>
                                        Dashboard Member
                                    </a>
                                @endif

                                <!-- Logout -->
                                <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Logout
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <script>
        // Dropdown functionality
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');

        if (userMenuBtn && userDropdown) {
            userMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                }
            });
        }
    </script>
</body>
</html>