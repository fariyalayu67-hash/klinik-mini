<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'poli_id',
        'hari_praktek',
        'jam_mulai',
        'jam_selesai',
    ];

    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function antrians(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }

    // Helper methods
    public function antrianHariIni()
    {
        return $this->antrians()->whereDate('tanggal_kunjungan', today());
    }

    public function getKuotaHariIniAttribute()
    {
        return $this->antrianHariIni()->count();
    }

    public function getMaxKuotaAttribute()
    {
        return 20; // Maksimal 20 antrian per dokter per hari
    }

    public function isKuotaPenuh($tanggal = null)
    {
        $tanggal = $tanggal ?? today();
        return $this->antrians()
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->count() >= $this->max_kuota;
    }
}