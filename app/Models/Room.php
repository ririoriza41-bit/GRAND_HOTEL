<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    // Tambahkan ini agar kolom bisa diisi lewat form
    protected $fillable = ['room_type', 'price', 'description', 'image'];
}
