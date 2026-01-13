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
    'phone',
    'check_in',
    'check_out',
    'note',
    'status',
    'total_price',
    'proof', 
];

    // Relasi ke User (Tamu)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Room (Kamar)
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
