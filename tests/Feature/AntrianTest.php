<?php

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AntrianTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_tidak_bisa_daftar_jika_kuota_penuh(): void
    {
        // Create user
        $user = User::factory()->create(['role' => 'user']);

        // Create dokter
        $dokter = Dokter::factory()->create();

        // Create 20 antrians for today (max quota)
        Antrian::factory()->count(20)->create([
            'dokter_id' => $dokter->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'status' => 'WAITING',
        ]);

        // Login as user
        $this->actingAs($user);

        // Try to register 21st antrian
        $response = $this->post(route('antrian.store'), [
            'dokter_id' => $dokter->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Sakit kepala yang sangat parah dan demam tinggi.',
        ]);

        // Should fail with quota error
        $response->assertSessionHasErrors(['error' => 'Kuota antrian untuk dokter ini pada tanggal tersebut sudah penuh (maksimal 20)']);
    }

    public function test_user_tidak_bisa_daftar_dua_kali_ke_dokter_sama(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $dokter = Dokter::factory()->create();

        // Create first antrian
        Antrian::factory()->create([
            'user_id' => $user->id,
            'dokter_id' => $dokter->id,
            'tanggal_kunjungan' => now()->addDay(),
            'status' => 'WAITING',
        ]);

        // Login as user
        $this->actingAs($user);

        // Try to register second antrian to same doctor on same day
        $response = $this->post(route('antrian.store'), [
            'dokter_id' => $dokter->id,
            'tanggal_kunjungan' => now()->addDay(),
            'keluhan' => 'Sakit perut dan mual-mual.',
        ]);

        // Should fail with duplicate error
        $response->assertSessionHasErrors(['error' => 'Anda sudah mendaftar ke dokter ini pada tanggal yang sama']);
    }

    public function test_user_tidak_bisa_akses_antrian_user_lain(): void
    {
        // Create two users
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);

        // Create antrian belonging to user1
        $antrian = Antrian::factory()->create(['user_id' => $user1->id]);

        // Login as user2
        $this->actingAs($user2);

        // Try to access user1's antrian
        $response = $this->get(route('antrian.show', $antrian));

        // Should be forbidden (403)
        $response->assertStatus(403);
    }

    public function test_user_hanya_bisa_batalkan_antrian_waiting(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $waitingAntrian = Antrian::factory()->create([
            'user_id' => $user->id,
            'status' => 'WAITING',
        ]);

        $calledAntrian = Antrian::factory()->create([
            'user_id' => $user->id,
            'status' => 'CALLED',
        ]);

        $this->actingAs($user);

        // Should be able to cancel waiting antrian
        $response1 = $this->post(route('antrian.cancel', $waitingAntrian));
        $response1->assertRedirect(route('antrian.index'));
        $response1->assertSessionHas('success');

        // Should not be able to cancel called antrian
        $response2 = $this->post(route('antrian.cancel', $calledAntrian));
        $response2->assertStatus(403);
    }

    public function test_admin_bisa_ubah_status_antrian(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $antrian = Antrian::factory()->create(['status' => 'WAITING']);

        $this->actingAs($admin);

        $response = $this->put(route('admin.antrians.status', $antrian), [
            'status' => 'CALLED',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('antrians', [
            'id' => $antrian->id,
            'status' => 'CALLED',
        ]);
    }

    public function test_panggil_berikutnya_memanggil_antrian_waiting_terkecil(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Create multiple antrians with different numbers
        $antrian3 = Antrian::factory()->create([
            'nomor_antrian' => 3,
            'status' => 'WAITING',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $antrian1 = Antrian::factory()->create([
            'nomor_antrian' => 1,
            'status' => 'WAITING',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $antrian2 = Antrian::factory()->create([
            'nomor_antrian' => 2,
            'status' => 'WAITING',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('admin.antrians.panggil-berikutnya'));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Antrian with number 1 should be called
        $this->assertDatabaseHas('antrians', [
            'id' => $antrian1->id,
            'status' => 'CALLED',
        ]);

        // Others should remain WAITING
        $this->assertDatabaseHas('antrians', [
            'id' => $antrian2->id,
            'status' => 'WAITING',
        ]);
    }
}