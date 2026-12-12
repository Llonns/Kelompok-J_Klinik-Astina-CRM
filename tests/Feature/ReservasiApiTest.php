<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReservasiApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dapat_mengambil_semua_data_reservasi()
    {
        $response = $this->getJson('/api/reservasi');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Daftar seluruh reservasi pasien',
                 ]);
    }

    public function test_dapat_membuat_reservasi_baru_via_api()
    {
        $payload = [
            'nama_pasien' => 'Test Pasien Automated',
            'no_wa' => '081299887766',
            'kategori_layanan' => 'Pemeriksaan Umum',
            'tanggal_kunjungan' => '2026-12-20',
            'sesi_jam' => 'Pagi (08:00 - 12:00 WIB)',
            'keluhan' => 'Pengujian otomatis feature test',
        ];

        $response = $this->postJson('/api/reservasi', $payload);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Reservasi pasien berhasil dibuat',
                 ]);

        $this->assertDatabaseHas('reservations', [
            'nama_pasien' => 'Test Pasien Automated',
            'no_wa' => '081299887766',
        ]);
    }

    public function test_gagal_membuat_reservasi_jika_payload_kosong()
    {
        $response = $this->postJson('/api/reservasi', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors([
                     'nama_pasien',
                     'no_wa',
                     'kategori_layanan',
                     'tanggal_kunjungan',
                     'sesi_jam',
                 ]);
    }
}