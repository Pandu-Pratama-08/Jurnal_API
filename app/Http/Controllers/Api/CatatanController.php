<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Catatans;

class CatatanController extends Controller
{
    // GET /api/catatans
    public function index()
    {
        // Hitung ringkasan
        $total = Catatans::count();
        $dalamPerbaikan = Catatans::where('status', 'dalam_perbaikan')->count();
        $sudahBerubah = Catatans::where('status', 'sudah_berubah')->count();

        // Ambil data lengkap
        $data = Catatans::select('id', 'kategori', 'catatan', 'status', 'dilaporkan_oleh', 'updated_at')
            ->orderBy('updated_at', 'desc')
            ->get();
            

        // Return JSON
        return response()->json([
            'summary' => [
                'total_catatan' => $total,
                'dalam_perbaikan' => $dalamPerbaikan,
                'sudah_berubah' => $sudahBerubah,
            ],
            'data' => $data
        ]);
    }
}
