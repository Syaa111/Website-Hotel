<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pemesanan extends Model
{
    use HasFactory;
    
    protected $table = 'pemesanan';
    
    protected $fillable = [
        'nomor_pemesanan',
        'user_id',
        'nama_pemesan',
        'tipe_kamar_id',
        'jumlah_kamar',
        'check_in',
        'check_out',
        'jumlah_malam',
        'harga_per_malam',
        'total_harga',
        'status',
        'metode_pembayaran',
        'bukti_transfer',
        'catatan',
        'verified_by',  // ✅ TAMBAHKAN jika kolom ini ada di database
        'jam_terlambat',
    ];
    
    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'harga_per_malam' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'jumlah_kamar' => 'integer',
        'jumlah_malam' => 'integer'
    ];
    
    /**
     * Relasi ke User (tamu) - gunakan Admin model
     */
    public function user()
    {
        return $this->belongsTo(Admin::class, 'user_id');  // ✅ UBAH dari User::class ke Admin::class
    }
    
    /**
     * Relasi ke Tipe Kamar
     */
    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'tipe_kamar_id');
    }
    
    /**
     * Relasi ke Resepsionis yang verifikasi
     */
    public function resepsionis()
    {
        return $this->belongsTo(Admin::class, 'verified_by');  // ✅ TAMBAHKAN relasi ini
    }
    
    /**
     * Relasi ke Pembayaran
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pemesanan_id');
    }
    
    /**
     * Generate nomor pemesanan unik: INV{YYYYMMDD}{0001}
     */
    public static function generateNomor()
    {
        $prefix = 'INV';
        $date = date('Ymd');
        
        // Hitung urutan pemesanan hari ini
        $lastNumber = static::whereDate('created_at', today())
            ->max('id') ?? 0;
        $sequence = $lastNumber + 1;
        
        $number = str_pad($sequence, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $date . $number;
    }
    
    /**
     * Scope: Pemesanan aktif (tidak batal/check_out)
     */
    public function scopeAktif($query)
    {
        return $query->whereNotIn('status', ['batal', 'check_out', 'no_show']);
    }
    
    /**
     * Scope: Pemesanan untuk tanggal tertentu
     */
    public function scopeUntukTanggal($query, $checkIn, $checkOut)
    {
        return $query->where(function($q) use ($checkIn, $checkOut) {
            $q->where('check_in', '<', $checkOut)
              ->where('check_out', '>', $checkIn);
        });
    }
}