<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    /**
     * Buat pemesanan baru
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            
            $validated = $request->validate([
                'tipe_kamar_id' => 'required|exists:tipe_kamar,id',
                'jumlah_kamar' => 'required|integer|min:1',
                'check_in' => 'required|date|after_or_equal:today',
                'check_out' => 'required|date|after:check_in',
                'metode_pembayaran' => 'required|in:tunai,transfer',
                'catatan' => 'nullable|string|max:500'
            ]);

            // Cek ketersediaan kamar
            $tipeKamar = TipeKamar::findOrFail($validated['tipe_kamar_id']);
            
            if (!$tipeKamar->tersedia) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kamar tidak tersedia'
                ], 422);
            }

            // Hitung jumlah malam
            $checkIn = new \DateTime($validated['check_in']);
            $checkOut = new \DateTime($validated['check_out']);
            $jumlahMalam = $checkIn->diff($checkOut)->days;

            // Hitung total harga
            $totalHarga = $tipeKamar->harga_per_malam * $jumlahMalam * $validated['jumlah_kamar'];

            // Generate nomor pemesanan unik
            $nomorPemesanan = 'INV' . date('Ymd') . str_pad(Pemesanan::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);

            // Buat pemesanan
            $pemesanan = Pemesanan::create([
                'nomor_pemesanan' => $nomorPemesanan,
                'user_id' => $user->id,
                'tipe_kamar_id' => $validated['tipe_kamar_id'],
                'jumlah_kamar' => $validated['jumlah_kamar'],
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'jumlah_malam' => $jumlahMalam,
                'harga_per_malam' => $tipeKamar->harga_per_malam,
                'total_harga' => $totalHarga,
                'status' => $validated['metode_pembayaran'] === 'transfer' ? 'menunggu_pembayaran' : 'baru',
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'catatan' => $validated['catatan'] ?? null
            ]);

            // Load relasi
            $pemesanan->load(['user', 'tipeKamar']);

            return response()->json([
                'success' => true,
                'message' => 'Pemesanan berhasil dibuat',
                'data' => $pemesanan
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pemesanan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get daftar pemesanan user yang login
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            $pemesanans = Pemesanan::with(['tipeKamar', 'user'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return response()->json([
                'success' => true,
                'data' => $pemesanans
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pemesanan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get detail pemesanan
     */
    public function show($id)
    {
        try {
            $user = Auth::user();
            
            $pemesanan = Pemesanan::with(['tipeKamar', 'user'])
                ->where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $pemesanan
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pemesanan tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}