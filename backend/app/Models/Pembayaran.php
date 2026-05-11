<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    
    protected $fillable = [
        'pemesanan_id', 'jumlah', 'metode', 'bukti_transfer', 
        'status', 'verified_by', 'verified_at'
    ];
    
    protected $casts = [
        'jumlah' => 'decimal:2',
        'verified_at' => 'datetime'
    ];
    
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }
    
    public function verifikator()
    {
        return $this->belongsTo(Admin::class, 'verified_by');
    }
}