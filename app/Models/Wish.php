<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wish extends Model {
    protected $fillable = [
        'invitation_id', // <--- Pastikan ini ada
        'nama', 
        'ucapan', 
        'kehadiran'
    ];
}