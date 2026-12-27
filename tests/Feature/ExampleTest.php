<?php

namespace Tests\Feature;

use App\Models\KomoditasPertanian;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_hello_world_page_is_available(): void
    {
        $this->get('/helloworld')
            ->assertOk()
            ->assertSee('Hello World');
    }

    public function test_homepage_displays_commodity_and_shelf_life_status(): void
    {
        KomoditasPertanian::create([
            'nama_komoditas' => 'Tomat',
            'kelompok_tani' => 'Kelompok Tani Maju',
            'stok_kg' => 125,
            'harga_per_kg' => 7000,
            'sisa_hari_simpan' => 2,
            'tanggal_panen' => '2026-12-24',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tomat')
            ->assertSee('Kelompok Tani Maju')
            ->assertSee('Kritis');
    }
}
