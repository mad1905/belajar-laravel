<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaboratoriumTest extends TestCase
{
    // 1. Uji Skenario Normal (Positive Test)
    public function test_halaman_utama_direktori_laboratorium_dapat_diakses(): void
    {
        $response = $this->get('/laboratorium');

        $response->assertStatus(200);
        $response->assertSee('Direktori dan Inventaris Laboratorium Komputer');
        $response->assertSee('Lab Pemrograman Dasar');
        $response->assertSee('170 Unit PC');
    }

    // 2. Uji Skenario Penanganan Error (Exception Test)
    public function test_error_handling_saat_parameter_status_tidak_valid(): void
    {
        $response = $this->get('/laboratorium/status/RusakParah');

        $response->assertStatus(200);
        $response->assertSee('Peringatan Sistem:');
        $response->assertSee('tidak dikenali');
    }

    // 3. Uji Skenario Data Tidak Ditemukan (Negative Test 404)
    public function test_kode_laboratorium_tidak_terdaftar_menampilkan_404(): void
    {
        $response = $this->get('/laboratorium/detail/LAB-999');

        $response->assertStatus(404);
    }
}