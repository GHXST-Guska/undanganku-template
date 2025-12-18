<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model {
    protected $guarded = []; // Izinkan semua kolom diisi

    // Satu undangan punya banyak ucapan
    public function wishes() {
        return $this->hasMany(Wish::class);
    }
}