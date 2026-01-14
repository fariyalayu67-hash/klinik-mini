<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antrian extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dokter_id',
        'tanggal_kunjungan',
        'nomor_antrian',
        'keluhan',
        'status',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];

    // Status constants
    const STATUS_WAITING = 'WAITING';
    const STATUS_CALLED = 'CALLED';
    const STATUS_DONE = 'DONE';
    const STATUS_CANCELED = 'CANCELED';

    public static function getStatuses()
    {
        return [
            self::STATUS_WAITING => 'Menunggu',
            self::STATUS_CALLED => 'Dipanggil',
            self::STATUS_DONE => 'Selesai',
            self::STATUS_CANCELED => 'Dibatalkan',
        ];
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_kunjungan', today());
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', self::STATUS_WAITING);
    }

    public function scopeCalled($query)
    {
        return $query->where('status', self::STATUS_CALLED);
    }

    public function scopeDone($query)
    {
        return $query->where('status', self::STATUS_DONE);
    }

    public function scopeCanceled($query)
    {
        return $query->where('status', self::STATUS_CANCELED);
    }

    public function scopeForDokter($query, $dokterId)
    {
        return $query->where('dokter_id', $dokterId);
    }

    // Helper methods
    public function isWaiting()
    {
        return $this->status === self::STATUS_WAITING;
    }

    public function isCalled()
    {
        return $this->status === self::STATUS_CALLED;
    }

    public function isDone()
    {
        return $this->status === self::STATUS_DONE;
    }

    public function isCanceled()
    {
        return $this->status === self::STATUS_CANCELED;
    }

    public function canBeCanceled()
    {
        return $this->isWaiting();
    }

    public function getStatusTextAttribute()
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }
}