<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';
    
    protected $fillable = [
        'nama', 
        'foto', 
        'harga_per_malam', 
        'fasilitas',
        'tipe_tempat_tidur',
        'tersedia',
        'stok'
    ];
    
    protected $casts = [
        'harga_per_malam' => 'decimal:2',
        'tersedia' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    // ✅ RELASI ke pemesanan
    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'tipe_kamar_id', 'id');
    }
    
    // ✅ RELASI ke tabel kamar (unit kamar individual)
    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'id_tipe_kamar', 'id');
    }
}