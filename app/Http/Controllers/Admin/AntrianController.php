<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AntrianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Cek authorization
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $query = Antrian::with(['user', 'dokter.poli'])->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by tanggal
        if ($request->has('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        // Filter by dokter
        if ($request->has('dokter_id')) {
            $query->where('dokter_id', $request->dokter_id);
        }

        $antrians = $query->paginate(20);
        $dokters = Dokter::all();
        $statuses = [
            'WAITING' => 'Menunggu',
            'CALLED' => 'Dipanggil',
            'DONE' => 'Selesai',
            'CANCELED' => 'Dibatalkan',
        ];

        return view('admin.antrians.index', compact('antrians', 'dokters', 'statuses'));
    }

    /**
     * Update status antrian.
     */
    public function updateStatus(Request $request, Antrian $antrian)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'status' => ['required', 'in:WAITING,CALLED,DONE,CANCELED'],
        ]);

        $antrian->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status antrian berhasil diubah.');
    }

    /**
     * Panggil antrian berikutnya.
     */
    public function callNext(Antrian $antrian)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        // Cari antrian dengan status WAITING untuk dokter yang sama, nomor terkecil
        $antrianBerikutnya = Antrian::where('dokter_id', $antrian->dokter_id)
            ->whereDate('tanggal_kunjungan', $antrian->tanggal_kunjungan)
            ->where('status', 'WAITING')
            ->orderBy('nomor_antrian')
            ->first();

        if (!$antrianBerikutnya) {
            return back()->with('error', 'Tidak ada antrian yang menunggu.');
        }

        $antrianBerikutnya->update([
            'status' => 'CALLED',
        ]);

        return back()->with('success', "Antrian nomor {$antrianBerikutnya->nomor_antrian} ({$antrianBerikutnya->user->name}) telah dipanggil.");
    }

    /**
     * Dashboard admin.
     */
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
