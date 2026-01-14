<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Dashboard utama user
     */
    public function dashboard()
    {
        $user = Auth::user();
        $antrians = $user->antrians()->latest()->get();

        return view('user.dashboard', compact('antrians'));
    }

    /**
     * Form pendaftaran antrian
     */
    public function createAntrian()
    {
        $dokters = Dokter::with('poli')->get();
        return view('user.antrian-create', compact('dokters'));
    }

    /**
     * Simpan pendaftaran antrian
     */
    public function storeAntrian(Request $request)
    {
        $validated = $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'keluhan' => 'required|string|min:10|max:500',
        ], [
            'dokter_id.required' => 'Pilih dokter terlebih dahulu',
            'dokter_id.exists' => 'Dokter tidak valid',
            'tanggal_kunjungan.required' => 'Pilih tanggal kunjungan',
            'tanggal_kunjungan.date' => 'Format tanggal tidak valid',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal tidak boleh di masa lalu',
            'keluhan.required' => 'Keluhan harus diisi',
            'keluhan.min' => 'Keluhan minimal 10 karakter',
            'keluhan.max' => 'Keluhan maksimal 500 karakter',
        ]);

        // Cek apakah user sudah daftar ke dokter yang sama di tanggal yang sama
        $existingAntrian = Antrian::where('user_id', Auth::id())
            ->where('dokter_id', $validated['dokter_id'])
            ->where('tanggal_kunjungan', $validated['tanggal_kunjungan'])
            ->where('status', '!=', 'CANCELED')
            ->first();

        if ($existingAntrian) {
            return back()->withErrors([
                'dokter_id' => 'Anda sudah mendaftar ke dokter ini pada tanggal yang sama'
            ]);
        }

        // Cek apakah sudah max 20 antrian untuk dokter di tanggal tersebut
        $countAntrian = Antrian::where('dokter_id', $validated['dokter_id'])
            ->where('tanggal_kunjungan', $validated['tanggal_kunjungan'])
            ->where('status', '!=', 'CANCELED')
            ->count();

        if ($countAntrian >= 20) {
            return back()->withErrors([
                'tanggal_kunjungan' => 'Antrian penuh untuk dokter ini pada tanggal tersebut'
            ]);
        }

        // Generate nomor antrian
        $nomorAntrian = $countAntrian + 1;

        // Buat antrian baru
        Antrian::create([
            'user_id' => Auth::id(),
            'dokter_id' => $validated['dokter_id'],
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'nomor_antrian' => $nomorAntrian,
            'keluhan' => $validated['keluhan'],
            'status' => 'WAITING',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Pendaftaran antrian berhasil! Nomor antrian Anda: ' . $nomorAntrian);
    }

    /**
     * Cancel antrian
     */
    public function cancelAntrian(Antrian $antrian)
    {
        // Cek apakah antrian milik user yang login
        if ($antrian->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Cek apakah status masih WAITING
        if ($antrian->status !== 'WAITING') {
            return back()->withErrors([
                'error' => 'Hanya bisa cancel antrian yang masih WAITING'
            ]);
        }

        $antrian->update(['status' => 'CANCELED']);

        return back()->with('success', 'Antrian berhasil dibatalkan');
    }
}
