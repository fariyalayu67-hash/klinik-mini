<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Antrian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key constraints temporarily
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing data
        Antrian::truncate();
        Dokter::truncate();
        Poli::truncate();
        User::truncate();

        // Re-enable foreign key constraints
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Regular User
        User::create([
            'name' => 'Pasien',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create 5 more users
        User::factory(5)->create(['role' => 'user']);

        // Create Polis
        $polis = [
            ['nama' => 'Poli Umum', 'deskripsi' => 'Pelayanan kesehatan umum'],
            ['nama' => 'Poli Gigi', 'deskripsi' => 'Perawatan gigi dan mulut'],
            ['nama' => 'Poli Anak', 'deskripsi' => 'Pelayanan kesehatan anak'],
            ['nama' => 'Poli Kandungan', 'deskripsi' => 'Pelayanan kesehatan ibu dan anak'],
            ['nama' => 'Poli Bedah', 'deskripsi' => 'Pelayanan bedah umum'],
        ];

        foreach ($polis as $poli) {
            Poli::create($poli);
        }

        // Create Dokters
        $dokters = [
            ['nama' => 'Dr. Andi Wijaya', 'poli_id' => 1, 'hari_praktek' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '12:00'],
            ['nama' => 'Dr. Siti Rahma', 'poli_id' => 1, 'hari_praktek' => 'Selasa', 'jam_mulai' => '09:00', 'jam_selesai' => '15:00'],
            ['nama' => 'Dr. Budi Santoso', 'poli_id' => 2, 'hari_praktek' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '14:00'],
            ['nama' => 'Dr. Maya Sari', 'poli_id' => 2, 'hari_praktek' => 'Rabu', 'jam_mulai' => '10:00', 'jam_selesai' => '16:00'],
            ['nama' => 'Dr. Rudi Hartono', 'poli_id' => 3, 'hari_praktek' => 'Kamis', 'jam_mulai' => '08:00', 'jam_selesai' => '12:00'],
            ['nama' => 'Dr. Linda Wati', 'poli_id' => 4, 'hari_praktek' => 'Jumat', 'jam_mulai' => '09:00', 'jam_selesai' => '13:00'],
            ['nama' => 'Dr. Agus Supriyadi', 'poli_id' => 5, 'hari_praktek' => 'Sabtu', 'jam_mulai' => '08:00', 'jam_selesai' => '11:00'],
        ];

        foreach ($dokters as $dokter) {
            Dokter::create($dokter);
        }

        // Create Antrians
        $users = User::where('role', 'user')->get();
        $tanggal = now()->toDateString();

        foreach ($users as $index => $user) {
            $dokterId = ($index % count($dokters)) + 1;

            Antrian::create([
                'user_id' => $user->id,
                'dokter_id' => $dokterId,
                'tanggal_kunjungan' => $tanggal,
                'nomor_antrian' => $index + 1,
                'keluhan' => 'Keluhan pasien nomor ' . ($index + 1) . ': Sakit kepala, demam, dan batuk berdahak.',
                'status' => $index < 3 ? 'WAITING' : ($index < 5 ? 'CALLED' : 'DONE'),
            ]);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@test.com / password');
        $this->command->info('User: user@test.com / password');
    }
}
