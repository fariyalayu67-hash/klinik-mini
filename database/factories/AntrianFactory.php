<?php

namespace Database\Factories;

use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AntrianFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'dokter_id' => Dokter::factory(),
            'tanggal_kunjungan' => now()->addDay()->toDateString(),
            'nomor_antrian' => $this->faker->numberBetween(1, 20),
            'keluhan' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(array_keys(Antrian::getStatuses())),
        ];
    }
}
