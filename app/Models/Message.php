<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['sender_id', 'receiver_id', 'pesan', 'is_read'];

    // Relasi untuk mengetahui siapa pengirimnya
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Relasi untuk mengetahui siapa penerimanya
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
