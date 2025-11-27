<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'train_id',
        'nik',
        'nama_penumpang',
        'no_hp',
        'tanggal_berangkat',
        'jumlah_tiket',
        'total_harga',
        'metode_bayar',
        'no_rek',
    ];

    protected $casts = [
        'tanggal_berangkat' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function train()
    {
        return $this->belongsTo(Train::class);
    }
}