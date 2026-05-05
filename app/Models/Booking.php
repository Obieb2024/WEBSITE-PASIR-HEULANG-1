<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'jumlah_orang',
        'total_harga',
        'bukti_pembayaran',
        'status',
        'catatan_admin'
    ];

    // Fungsi untuk memanggil nama Customer yang memesan
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Fungsi untuk memanggil nama Tempat yang dipesan
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
