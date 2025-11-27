@extends('layouts.user')

@section('title', 'Detail Tiket')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Detail Tiket</h1>
            <p class="text-gray-600">Informasi lengkap tiket Anda</p>
        </div>

        <!-- Ticket Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header Card -->
            <div class="bg-red-600 text-white p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold">{{ $ticket->train->nama_kereta }}</h2>
                        <p class="text-red-100">{{ $ticket->train->kode_kereta }} - {{ $ticket->train->rute }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-red-100">Kode Tiket</p>
                        <p class="text-xl font-bold">#{{ str_pad($ticket->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
            </div>

            <!-- Body Card -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Informasi Penumpang -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Penumpang</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-500">Nama Penumpang</p>
                                <p class="font-medium">{{ $ticket->nama_penumpang }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">NIK</p>
                                <p class="font-medium">{{ $ticket->nik }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">No. HP</p>
                                <p class="font-medium">{{ $ticket->no_hp }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Perjalanan -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Perjalanan</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-500">Tanggal Berangkat</p>
                                <p class="font-medium">{{ $ticket->tanggal_berangkat->format('d F Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Jumlah Tiket</p>
                                <p class="font-medium">{{ $ticket->jumlah_tiket }} tiket</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Kelas</p>
                                <p class="font-medium">{{ $ticket->train->kelas }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pembayaran -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pembayaran</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-gray-500">Metode Pembayaran</p>
                                <p class="font-medium">{{ $ticket->metode_bayar == 'bank' ? 'Transfer Bank' : 'E-Wallet' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">No. Rekening/E-Wallet</p>
                                <p class="font-medium">{{ $ticket->no_rek }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500">Total Harga</p>
                                <p class="text-2xl font-bold text-red-600">Rp {{ number_format($ticket->total_harga, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Card -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <p class="text-sm text-gray-500">
                        Dipesan pada {{ $ticket->created_at->format('d F Y H:i') }}
                    </p>
                    <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition" onclick="return confirm('Apakah Anda yakin ingin membatalkan tiket ini?')">
                            Batalkan Tiket
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-6">
            <a href="{{ route('tickets.index') }}" class="inline-flex items-center text-red-600 hover:text-red-700">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Daftar Tiket
            </a>
        </div>
    </div>
</div>
@endsection