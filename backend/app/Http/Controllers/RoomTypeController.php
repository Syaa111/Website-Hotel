<?php

namespace App\Http\Controllers;

use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class RoomTypeController extends Controller
{
    // 1. Ambil Semua Data dari Database
    public function index()
    {
        try {
            $roomTypes = TipeKamar::orderBy('nama', 'asc')->get();
            
            // Tambahkan URL lengkap untuk foto
            $roomTypes->transform(function ($item) {
                if ($item->foto) {
                    $item->foto_url = asset('storage/' . $item->foto);
                } else {
                    $item->foto_url = null;
                }
                return $item;
            });
            
            return response()->json([
                'success' => true,
                'data' => $roomTypes
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data tipe kamar',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 2. Tambah Data Baru ke Database
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:100|unique:tipe_kamar,nama',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'harga_per_malam' => 'required|numeric|min:0',
                'fasilitas' => 'nullable|string',
                'tipe_tempat_tidur' => 'nullable|string|max:50',
                'tersedia' => 'boolean',
                'stok' => 'nullable|integer|min:0'  // ✅ TAMBAHKAN VALIDASI STOK
            ]);

            // Handle upload foto
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $fotoPath = $file->storeAs('room-types', $filename, 'public');
                $validated['foto'] = 'room-types/' . $filename;
            }

            // ✅ SET DEFAULT STOK JIKA TIDAK DIISI
            if (!isset($validated['stok'])) {
                $validated['stok'] = 0;
            }

            $roomType = TipeKamar::create($validated);
            
            // Tambahkan URL foto
            $roomType->foto_url = $roomType->foto ? asset('storage/' . $roomType->foto) : null;

            return response()->json([
                'success' => true,
                'message' => 'Tipe kamar berhasil ditambahkan',
                'data' => $roomType
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan tipe kamar',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 3. Update Data di Database
    public function update(Request $request, $id)
    {
        try {
            $roomType = TipeKamar::findOrFail($id);

            $validated = $request->validate([
                'nama' => 'required|string|max:100|unique:tipe_kamar,nama,' . $id,
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'harga_per_malam' => 'required|numeric|min:0',
                'fasilitas' => 'nullable|string',
                'tipe_tempat_tidur' => 'nullable|string|max:50',
                'tersedia' => 'boolean',
                'stok' => 'nullable|integer|min:0'  // ✅ TAMBAHKAN VALIDASI STOK
            ]);

            // Handle upload foto baru
            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada
                if ($roomType->foto) {
                    Storage::disk('public')->delete($roomType->foto);
                }
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $fotoPath = $file->storeAs('room-types', $filename, 'public');
                $validated['foto'] = 'room-types/' . $filename;
            }

            $roomType->update($validated);
            $roomType->refresh();
            
            // Tambahkan URL foto
            $roomType->foto_url = $roomType->foto ? asset('storage/' . $roomType->foto) : null;

            return response()->json([
                'success' => true,
                'message' => 'Tipe kamar berhasil diupdate',
                'data' => $roomType
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate tipe kamar',
                'error' => $e->getMessage()
            ], 500);
        }
    }

   // 4. Hapus Data dari Database
public function destroy($id)
{
    try {
        $roomType = TipeKamar::findOrFail($id);

        // ✅ CEK APAKAH MASIH ADA KAMAR YANG MENGGUNAKAN TIPE INI
        $jumlahKamar = DB::table('kamar')->where('id_tipe_kamar', $id)->count();
        
        if ($jumlahKamar > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus tipe kamar karena masih ada ' . $jumlahKamar . ' kamar yang menggunakan tipe ini. Hapus atau ubah tipe kamar tersebut terlebih dahulu.'
            ], 400);
        }

        // Hapus foto jika ada
        if ($roomType->foto) {
            Storage::disk('public')->delete($roomType->foto);
        }

        $roomType->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tipe kamar berhasil dihapus'
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus tipe kamar',
            'error' => $e->getMessage()
        ], 500);
    }
}
    
    // ✅ TAMBAHKAN METHOD KHUSUS UPDATE STOK
    public function updateStok(Request $request, $id)
    {
        try {
            $request->validate([
                'stok' => 'required|integer|min:0'
            ]);
            
            $roomType = TipeKamar::findOrFail($id);
            $roomType->stok = $request->stok;
            $roomType->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Stok berhasil diupdate',
                'data' => $roomType
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate stok',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // ✅ TAMBAHKAN METHOD TOGGLE TERSEDIA
    public function toggleTersedia($id)
    {
        try {
            $roomType = TipeKamar::findOrFail($id);
            $roomType->tersedia = !$roomType->tersedia;
            $roomType->save();
            
            return response()->json([
                'success' => true,
                'message' => $roomType->tersedia ? 'Tipe kamar diaktifkan' : 'Tipe kamar dinonaktifkan',
                'data' => $roomType
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
        public function cariKamar(Request $request)
{
    try {
        $validated = $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in'
        ]);

        // Ambil semua tipe kamar yang tersedia
        $kamarTersedia = TipeKamar::where('tersedia', 1)
            ->get()
            ->map(function($kamar) {
                $fasilitasArray = [];
                if ($kamar->fasilitas) {
                    $fasilitasArray = array_filter(
                        array_map('trim', explode(',', $kamar->fasilitas))
                    );
                }

                return [
                    'id' => $kamar->id,
                    'nama' => $kamar->nama,
                    'foto' => $kamar->foto ? asset('storage/' . $kamar->foto) : null,
                    'harga_per_malam' => (float) $kamar->harga_per_malam,
                    'fasilitas' => implode(', ', $fasilitasArray),
                    'tipe_tempat_tidur' => $kamar->tipe_tempat_tidur,
                    'stok' => (int) $kamar->stok,
                    'stok_tersedia' => (int) $kamar->stok, // Simplified - tampilkan semua
                    'tersedia' => (bool) $kamar->tersedia,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $kamarTersedia,
            'message' => 'Ditemukan ' . $kamarTersedia->count() . ' kamar'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mencari kamar',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function show($id)
{
    try {
        $kamar = TipeKamar::findOrFail($id);
        
        $fasilitasArray = [];
        if ($kamar->fasilitas) {
            $fasilitasArray = array_filter(
                array_map('trim', explode(',', $kamar->fasilitas))
            );
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $kamar->id,
                'nama' => $kamar->nama,
                'foto' => $kamar->foto, // ✅ Return path relatif saja: room-types/xxx.jpg
                'harga_per_malam' => (float) $kamar->harga_per_malam,
                'fasilitas' => implode(', ', $fasilitasArray),
                'tipe_tempat_tidur' => $kamar->tipe_tempat_tidur,
                'stok' => (int) $kamar->stok,
                'stok_tersedia' => (int) $kamar->stok,
                'tersedia' => (bool) $kamar->tersedia,
                'deskripsi' => $kamar->nama . ' - ' . ($kamar->tipe_tempat_tidur ?? ''),
            ]
        ], 200);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Kamar tidak ditemukan',
            'error' => $e->getMessage()
        ], 404);
    }
}
}