<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Session;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $userId = Session::get('user_id');

        $total = Pengaduan::where('user_id', $userId)->count();
        $menunggu = Pengaduan::where('user_id', $userId)->where('status', 'menunggu')->count();
        $diproses = Pengaduan::where('user_id', $userId)->where('status', 'diproses')->count();
        $selesai = Pengaduan::where('user_id', $userId)->where('status', 'selesai')->count();
        $ditolak = Pengaduan::where('user_id', $userId)->where('status', 'ditolak')->count();

        $terbaru = Pengaduan::where('user_id', $userId)
                    ->latest()
                    ->take(5)
                    ->get();

        return view('siswa.dashboard', compact(
            'total',
            'menunggu',
            'diproses',
            'selesai',
            'ditolak',
            'terbaru'
        ));
    }
}