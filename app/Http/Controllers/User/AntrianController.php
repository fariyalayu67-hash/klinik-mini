<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAntrianRequest;
use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AntrianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $antrians = Antrian::with('dokter.poli')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.antrian.index', compact('antrians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dokters = Dokter::with('poli')->get();
        return view('user.antrian.create', compact('dokters'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAntrianRequest $request)
    {
        $user = Auth::user();
        $dokter = Dokter::findOrFail($request->dokter_id);

        // Cek apakah sudah mendaftar ke dokter yang sama di tanggal yang sama
        $existing = Antrian::where('user_id', $user->id)
            ->where('dokter_id', $dokter->id)
            ->whereDate('tanggal_kunjungan', $request->tanggal_kunjungan)
            ->whereIn('status', ['WAITING', 'CALLED'])
            ->exists();

        if ($existing) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Anda sudah mendaftar ke dokter ini pada tanggal yang sama.']);
        }

        // Cek kuota antrian (max 20 per dokter per hari)
        $antrianCount = Antrian::where('dokter_id', $dokter->id)
            ->whereDate('tanggal_kunjungan', $request->tanggal_kunjungan)
            ->count();

        if ($antrianCount >= 20) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Kuota antrian untuk dokter ini pada tanggal tersebut sudah penuh (maksimal 20 antrian).']);
        }

        // Generate nomor antrian
        $nomorAntrian = $antrianCount + 1;

        $antrian = Antrian::create([
            'user_id' => $user->id,
            'dokter_id' => $dokter->id,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'nomor_antrian' => $nomorAntrian,
            'keluhan' => $request->keluhan,
            'status' => 'WAITING',
        ]);

        return redirect()->route('user.antrian.index')
            ->with('success', 'Pendaftaran antrian berhasil. Nomor antrian Anda: ' . $nomorAntrian);
    }

    /**
     * Display the specified resource.
     */
    public function show(Antrian $antrian)
    {
        // Authorization: cek apakah antrian milik user yang login
        if ($antrian->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $antrian->load('dokter.poli');
        return view('user.antrian.show', compact('antrian'));
    }

    /**
     * Cancel antrian (only for WAITING status).
     */
    public function cancel(Antrian $antrian)
    {
        // Authorization: cek apakah antrian milik user yang login
        if ($antrian->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Cek apakah status masih WAITING
        if ($antrian->status !== 'WAITING') {
            return redirect()->route('user.antrian.index')
                ->with('error', 'Hanya antrian dengan status MENUNGGU yang dapat dibatalkan.');
        }

        $antrian->update([
            'status' => 'CANCELED',
        ]);

        return redirect()->route('user.antrian.index')
            ->with('success', 'Antrian berhasil dibatalkan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Antrian $antrian)
    {
        // Sama dengan cancel
        return $this->cancel($antrian);
    }
}