<?php

namespace App\Http\Controllers;

use App\Models\TipeKamar;  // ✅ TAMBAHKAN INI!
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use Carbon\Carbon;
class TamuController extends Controller
{
    /**
     * Dashboard Tamu
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Hitung statistik (sesuaikan dengan model Pemesanan kamu)
        $totalPemesanan = 0; // $user->pesanans()->count();
        $pemesananAktif = 0; // $user->pesanans()->whereIn('status', ['baru', 'menunggu_pembayaran', 'dibayar'])->count();
        $totalPengeluaran = 0; // $user->pesanans()->sum('total_harga');
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_pemesanan' => $totalPemesanan,
                'pemesanan_aktif' => $pemesananAktif,
                'total_pengeluaran' => $totalPengeluaran,
                'pemesanan_terbaru' => []
            ]
        ]);
    }

    /**
     * Tampilkan Profil User
     */
    public function showProfile()
    {
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->username,  // username -> name
                'email' => $user->email,
                'phone' => $user->no_telp,  // no_telp -> phone
                'birthdate' => null,         // tidak ada di database
                'address' => $user->alamat, // alamat -> address
                'foto_profil' => $user->gambar ? asset('storage/' . $user->gambar) : null, // gambar -> foto_profil
                'level' => $user->level,
                'status' => $user->status,
            ]
        ]);
    }

    public function updateProfile(Request $request)
{
    $user = Auth::user();

    try {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:13',
            'address' => 'nullable|string|max:500',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update data text
        if (isset($validated['name'])) {
            $user->username = $validated['name'];
        }
        if (isset($validated['phone'])) {
            $user->no_telp = $validated['phone'];
        }
        if (isset($validated['address'])) {
            $user->alamat = $validated['address'];
        }

        // Handle upload foto
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada
            if ($user->gambar && Storage::disk('public')->exists($user->gambar)) {
                Storage::disk('public')->delete($user->gambar);
            }

            // Simpan foto baru
            $file = $request->file('foto_profil');
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Simpan langsung di root storage/app/public (tanpa subfolder)
            $filePath = $file->storeAs('', $filename, 'public');
            
            $user->gambar = $filePath;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => [
                ...$user->toArray(),
                'foto_profil' => $user->gambar ? asset('storage/' . $user->gambar) : null,
            ]
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        // Log error untuk debugging
        \Log::error('Update profile error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Update Password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($validated['old_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama salah'
            ], 422);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah'
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil logout'
        ]);
    }
    
    // ======================
    // KAMAR - PUBLIC
    // ======================
    public function semuaKamar()
    {
        $kamar = TipeKamar::where('tersedia', true)->get();
        return response()->json(['success' => true, 'data' => $kamar]);
    }
    
    public function detailKamar($id)
    {
        $kamar = TipeKamar::findOrFail($id);
        return response()->json(['success' => true, 'data' => $kamar]);
    }
    
    public function cariKamar(Request $request)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in'
        ]);
        
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $jumlahMalam = $checkIn->diffInDays($checkOut);
        
        $kamar = TipeKamar::where('tersedia', true)
            ->where('stok', '>', 0)
            ->get();
        
        foreach ($kamar as $k) {
            $bookedRooms = Pemesanan::where('tipe_kamar_id', $k->id)
                ->where(function($q) use ($checkIn, $checkOut) {
                    $q->whereBetween('check_in', [$checkIn, $checkOut])
                      ->orWhereBetween('check_out', [$checkIn, $checkOut])
                      ->orWhere(function($q2) use ($checkIn, $checkOut) {
                          $q2->where('check_in', '<=', $checkIn)
                             ->where('check_out', '>=', $checkOut);
                      });
                })
                ->whereNotIn('status', ['batal', 'check_out'])
                ->sum('jumlah_kamar');
            
            $k->stok_tersedia = max(0, $k->stok - $bookedRooms);
            $k->jumlah_malam = $jumlahMalam;
            $k->total_harga = $k->harga_per_malam * $jumlahMalam;
        }
        
        return response()->json([
            'success' => true,
            'data' => $kamar->filter(function($k) {
                return $k->stok_tersedia > 0;
            })->values()
        ]);
    }
    
    public function buatPemesanan(Request $request)
{
    $validated = $request->validate([
        'tipe_kamar_id' => 'required|exists:tipe_kamar,id',
        'jumlah_kamar' => 'required|integer|min:1',
        'check_in' => 'required|date|after_or_equal:today',
        'check_out' => 'required|date|after:check_in',
        'metode_pembayaran' => 'required|in:tunai,transfer',
        'catatan' => 'nullable|string|max:500',
        'nama_pemesan' => 'nullable|string|max:255'  // ✅ Sudah ada
    ], [
        'check_in.after_or_equal' => 'Tanggal check-in tidak boleh di masa lalu',
        'check_out.after' => 'Tanggal check-out harus setelah check-in'
    ]);
    
    $user = Auth::user();
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ], 401);
    }
    
    $tipeKamar = TipeKamar::findOrFail($validated['tipe_kamar_id']);
    
    $checkIn = Carbon::createFromFormat('Y-m-d', $validated['check_in'])->startOfDay();
    $checkOut = Carbon::createFromFormat('Y-m-d', $validated['check_out'])->startOfDay();
    $jumlahMalam = $checkIn->diffInDays($checkOut);
    $totalHarga = $tipeKamar->harga_per_malam * $jumlahMalam * $validated['jumlah_kamar'];
    
    // Cek ketersediaan
    $bookedRooms = Pemesanan::where('tipe_kamar_id', $tipeKamar->id)
        ->whereNotIn('status', ['batal', 'check_out'])
        ->where(function($q) use ($checkIn, $checkOut) {
            $q->where('check_in', '<', $checkOut)
              ->where('check_out', '>', $checkIn);
        })
        ->sum('jumlah_kamar');
    
    $stokTersedia = $tipeKamar->stok - $bookedRooms;
    
    if ($validated['jumlah_kamar'] > $stokTersedia) {
        return response()->json([
            'success' => false,
            'message' => "Stok tidak mencukupi. Tersedia {$stokTersedia} kamar"
        ], 400);
    }
    
    // Validasi: >500rb wajib transfer
    if ($totalHarga > 500000 && $validated['metode_pembayaran'] === 'tunai') {
        return response()->json([
            'success' => false,
            'message' => 'Total di atas Rp 500.000 wajib transfer bank'
        ], 400);
    }
    
    $status = 'menunggu_pembayaran';
    
    DB::beginTransaction();
    
    try {
        // ✅ PERBAIKAN: Tambahkan 'nama_pemesan' ke array create
        $pemesanan = Pemesanan::create([
            'nomor_pemesanan' => $this->generateNomorPemesanan(),
            'user_id' => $user->id,
            'tipe_kamar_id' => $validated['tipe_kamar_id'],
            'jumlah_kamar' => $validated['jumlah_kamar'],
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'jumlah_malam' => $jumlahMalam,
            'harga_per_malam' => $tipeKamar->harga_per_malam,
            'total_harga' => $totalHarga,
            'status' => $status,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'catatan' => $validated['catatan'] ?? null,
            'nama_pemesan' => $validated['nama_pemesan'] ?? $user->username  // ✅ BARIS PENTING!
        ]);
        
        // Kurangi stok kamar
        $tipeKamar->stok -= $validated['jumlah_kamar'];
        $tipeKamar->save();
        
        // Buat record pembayaran jika transfer
        if ($validated['metode_pembayaran'] === 'transfer') {
            Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'jumlah' => $totalHarga,
                'metode' => 'transfer',
                'status' => 'pending'
            ]);
        }
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Pemesanan berhasil dibuat!',
            'data' => $pemesanan->load(['tipeKamar', 'user'])
        ], 201);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal membuat pemesanan: ' . $e->getMessage()
        ], 500);
    }
}
    
    // ======================
    // DAFTAR PESANAN SAYA
    // ======================
    public function pemesananSaya()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $pemesanan = Pemesanan::where('user_id', $user->id)
            ->with(['tipeKamar', 'pembayaran'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return response()->json([
            'success' => true,
            'data' => $pemesanan
        ]);
    }
    
public function detailPemesanan($id)
{
    $user = Auth::user();
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $pemesanan = Pemesanan::where('user_id', $user->id)
        ->with(['tipeKamar', 'pembayaran'])
        ->findOrFail($id);
    
    // Ambil data user dari tabel admin berdasarkan user_id
    $userData = DB::table('admin')->where('id', $pemesanan->user_id)->first();
    
    // Tambahkan data user ke response dengan mapping yang benar
    $pemesanan->user = $userData ? [
        'name' => $userData->username ?? $userData->name ?? '-',  // Coba username dulu, fallback ke name
        'email' => $userData->email ?? '-',
        'no_telp' => $userData->no_telp ?? $userData->phone ?? '-',
    ] : null;
    
    return response()->json([
    'success' => true,
    'data' => [
        ...$pemesanan->toArray(),
        'nama_pemesan' => $pemesanan->nama_pemesan,  // ✅ Pastikan field ini dikirim
        'user' => $userData ? [
            'name' => $userData->username ?? $userData->name ?? '-',
            'email' => $userData->email ?? '-',
            'no_telp' => $userData->no_telp ?? $userData->phone ?? '-',
        ] : null,
    ]
]);
}
    
    public function uploadBukti(Request $request, $id)
{
    try {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ], 401);
        }
        
        // Validasi file
        $request->validate([
            'bukti_transfer' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048'
        ], [
            'bukti_transfer.required' => 'File bukti transfer wajib diupload',
            'bukti_transfer.file' => 'Harap upload file yang valid',
            'bukti_transfer.mimes' => 'Format file yang diperbolehkan: jpeg, png, jpg, pdf',
            'bukti_transfer.max' => 'Ukuran file maksimal 2MB'
        ]);
        
        // Cari pemesanan milik user
        $pemesanan = Pemesanan::where('user_id', $user->id)->findOrFail($id);
        
        // Validasi metode pembayaran (hanya transfer yang bisa upload bukti)
        if ($pemesanan->metode_pembayaran !== 'transfer') {
            return response()->json([
                'success' => false,
                'message' => 'Pemesanan ini menggunakan metode tunai, tidak perlu upload bukti'
            ], 400);
        }
        
        // Validasi status (hanya 'menunggu_pembayaran' yang bisa upload)
        if ($pemesanan->status !== 'menunggu_pembayaran') {
            return response()->json([
                'success' => false,
                'message' => 'Pemesanan ini sudah diproses'
            ], 400);
        }
        
        // Proses upload file
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            
            // Generate nama file unik
            $extension = $file->getClientOriginalExtension();
            $filename = 'bukti_' . time() . '_' . $pemesanan->nomor_pemesanan . '.' . $extension;
            
            // Pastikan folder exists
            $path = 'bukti-transfer';
            if (!Storage::disk('public')->exists($path)) {
                Storage::disk('public')->makeDirectory($path);
            }
            
            // Simpan file
            $storedPath = $file->storeAs($path, $filename, 'public');
            
            if (!$storedPath) {
                throw new \Exception('Gagal menyimpan file');
            }
            
            // ✅ UPDATE PEMESANAN: Ubah status ke 'menunggu_verifikasi'
            $pemesanan->bukti_transfer = $storedPath;
            $pemesanan->status = 'menunggu_verifikasi'; // ← Status berubah!
            $pemesanan->save();
            
            // Update atau create pembayaran
            $pembayaran = Pembayaran::where('pemesanan_id', $pemesanan->id)->first();
            if ($pembayaran) {
                $pembayaran->status = 'menunggu_verifikasi';
                $pembayaran->bukti_transfer = $storedPath;
                $pembayaran->save();
            } else {
                Pembayaran::create([
                    'pemesanan_id' => $pemesanan->id,
                    'jumlah' => $pemesanan->total_harga,
                    'metode' => 'transfer',
                    'status' => 'menunggu_verifikasi',
                    'bukti_transfer' => $storedPath
                ]);
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Bukti transfer berhasil diupload. Menunggu verifikasi di resepsionis.',
            'data' => $pemesanan->load(['tipeKamar', 'user', 'pembayaran'])
        ]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $e->errors()
        ], 422);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Pemesanan tidak ditemukan'
        ], 404);
    } catch (\Exception $e) {
        \Log::error('Upload bukti error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal upload bukti transfer: ' . $e->getMessage()
        ], 500);
    }
}
    
  // ======================
// CEK PESANAN (PUBLIC)
// ======================
public function cekPesanan(Request $request)
{
    $validated = $request->validate([
        'nomor_pemesanan' => 'required|string',
        'email' => 'required|email'
    ]);
    
    // Cari pemesanan berdasarkan nomor
    $pemesanan = Pemesanan::where('nomor_pemesanan', $validated['nomor_pemesanan'])
        ->with(['tipeKamar', 'pembayaran'])
        ->first();
    
    if (!$pemesanan) {
        return response()->json([
            'success' => false,
            'message' => 'Pemesanan tidak ditemukan'
        ], 404);
    }
    
    // Ambil data user dari tabel admin berdasarkan user_id
    $userData = DB::table('admin')->where('id', $pemesanan->user_id)->first();
    
    // Cek apakah email cocok
    if (!$userData || $userData->email !== $validated['email']) {
        return response()->json([
            'success' => false,
            'message' => 'Email tidak sesuai dengan pemesanan'
        ], 403);
    }
    
    // Tambahkan data user ke response
    $pemesanan->user = $userData;
    
    return response()->json([
        'success' => true,
        'data' => $pemesanan
    ]);
}
    
    /**
 * HELPER: Generate Nomor Pemesanan Unik
 */
private function generateNomorPemesanan()
{
    $prefix = 'INV';
    $date = date('Ymd');
    
    // Loop untuk memastikan nomor unik
    do {
        // Generate nomor acak 4 digit
        $randomNumber = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $nomorPemesanan = $prefix . $date . $randomNumber;
        
        // Cek apakah nomor sudah ada
        $exists = Pemesanan::where('nomor_pemesanan', $nomorPemesanan)->exists();
    } while ($exists); // Ulangi jika nomor sudah ada
    
    return $nomorPemesanan;
}
}