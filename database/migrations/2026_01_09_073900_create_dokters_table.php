<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('dokters')) {
            Schema::create('dokters', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->foreignId('poli_id')->constrained()->onDelete('cascade');
                $table->enum('hari_praktek', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dokters');
    }
};