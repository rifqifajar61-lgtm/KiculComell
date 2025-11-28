<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Train;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::with('train')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.tickets.index', compact('tickets'));
    }



    public function getAll(Request $request)
{
    $search = $request->get('search');

    $tickets = Ticket::with(['train', 'user'])
        ->when($search, function ($query) use ($search) {
            $query->whereHas('train', function ($q) use ($search) {
                $q->where('nama_kereta', 'like', "%{$search}%")
                  ->orWhere('kode_kereta', 'like', "%{$search}%")
                  ->orWhere('rute', 'like', "%{$search}%");
            })
            ->orWhereHas('user', function ($u) use ($search) {
                $u->Where('email', 'like', "%{$search}%");
            })
            ->orWhere('id', 'like', "%{$search}%")->orWhere('nama_penumpang', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('admin.tickets.index', compact('tickets', 'search'));
}



   
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $trains = Train::all();
        return view('user.tickets.create', compact('trains'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'train_id' => 'required|exists:trains,id',
        'nik' => 'required|string|size:16',
        'nama_penumpang' => 'required|string|max:255',
        'no_hp' => 'required|string|max:15',
        'tanggal_berangkat' => 'required|date|after_or_equal:today',
        'jumlah_tiket' => 'required|integer|min:1|max:10',
        'metode_bayar' => 'required|in:bank,e-wallet',
        'no_rek' => 'required|string|max:255',
    ]);

    // Ambil data kereta
    $train = Train::findOrFail($validated['train_id']);

    // Cek kapasitas kursi tersisa
    if ($validated['jumlah_tiket'] > $train->jumlah_kursi) {
        return back()
            ->with('error', 'Jumlah tiket melebihi kursi yang tersedia!')
            ->withInput();
    }

    // Hitung total harga
    $validated['total_harga'] = $train->harga * $validated['jumlah_tiket'];
    $validated['user_id'] = Auth::id();

    // Simpan tiket
    Ticket::create($validated);

    // ➖ KURANGI KURSI
    $train->jumlah_kursi -= $validated['jumlah_tiket'];
    $train->save();

    return redirect()->route('tickets.index')
        ->with('success', 'Tiket berhasil dipesan! Silakan lakukan pembayaran.');
}


    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        // Pastikan user hanya bisa melihat tiket miliknya sendiri
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.tickets.show', compact('ticket'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        // Pastikan user hanya bisa menghapus tiket miliknya sendiri
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dibatalkan!');
    }
}