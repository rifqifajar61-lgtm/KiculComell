@extends('layouts.user')

@section('title', 'Pesan Tiket')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Pesan Tiket Kereta</h1>
            <p class="text-gray-600">Isi form berikut untuk memesan tiket kereta api</p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow p-6">
            <form action="{{ route('tickets.store') }}" method="POST">
                @if(session('error'))
    <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
        {{ session('error') }}
    </div>
@endif

                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Pilih Kereta -->
                    <div class="md:col-span-2">
                        <label for="train_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Kereta *</label>
                        <select 
                            id="train_id"
                            name="train_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            required
                        >
                            <option value="">Pilih Kereta</option>
                            @foreach($trains as $train)
                            <option value="{{ $train->id }}" data-harga="{{ $train->harga }}">
                                {{ $train->nama_kereta }} ({{ $train->kode_kereta }}) - {{ $train->rute }} - Rp {{ number_format($train->harga, 0, ',', '.') }}
                            </option>
                            @endforeach
                        </select>
                        @error('train_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- NIK -->
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">NIK *</label>
                        <input 
                            type="text" 
                            id="nik"
                            name="nik"
                            value="{{ old('nik') }}"
                            placeholder="Masukkan NIK 16 digit"
                            maxlength="16"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            required
                        >
                        @error('nik')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Penumpang -->
                    <div>
                        <label for="nama_penumpang" class="block text-sm font-medium text-gray-700 mb-2">Nama Penumpang *</label>
                        <input 
                            type="text" 
                            id="nama_penumpang"
                            name="nama_penumpang"
                            value="{{ old('nama_penumpang') }}"
                            placeholder="Nama lengkap penumpang"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            required
                        >
                        @error('nama_penumpang')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No HP -->
                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">No. HP *</label>
                        <input 
                            type="text" 
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            placeholder="Contoh: 081234567890"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            required
                        >
                        @error('no_hp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Berangkat -->
                    <div>
                        <label for="tanggal_berangkat" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Berangkat *</label>
                        <input 
                            type="date" 
                            id="tanggal_berangkat"
                            name="tanggal_berangkat"
                            value="{{ old('tanggal_berangkat') }}"
                            min="{{ date('Y-m-d') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            required
                        >
                        @error('tanggal_berangkat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jumlah Tiket -->
                    <div>
                        <label for="jumlah_tiket" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tiket *</label>
                        <input 
                            type="number" 
                            id="jumlah_tiket"
                            name="jumlah_tiket"
                            value="{{ old('jumlah_tiket', 1) }}"
                            min="1"
                            max="10"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            required
                        >
                        @error('jumlah_tiket')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Metode Bayar -->
                    <div>
                        <label for="metode_bayar" class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran *</label>
                        <select 
                            id="metode_bayar"
                            name="metode_bayar"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            required
                        >
                            <option value="">Pilih Metode</option>
                            <option value="bank" {{ old('metode_bayar') == 'bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="e-wallet" {{ old('metode_bayar') == 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
                        </select>
                        @error('metode_bayar')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No Rekening -->
                    <div>
                        <label for="no_rek" class="block text-sm font-medium text-gray-700 mb-2">No. Rekening/E-Wallet *</label>
                        <input 
                            type="text" 
                            id="no_rek"
                            name="no_rek"
                            value="{{ old('no_rek') }}"
                            placeholder="Contoh: 1234567890"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            required
                        >
                        @error('no_rek')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Total Harga -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-medium text-gray-700">Total Harga:</span>
                        <span id="total_harga" class="text-2xl font-bold text-red-600">Rp 0</span>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('tickets.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition">
                        Pesan Tiket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Hitung total harga secara real-time
    function hitungTotal() {
        const trainSelect = document.getElementById('train_id');
        const jumlahTiket = document.getElementById('jumlah_tiket');
        const totalHarga = document.getElementById('total_harga');
        
        const selectedOption = trainSelect.options[trainSelect.selectedIndex];
        const hargaPerTiket = selectedOption ? parseInt(selectedOption.getAttribute('data-harga')) : 0;
        const jumlah = parseInt(jumlahTiket.value) || 0;
        
        const total = hargaPerTiket * jumlah;
        totalHarga.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.getElementById('train_id').addEventListener('change', hitungTotal);
    document.getElementById('jumlah_tiket').addEventListener('input', hitungTotal);

    // Hitung total saat pertama kali load
    hitungTotal();
</script>
@endsection