<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class QRCodeController extends Controller
{
    /**
     * Generate QR Code untuk pemesanan
     */
    public function generate($id)
    {
        try {
            $pemesanan = Pemesanan::with(['user', 'tipeKamar'])->findOrFail($id);

            // Cek apakah QR code sudah ada
            if ($pemesanan->qr_code_path && Storage::exists('public/' . $pemesanan->qr_code_path)) {
                return response()->json([
                    'success' => true,
                    'message' => 'QR Code sudah ada',
                    'data' => [
                        'qr_code_url' => Storage::url($pemesanan->qr_code_path),
                        'qr_code_data' => $pemesanan->qr_code_data
                    ]
                ]);
            }

            // Data yang akan di-encode ke QR Code
            $qrData = [
                'nomor_pemesanan' => $pemesanan->nomor_pemesanan,
                'nama_tamu' => $pemesanan->user->name,
                'email' => $pemesanan->user->email,
                'tipe_kamar' => $pemesanan->tipeKamar->nama ?? '-',
                'check_in' => $pemesanan->check_in,
                'check_out' => $pemesanan->check_out,
                'jumlah_kamar' => $pemesanan->jumlah_kamar,
                'total_harga' => $pemesanan->total_harga,
                'status' => $pemesanan->status,
                'generated_at' => now()->toIso8601String()
            ];

            // Encode data ke JSON
            $jsonData = json_encode($qrData);

            // Generate QR Code
            $fileName = 'qr_' . $pemesanan->nomor_pemesanan . '_' . Str::random(10) . '.png';
            $filePath = 'tamu/qrcodes/' . $fileName;

            // Pastikan folder ada
            Storage::makeDirectory('public/tamu/qrcodes');

            // Simpan QR Code ke storage
            QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->generate($jsonData, storage_path('app/public/' . $filePath));

            // Update database dengan path QR Code
            $pemesanan->update([
                'qr_code_path' => $filePath,
                'qr_code_data' => $jsonData
            ]);

            return response()->json([
                'success' => true,
                'message' => 'QR Code berhasil dibuat',
                'data' => [
                    'qr_code_url' => Storage::url($filePath),
                    'qr_code_data' => $jsonData,
                    'nomor_pemesanan' => $pemesanan->nomor_pemesanan
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate QR Code',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download QR Code
     */
    public function download($id)
    {
        try {
            $pemesanan = Pemesanan::findOrFail($id);

            if (!$pemesanan->qr_code_path || !Storage::exists('public/' . $pemesanan->qr_code_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code tidak ditemukan'
                ], 404);
            }

            return Storage::download('public/' . $pemesanan->qr_code_path, 'QR_Code_' . $pemesanan->nomor_pemesanan . '.png');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal download QR Code',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify QR Code (untuk resepsionis)
     */
    public function verify(Request $request)
    {
        try {
            $request->validate([
                'qr_data' => 'required|string'
            ]);

            $data = json_decode($request->qr_data, true);

            if (!$data || !isset($data['nomor_pemesanan'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code tidak valid'
                ], 400);
            }

            $pemesanan = Pemesanan::with(['user', 'tipeKamar'])
                ->where('nomor_pemesanan', $data['nomor_pemesanan'])
                ->first();

            if (!$pemesanan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pemesanan tidak ditemukan'
                ], 404);
            }

            // Verifikasi data
            $isValid = 
                $pemesanan->user->name === $data['nama_tamu'] &&
                $pemesanan->check_in === $data['check_in'] &&
                $pemesanan->check_out === $data['check_out'];

            return response()->json([
                'success' => true,
                'valid' => $isValid,
                'message' => $isValid ? 'QR Code valid' : 'Data tidak cocok',
                'data' => [
                    'pemesanan' => $pemesanan,
                    'scan_time' => now()->toDateTimeString()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal verify QR Code',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate dan return QR Code sebagai base64 (untuk langsung ditampilkan)
     */
    public function generateBase64($id)
    {
        try {
            $pemesanan = Pemesanan::with(['user', 'tipeKamar'])->findOrFail($id);

            // Data QR
            $qrData = json_encode([
                'nomor_pemesanan' => $pemesanan->nomor_pemesanan,
                'nama_tamu' => $pemesanan->user->name,
                'check_in' => $pemesanan->check_in,
                'check_out' => $pemesanan->check_out,
            ]);

            // Generate QR Code sebagai base64
            $qrCode = QrCode::format('png')
                ->size(300)
                ->generate($qrData);

            return response()->json([
                'success' => true,
                'data' => [
                    'qr_code_base64' => base64_encode($qrCode),
                    'qr_code_svg' => QrCode::size(300)->generate($qrData)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate QR Code',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}