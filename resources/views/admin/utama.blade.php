<x-admin.navbar />

<div class="min-h-screen p-6">


    <h1 class="font-bold font-sans text-6xl text-red-800"> Statistik Data</h1>
    <br><br>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Card Kereta -->
        <div class="p-6 bg-white rounded-lg shadow flex flex-col justify-center h-40">
            <p class="text-gray-600">Total Kereta</p>
            <h2 class="text-3xl font-bold text-red-600">{{ $totalTrains }}</h2>
        </div>

        <!-- Card Pengguna -->
        <div class="p-6 bg-white rounded-lg shadow flex flex-col justify-center h-40">
            <p class="text-gray-600">Total Pengguna</p>
            <h2 class="text-3xl font-bold text-blue-600">{{ $totalUsers }}</h2>
        </div>

        <!-- Card Tiket -->
        <div class="p-6 bg-white rounded-lg shadow flex flex-col justify-center h-40">
            <p class="text-gray-600">Total Tiket Terpesan</p>
            <h2 class="text-3xl font-bold text-green-600">{{ $totalTickets }}</h2>
        </div>

    </div>

</div>
