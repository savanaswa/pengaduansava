<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminPengaduanController extends Controller
{
   public function index(Request $request)
{
    $data = Pengaduan::with('user')
        ->when($request->search, function ($query) use ($request) {
            $query->where(function($q) use ($request){
                $q->where('judul','like','%'.$request->search.'%')
                  ->orWhereHas('user', function($u) use ($request){
                      $u->where('name','like','%'.$request->search.'%');
                  });
            });
        })
        ->when($request->status, function ($query) use ($request) {
            $query->where('status', $request->status);
        })
        ->latest()
        ->paginate(10);

    return view('admin.pengaduan.index', compact('data'));
}

    public function show($id)
    {
        $pengaduan = Pengaduan::with('user')->findOrFail($id);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
            'tanggapan_admin' => 'nullable'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update([
            'status' => $request->status,
            'tanggapan_admin' => $request->tanggapan_admin
        ]);

        return redirect('/admin/pengaduan/'.$id)->with('success', 'Pengaduan berhasil diperbarui');
    }

    public function dashboard(Request $request)
    {
        $filter = $request->filter ?? 'bulan';

        $query = Pengaduan::query();

        if ($filter == 'hari') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($filter == 'minggu') {
            $query->whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]);
        } elseif ($filter == 'tahun') {
            $query->whereYear('created_at', Carbon::now()->year);
        } else {
            $query->whereMonth('created_at', Carbon::now()->month);
        }

        $total    = (clone $query)->count();
        $menunggu = (clone $query)->where('status','menunggu')->count();
        $diproses = (clone $query)->where('status','diproses')->count();
        $selesai  = (clone $query)->where('status','selesai')->count();
        $ditolak  = (clone $query)->where('status','ditolak')->count();

        // DATA GRAFIK 7 HARI TERAKHIR
        $chart = Pengaduan::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
                    ->where('created_at','>=', Carbon::now()->subDays(7))
                    ->groupBy('tanggal')
                    ->orderBy('tanggal')
                    ->get();

        $labels = $chart->pluck('tanggal');
        $values = $chart->pluck('total');

        $terbaru = Pengaduan::with('user')
                    ->latest()
                    ->take(5)
                    ->get();

        return view('admin.dashboard', compact(
            'total','menunggu','diproses','selesai','ditolak',
            'terbaru','labels','values','filter'
        ));
    }
    public function pdf($id)
{
    $pengaduan = Pengaduan::findOrFail($id);

    $pdf = Pdf::loadView('admin.pengaduan.pdf', compact('pengaduan'));
    return $pdf->download('pengaduan_'.$pengaduan->id.'.pdf');
}
}
