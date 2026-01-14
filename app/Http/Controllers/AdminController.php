<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $totalAntrianHariIni = Antrian::whereDate('tanggal_kunjungan', today())->count();
        $antrianWaiting = Antrian::whereDate('tanggal_kunjungan', today())->where('status', 'WAITING')->count();
        $antrianCalled = Antrian::whereDate('tanggal_kunjungan', today())->where('status', 'CALLED')->count();
        $antrianDone = Antrian::whereDate('tanggal_kunjungan', today())->where('status', 'DONE')->count();

        $antrianTerbaru = Antrian::with(['user', 'dokter'])
            ->whereDate('tanggal_kunjungan', today())
            ->latest()
            ->take(5)
            ->get();

        $dokterTerbanyak = Dokter::withCount(['antrians' => function ($query) {
            $query->whereDate('tanggal_kunjungan', today());
        }])
        ->orderBy('antrians_count', 'desc')
        ->take(5)
        ->get();

        return view('admin.dashboard', compact(
            'totalAntrianHariIni',
            'antrianWaiting',
            'antrianCalled',
            'antrianDone',
            'antrianTerbaru',
            'dokterTerbanyak'
        ));
    }
}
