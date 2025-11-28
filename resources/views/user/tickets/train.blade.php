@extends('layouts.user')

@section('title', 'Daftar Kereta')

@section('content')

<div class="container mx-auto px-4 py-10">

    {{-- Judul --}}
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Daftar Kereta</h1>

    {{-- Form Search --}}
    <form method="GET" action="{{ route('trains.search') }}" class="mb-6">
        <div class="flex items-center space-x-2">
            <input 
                type="text" 
                name="search" 
                value="{{ $search }}" 
                placeholder="Cari berdasarkan nama kereta, kode, atau rute..."
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:outline-none"
            >
            <button 
                type="submit" 
                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition"
            >
                Cari
            </button>
        </div>
    </form>

    {{-- Tabel Daftar Kereta --}}
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-3 px-4 font-semibold text-gray-700 border-b">Nama Kereta</th>
                    <th class="py-3 px-4 font-semibold text-gray-700 border-b">Kode Kereta</th>
                    <th class="py-3 px-4 font-semibold text-gray-700 border-b">Rute</th>
                    <th class="py-3 px-4 font-semibold text-gray-700 border-b">Kelas</th>
                    <th class="py-3 px-4 font-semibold text-gray-700 border-b">Harga</th>
                    <th class="py-3 px-4 font-semibold text-gray-700 border-b">Jumlah Kursi</th>
                   
                </tr>
            </thead>

            <tbody>
                @forelse ($trains as $train)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="py-3 px-4">{{ $train->nama_kereta }}</td>
                    <td class="py-3 px-4">{{ $train->kode_kereta }}</td>
                    <td class="py-3 px-4">{{ $train->rute }}</td>
                    <td class="py-3 px-4">{{ $train->kelas }}</td>
                    <td class="py-3 px-4">{{ $train->harga }}</td>
                    <td class="py-3 px-4">{{ $train->jumlah_kursi }}</td>
            
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-gray-500">
                        Tidak ada data kereta ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $trains->links('pagination::tailwind') }}
    </div>

</div>

@endsection
