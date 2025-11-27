
   <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Stasiun Suka Maju</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .active {
            background-color: #fef2f2;
            border-right: 4px solid #dc2626;
            color: #dc2626;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Mobile Menu Button -->
    <div class="md:hidden bg-white p-4 shadow flex justify-between items-center">
        <h1 class="text-xl font-bold text-red-600">Stasiun Suka Maju</h1>
        <button id="mobileMenuBtn" class="text-gray-600">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>

    <div class="flex">
        <!-- Sidebar -->
        <div class="sidebar bg-white w-64 min-h-screen shadow-lg fixed md:relative z-10">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-train text-red-600 text-2xl"></i>
                    <div>
                        <h1 class="text-xl font-bold text-red-600">Stasiun Suka Maju</h1>
                        <p class="text-xs text-gray-500">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <div class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-50">
                            <i class="fas fa-train text-gray-600 w-5"></i>
                            <span class="font-medium">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-50">
                            <i class="fas fa-train text-gray-600 w-5"></i>
                            <span class="font-medium">Data Kereta</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-50">
                            <i class="fas fa-route text-gray-600 w-5"></i>
                            <span class="font-medium">Rute Perjalanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-50">
                            <i class="fas fa-ticket-alt text-gray-600 w-5"></i>
                            <span class="font-medium">Pemesanan Tiket</span>
                        </a>
                    </li>
                   
                </ul>
            </div>

            <!-- User Profile -->
            <div class="absolute bottom-0 w-full p-4 border-t border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-red-600"></i>
                    </div>
                    <div>
                        <p class="font-medium">{{ Auth()->user()->username }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                        <a href="/auth/logout">Logout</a>
                    </div>
                </div>
            </div>
        </div>
