<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Train extends Model
{
    public function tickets()
{
    return $this->hasMany(Ticket::class);
}
    protected $fillable = ['kode_kereta', 'nama_kereta','rute','kelas','harga','jumlah_kursi'];
}
