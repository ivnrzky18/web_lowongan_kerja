<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lowongan',
        'nama',
        'email',
        'no_hp',
        'cv',
        'deskripsi',
    ];
}
