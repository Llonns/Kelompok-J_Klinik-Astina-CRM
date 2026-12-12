<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MasterDataApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dapat_mengambil_daftar_dokter_aktif()
    {
        $response = $this->getJson('/api/dokter');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Daftar dokter aktif Klinik Utama Astina',
                 ]);
    }

    public function test_dapat_mengambil_daftar_layanan_klinik()
    {
        $response = $this->getJson('/api/layanan');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Daftar layanan tersedia',
                 ]);
    }

    public function test_dapat_mengambil_daftar_template_crm()
    {
        $response = $this->getJson('/api/templates');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Daftar template WhatsApp CRM',
                 ]);
    }
}