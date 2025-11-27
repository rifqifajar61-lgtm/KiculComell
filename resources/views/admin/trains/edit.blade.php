<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kereta - Stasiun Suka Maju</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <x-admin.navbar />
    
    <div class="flex-1 p-6 md:p-8">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Edit Data Kereta</h1>
                <p class="text-gray-600">Edit data kereta api</p>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-xl shadow p-6">
                <form action="{{ route('trains.update', $train->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kode Kereta -->
                        <div>
                            <label for="kode_kereta" class="block text-sm font-medium text-gray-700 mb-2">Kode Kereta *</label>
                            <input 
                                type="text" 
                                id="kode_kereta"
                                name="kode_kereta"
                                value="{{ old('kode_kereta', $train->kode_kereta) }}"
                                placeholder="Contoh: KA001"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                required
                            >
                            @error('kode_kereta')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Kereta -->
                        <div>
                            <label for="nama_kereta" class="block text-sm font-medium text-gray-700 mb-2">Nama Kereta *</label>
                            <input 
                                type="text" 
                                id="nama_kereta"
                                name="nama_kereta"
                                value="{{ old('nama_kereta', $train->nama_kereta) }}"
                                placeholder="Contoh: Argo Wilis"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                required
                            >
                            @error('nama_kereta')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Rute -->
                        <div class="md:col-span-2">
                            <label for="rute" class="block text-sm font-medium text-gray-700 mb-2">Rute *</label>
                            <input 
                                type="text" 
                                id="rute"
                                name="rute"
                                value="{{ old('rute', $train->rute) }}"
                                placeholder="Contoh: Jakarta - Surabaya"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                required
                            >
                            @error('rute')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kelas -->
                        <div>
                            <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">Kelas *</label>
                            <select 
                                id="kelas"
                                name="kelas"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                required
                            >
                                <option value="">Pilih Kelas</option>
                                <option value="Ekonomi" {{ old('kelas', $train->kelas) == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                                <option value="Bisnis" {{ old('kelas', $train->kelas) == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                                <option value="Eksekutif" {{ old('kelas', $train->kelas) == 'Eksekutif' ? 'selected' : '' }}>Eksekutif</option>
                            </select>
                            @error('kelas')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div>
                            <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">Harga *</label>
                            <input 
                                type="number" 
                                id="harga"
                                name="harga"
                                value="{{ old('harga', $train->harga) }}"
                                placeholder="Contoh: 350000"
                                min="0"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                required
                            >
                            @error('harga')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah Kursi -->
                        <div>
                            <label for="jumlah_kursi" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Kursi *</label>
                            <input 
                                type="number" 
                                id="jumlah_kursi"
                                name="jumlah_kursi"
                                value="{{ old('jumlah_kursi', $train->jumlah_kursi) }}"
                                placeholder="Contoh: 320"
                                min="1"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                required
                            >
                            @error('jumlah_kursi')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-4 mt-8">
                        <a href="{{ route('trains.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition">
                            Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>