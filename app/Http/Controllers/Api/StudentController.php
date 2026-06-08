<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Students;

class StudentController extends Controller
{
    // ✅ GET semua siswa (dengan search opsional)
    public function index(Request $request)
    {
        // ambil kata kunci dari query string
        $search = $request->query('search');

        $query = Students::query();

        // kalau ada parameter search, tambahkan filter
        if ($search) {
            $query->where('nama', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%")
                ->orWhere('rombel', 'like', "%{$search}%")
                ->orWhere('rayon', 'like', "%{$search}%");
        }

        // ambil data (bisa pakai pagination kalau mau)
        $students = $query->orderBy('nama', 'asc')->get();

        return response()->json([
            'total' => $students->count(),
            'data' => $students,
        ]);
    }

    // ✅ GET catatan berdasarkan NIS
    public function catatanByNis($nis)
    {
        $student = Students::where('nis', $nis)
            ->with('catatans')
            ->first();

        if (!$student) {
            return response()->json([
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        $catatan = $student->catatans ? $student->catatans->map(function ($item) {
            return [
                'id' => $item->id,
                'kategori' => $item->kategori,
                'catatan' => $item->catatan,
                'status' => $item->status,
                'dilaporkan_oleh' => $item->dilaporkan_oleh,
                'updated_at' => $item->updated_at?->format('Y-m-d H:i:s'),
            ];
        }) : [];

        return response()->json([
            'nama' => $student->nama,
            'nis' => $student->nis,
            'rombel' => $student->rombel,
            'rayon' => $student->rayon,
            'catatan' => $catatan,
        ]);
    }

    // ✅ GET data singkat siswa berdasarkan NIS
    public function setting($nis)
    {
        $student = Students::select('nama', 'nis', 'rombel', 'rayon')
            ->where('nis', $nis)
            ->first();

        if (!$student) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'data' => $student
        ]);
    }
}
