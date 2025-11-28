<?php

namespace App\Http\Controllers;

use App\Models\Train;
use App\Models\User;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total data
        $totalTrains = Train::count();
        $totalUsers = User::count();
        $totalTickets = Ticket::count();

        return view('admin.utama', [
            'totalTrains' => $totalTrains,
            'totalUsers' => $totalUsers,
            'totalTickets' => $totalTickets,
        ]);
    }
}
