<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDokterRequest;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $dokters = Dokter::with('poli')->latest()->paginate(10);
        return view('admin.dokters.index', compact('dokters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $polis = Poli::all();
        $hariPraktek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('admin.dokters.create', compact('polis', 'hariPraktek'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDokterRequest $request)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        Dokter::create($request->validated());

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dokter $dokter)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $dokter->load('poli', 'antrians.user');
        return view('admin.dokters.show', compact('dokter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dokter)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $polis = Poli::all();
        $hariPraktek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('admin.dokters.edit', compact('dokter', 'polis', 'hariPraktek'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreDokterRequest $request, Dokter $dokter)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $dokter->update($request->validated());

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokter $dokter)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        // Cek apakah dokter memiliki antrian
        if ($dokter->antrians()->count() > 0) {
            return redirect()->route('admin.dokters.index')
                ->with('error', 'Tidak dapat menghapus dokter yang memiliki antrian.');
        }

        $dokter->delete();

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
