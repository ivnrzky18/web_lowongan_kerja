<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalMentor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_mentor',
        'jadwal_mentor',
        'nomor_hp',
    ];
}
