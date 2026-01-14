<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePoliRequest;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PoliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $polis = Poli::withCount('dokters')->latest()->paginate(10);
        return view('admin.polis.index', compact('polis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.polis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePoliRequest $request)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        Poli::create($request->validated());

        return redirect()->route('admin.poli.index')
            ->with('success', 'Data poli berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Poli $poli)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $poli->load('dokters');
        return view('admin.polis.show', compact('poli'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Poli $poli)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.polis.edit', compact('poli'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePoliRequest $request, Poli $poli)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        $poli->update($request->validated());

        return redirect()->route('admin.poli.index')
            ->with('success', 'Data poli berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Poli $poli)
    {
        if (!Gate::allows('admin-access')) {
            abort(403, 'Unauthorized access.');
        }

        // Cek apakah poli memiliki dokter
        if ($poli->dokters()->count() > 0) {
            return redirect()->route('admin.poli.index')
                ->with('error', 'Tidak dapat menghapus poli yang memiliki dokter.');
        }

        $poli->delete();

        return redirect()->route('admin.poli.index')
            ->with('success', 'Data poli berhasil dihapus.');
    }
}
