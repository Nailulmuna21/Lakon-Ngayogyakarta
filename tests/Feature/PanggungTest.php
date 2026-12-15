<?php

namespace Tests\Feature;

use App\Models\Hidangan;
use App\Models\User;
use Database\Seeders\KontenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanggungTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(KontenSeeder::class);
    }

    public function test_halaman_publik_terbuka(): void
    {
        foreach (['/', '/peta', '/masuk', '/daftar'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_panggung_memuat_lakon_dan_tautan_lama_diarahkan(): void
    {
        $h = Hidangan::first();
        $this->get('/')->assertOk()->assertSee($h->nama);
        $this->get('/hidangan/'.$h->slug)->assertRedirect('/#hidangan/'.$h->slug);
        $this->get('/hidangan/tidak-ada')->assertNotFound();
    }

    public function test_babak_video_dan_ilustrasi_ikut_terkirim(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Layar Pertunjukan', false)
            ->assertSee('img\/kuliner\/gudeg-yogyakarta.svg', false);
    }

    public function test_tamu_tidak_bisa_memakai_tiket(): void
    {
        $this->get('/tiket')->assertRedirect('/masuk');
        $this->postJson('/tiket/hidangan/'.Hidangan::first()->id)->assertUnauthorized();
    }

    public function test_pendaftaran_membuat_akun_pengunjung_biasa(): void
    {
        $this->post('/daftar', [
            'name' => 'Sari', 'email' => 'sari@test.id',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect();

        $this->assertAuthenticated();
        $this->assertFalse((bool) User::where('email', 'sari@test.id')->first()->is_dalang);
    }

    public function test_user_login_bisa_menyimpan_dan_melepas_tiket(): void
    {
        $u = User::create(['name' => 'Sari', 'email' => 'sari@test.id', 'password' => 'rahasia123']);
        $h = Hidangan::first();

        $this->actingAs($u)->postJson('/tiket/hidangan/'.$h->id)->assertOk()->assertJson(['ada' => true, 'jumlah' => 1]);
        $this->actingAs($u)->get('/tiket')->assertOk();
        $this->actingAs($u)->postJson('/tiket/hidangan/'.$h->id)->assertOk()->assertJson(['ada' => false, 'jumlah' => 0]);
        $this->actingAs($u)->postJson('/tiket/bukan-tipe/1')->assertNotFound();
    }

    public function test_dalang_wajib_login(): void
    {
        $this->get('/dalang')->assertRedirect('/dalang/login');

        $biasa = new User(['name' => 'Biasa', 'email' => 'biasa@test.id', 'password' => 'rahasia123']);
        $biasa->save();
        $this->actingAs($biasa)->get('/dalang')->assertRedirect('/dalang/login');

        $dalang = new User(['name' => 'Dalang', 'email' => 'dalang@test.id', 'password' => 'rahasia123']);
        $dalang->is_dalang = true;
        $dalang->save();
        $this->actingAs($dalang)->get('/dalang')->assertOk();
        $this->actingAs($dalang)->get('/dalang/hidangan')->assertOk();
    }
}
