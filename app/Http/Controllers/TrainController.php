<?php

namespace App\Http\Controllers;

use App\Models\Train;
use Illuminate\Http\Request;

class TrainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $trains = Train::when($search, function($query) use ($search) {
            return $query->where('nama_kereta', 'like', "%{$search}%")
                        ->orWhere('kode_kereta', 'like', "%{$search}%")
                        ->orWhere('rute', 'like', "%{$search}%");
        })->paginate(10);

        return view('admin.dashboard', compact('trains', 'search'));
    }
    public function getTrain(Request $request)
    {
        $search = $request->get('search');
        
        $trains = Train::when($search, function($query) use ($search) {
            return $query->where('nama_kereta', 'like', "%{$search}%")
                        ->orWhere('kode_kereta', 'like', "%{$search}%")
                        ->orWhere('rute', 'like', "%{$search}%");
        })->paginate(10);

        return view('user.tickets.train', compact('trains', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.trains.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    // Validasi tanpa kode_kereta
    $validated = $request->validate([
        'nama_kereta' => 'required|string|max:255',
        'rute' => 'required|string|max:255',
        'kelas' => 'required|string|in:Ekonomi,Bisnis,Eksekutif',
        'harga' => 'required|integer|min:0',
        'jumlah_kursi' => 'required|integer|min:1',
    ]);

    // === Generate kode kereta otomatis ===
    $lastTrain = Train::orderBy('id', 'desc')->first();

    if (!$lastTrain) {
        $newCode = 'KA001';
    } else {
        // Ambil angka setelah prefix "KA"
        $number = (int) substr($lastTrain->kode_kereta, 2);
        $newCode = 'KA' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
    }

    // Tambahkan kode ke validated
    $validated['kode_kereta'] = $newCode;

    // Simpan data
    Train::create($validated);

    return redirect()->route('trains.index')->with('success', 'Data kereta berhasil ditambahkan!');
}


    /**
     * Display the specified resource.
     */
    public function show(Train $train)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Train $train)
    {
        return view('admin.trains.edit', compact('train'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Train $train)
    {
        $validated = $request->validate([
            'kode_kereta' => 'required|string|unique:trains,kode_kereta,' . $train->id,
            'nama_kereta' => 'required|string|max:255',
            'rute' => 'required|string|max:255',
            'kelas' => 'required|string|in:Ekonomi,Bisnis,Eksekutif',
            'harga' => 'required|integer|min:0',
            'jumlah_kursi' => 'required|integer|min:1',
        ]);

        $train->update($validated);

        return redirect()->route('trains.index')->with('success', 'Data kereta berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Train $train)
    {
        $train->delete();

        return redirect()->route('trains.index')->with('success', 'Data kereta berhasil dihapus!');
    }
}