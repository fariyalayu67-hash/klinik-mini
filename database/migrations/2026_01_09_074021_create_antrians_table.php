<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('antrians')) {
            Schema::create('antrians', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('dokter_id')->constrained()->onDelete('cascade');
                $table->date('tanggal_kunjungan');
                $table->integer('nomor_antrian');
                $table->text('keluhan');
                $table->enum('status', ['WAITING', 'CALLED', 'DONE', 'CANCELED'])->default('WAITING');
                $table->timestamps();

                $table->unique(['user_id', 'dokter_id', 'tanggal_kunjungan']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};