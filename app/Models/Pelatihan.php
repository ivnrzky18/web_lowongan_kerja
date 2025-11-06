<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pelatihan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pelatihan',
        'slug',
        'deskripsi',
        'trainer',
        'tanggal_mulai',
        'tanggal_selesai',
        'kapasitas',
        'tempat',
        'harga',
        'status',
    ];

    // Auto-generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pelatihan) {
            $pelatihan->slug = Str::slug($pelatihan->nama_pelatihan) . '-' . uniqid();
        });
    }
}
