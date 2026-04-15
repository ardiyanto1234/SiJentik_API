<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Laporan;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{

    // =================================
    // PETUGAS - LIST SEMUA LAPORAN
    // =================================
    public function index()
    {
        $laporan = Laporan::latest()->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'judul' => $item->judul,
                'ada_jentik' => (bool) $item->ada_jentik,
                'tanggal' => $item->tanggal,
                'latitude' => $item->latitude,
                'longitude' => $item->longitude,
                'alamat' => $item->alamat,
                'status' => $item->status,
                'catatan_petugas' => $item->catatan_petugas,
                'gambar' => $item->gambar,
                'gambar_url' => $item->gambar
                    ? asset('storage/' . $item->gambar)
                    : null,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data laporan berhasil diambil',
            'data' => $laporan
        ], 200);
    }

    // USER/KADER - HISTORY LAPORAN
    public function laporanUser()
    {
        $laporan = Laporan::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'judul' => $item->judul,
                    'ada_jentik' => (bool) $item->ada_jentik,
                    'tanggal' => $item->tanggal,
                    'latitude' => $item->latitude,
                    'longitude' => $item->longitude,
                    'alamat' => $item->alamat,
                    'status' => $item->status,
                    'catatan_petugas' => $item->catatan_petugas,
                    'gambar' => $item->gambar,
                    'gambar_url' => $item->gambar
                        ? asset('storage/' . $item->gambar)
                        : null,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'History laporan berhasil diambil',
            'data' => $laporan
        ], 200);
    }

    // TAMBAH LAPORAN
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id', // 🔥 TAMBAH INI
            'judul' => 'required|string|max:255',
            'ada_jentik' => 'required|boolean',
            'tanggal' => 'required|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'alamat' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
    
        $gambarPath = null;
    
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('laporan', 'public');
        }
    
        $laporan = Laporan::create([
            'user_id' => $request->user_id, // 🔥 FIX DI SINI
            'judul' => $request->judul,
            'ada_jentik' => $request->ada_jentik,
            'tanggal' => $request->tanggal,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'alamat' => $request->alamat,
            'gambar' => $gambarPath,
            'status' => 'proses',
            'catatan_petugas' => null
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil disimpan',
            'data' => $laporan
        ], 201);
    }

    // =================================
    // DETAIL LAPORAN
    // =================================
    public function show($id)
    {
        $laporan = Laporan::find($id);

        if (!$laporan) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail laporan berhasil diambil',
            'data' => $laporan
        ], 200);
    }


    // =================================
    // UPDATE STATUS + CATATAN PETUGAS
    // =================================
    public function updateStatus(Request $request, $id)
    {
        $laporan = Laporan::find($id);

        if (!$laporan) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:proses,diterima,ditolak',
            'catatan_petugas' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $laporan->status = $request->status;

        if ($request->filled('catatan_petugas')) {
            $laporan->catatan_petugas = $request->catatan_petugas;
        }

        $laporan->save();

        return response()->json([
            'success' => true,
            'message' => 'Status laporan berhasil diperbarui',
            'data' => $laporan
        ], 200);
    }


    // =================================
    // HAPUS LAPORAN
    // =================================
    public function destroy($id)
    {
        $laporan = Laporan::find($id);

        if (!$laporan) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan'
            ], 404);
        }

        if ($laporan->gambar && Storage::disk('public')->exists($laporan->gambar)) {
            Storage::disk('public')->delete($laporan->gambar);
        }

        $laporan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dihapus'
        ], 200);
    }

    public function dashboard()
    {
        $totalLaporan = DB::table('laporan')->count();

        $laporanDiproses = DB::table('laporan')
            ->where('status', 'proses')
            ->count();

        $laporanSelesai = DB::table('laporan')
            ->where('status', 'diterima')
            ->count();

        $recentReports = DB::table('laporan')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'stats' => [
                'totalLaporan' => $totalLaporan,
                'laporanDiproses' => $laporanDiproses,
                'laporanSelesai' => $laporanSelesai
            ],
            'recentReports' => $recentReports
        ]);
    }
    public function laporanByUser($id)
    {
        $laporan = DB::table('laporan')
            ->where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get();
    
        return response()->json($laporan);
    }
}