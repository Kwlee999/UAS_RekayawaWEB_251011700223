<?php

namespace Tests\Feature;

use App\Models\AplikasiMobile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AplikasiMobileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_public_home_page(): void
    {
        AplikasiMobile::factory()->create([
            'nama_aplikasi' => 'WhatsApp Messenger',
            'gambar' => 'images/whatsapp.jpeg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Selamat Datang di Data Aplikasi Mobile')
            ->assertSee('id="navbarPublic"', false)
            ->assertSee('href="'.route('login').'"', false)
            ->assertDontSee('WhatsApp Messenger');
    }

    public function test_guest_can_open_login_form_from_public_navigation(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false);

        $this->get('/login')
            ->assertOk()
            ->assertSee('Form Login')
            ->assertSee('Masukkan username')
            ->assertSee('Masukkan password');
    }

    public function test_authenticated_user_sees_dashboard_and_logout_in_public_navigation(): void
    {
        $user = User::factory()->create(['username' => 'admin']);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Logout')
            ->assertSee('href="'.route('aplikasi-mobile.index').'"', false)
            ->assertSee('action="'.route('logout').'"', false);
    }

    public function test_guest_can_view_aplikasi_catalog_page(): void
    {
        AplikasiMobile::factory()->create([
            'nama_aplikasi' => 'WhatsApp Messenger',
            'gambar' => 'images/whatsapp.jpeg',
        ]);

        $this->get('/aplikasi')
            ->assertOk()
            ->assertSee('Daftar Aplikasi Mobile')
            ->assertSee('WhatsApp Messenger')
            ->assertSee('images/whatsapp.jpeg')
            ->assertDontSee('storage/images/whatsapp.jpeg');
    }

    public function test_aplikasi_catalog_paginates_six_cards_per_page(): void
    {
        foreach (['Alpha', 'Bravo', 'Charlie', 'Delta', 'Echo', 'Foxtrot', 'Golf'] as $nama) {
            AplikasiMobile::factory()->create(['nama_aplikasi' => $nama]);
        }

        $this->get('/aplikasi')
            ->assertOk()
            ->assertSee('Alpha')
            ->assertSee('Foxtrot')
            ->assertDontSee('Golf');

        $this->get('/aplikasi?page=2')
            ->assertOk()
            ->assertSee('Golf')
            ->assertDontSee('Alpha');
    }

    public function test_guest_can_view_about_and_contact_pages(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('Afif Efendi');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('Hubungi Kami')
            ->assertSee('Form Kontak');
    }

    public function test_guest_can_send_contact_message(): void
    {
        $this->post('/contact', [
            'nama' => 'Pengunjung',
            'email' => 'pengunjung@example.com',
            'subjek' => 'Pertanyaan Aplikasi',
            'pesan' => 'Halo, saya ingin bertanya tentang aplikasi ini.',
        ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pesan_kontaks', [
            'nama' => 'Pengunjung',
            'email' => 'pengunjung@example.com',
            'subjek' => 'Pertanyaan Aplikasi',
        ]);
    }

    public function test_contact_validation_fails_when_required_fields_are_empty(): void
    {
        $this->post('/contact', [
            'nama' => '',
            'email' => 'bukan-email',
            'subjek' => '',
            'pesan' => '',
        ])->assertSessionHasErrors(['nama', 'email', 'subjek', 'pesan']);

        $this->assertDatabaseCount('pesan_kontaks', 0);
    }

    public function test_guest_is_redirected_to_login_when_accessing_backend(): void
    {
        $this->get('/aplikasi-mobile')->assertRedirect('/login');
        $this->get('/aplikasi-mobile/export-pdf')->assertRedirect('/login');
        $this->get('/aplikasi-mobile/create')->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_password(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])
            ->assertRedirect(route('aplikasi-mobile.index'));

        $this->assertAuthenticated();
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'password-salah',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_view_backend_index(): void
    {
        $user = User::factory()->create(['username' => 'admin']);
        AplikasiMobile::factory()->create(['nama_aplikasi' => 'Spotify']);

        $this->actingAs($user)
            ->get('/aplikasi-mobile')
            ->assertOk()
            ->assertSee('Spotify')
            ->assertSee('Data Aplikasi Mobile');
    }

    public function test_authenticated_user_can_create_aplikasi_mobile(): void
    {
        $user = User::factory()->create(['username' => 'admin']);

        $this->actingAs($user)
            ->post('/aplikasi-mobile', [
                'nama_aplikasi' => 'GoJek',
                'developer' => 'PT GoTo Gojek Tokopedia',
                'versi' => '4.85.0',
                'deskripsi' => 'Aplikasi transportasi dan pesan antar makanan.',
            ])
            ->assertRedirect(route('aplikasi-mobile.index'));

        $this->assertDatabaseHas('aplikasi_mobiles', [
            'nama_aplikasi' => 'GoJek',
            'developer' => 'PT GoTo Gojek Tokopedia',
            'versi' => '4.85.0',
        ]);
    }

    public function test_create_validation_fails_when_required_fields_are_empty(): void
    {
        $user = User::factory()->create(['username' => 'admin']);

        $this->actingAs($user)
            ->post('/aplikasi-mobile', [
                'nama_aplikasi' => '',
                'developer' => '',
                'versi' => '',
                'deskripsi' => '',
            ])
            ->assertSessionHasErrors(['nama_aplikasi', 'developer', 'versi', 'deskripsi']);

        $this->assertDatabaseCount('aplikasi_mobiles', 0);
    }

    public function test_authenticated_user_can_upload_gambar_when_creating(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['username' => 'admin']);

        $this->actingAs($user)
            ->post('/aplikasi-mobile', [
                'nama_aplikasi' => 'Tokopedia',
                'developer' => 'Tokopedia',
                'versi' => '3.272.0',
                'deskripsi' => 'Aplikasi e-commerce Indonesia.',
                'gambar' => UploadedFile::fake()->image('tokopedia.jpg'),
            ])
            ->assertRedirect(route('aplikasi-mobile.index'));

        $aplikasi = AplikasiMobile::first();
        $this->assertNotNull($aplikasi->gambar);
        Storage::disk('public')->assertExists($aplikasi->gambar);
    }

    public function test_authenticated_user_can_update_aplikasi_mobile(): void
    {
        $user = User::factory()->create(['username' => 'admin']);
        $aplikasi = AplikasiMobile::factory()->create([
            'nama_aplikasi' => 'Nama Lama',
            'gambar' => 'aplikasi_mobile/lama.jpg',
        ]);

        $this->actingAs($user)
            ->put('/aplikasi-mobile/'.$aplikasi->id_aplikasi, [
                'nama_aplikasi' => 'Nama Baru',
                'developer' => 'Developer Baru',
                'versi' => '9.9.9',
                'deskripsi' => 'Deskripsi yang sudah diperbarui.',
            ])
            ->assertRedirect(route('aplikasi-mobile.index'));

        $this->assertDatabaseHas('aplikasi_mobiles', [
            'id_aplikasi' => $aplikasi->id_aplikasi,
            'nama_aplikasi' => 'Nama Baru',
            'versi' => '9.9.9',
            'gambar' => 'aplikasi_mobile/lama.jpg',
        ]);
    }

    public function test_authenticated_user_can_delete_aplikasi_mobile(): void
    {
        $user = User::factory()->create(['username' => 'admin']);
        $aplikasi = AplikasiMobile::factory()->create();

        $this->actingAs($user)
            ->delete('/aplikasi-mobile/'.$aplikasi->id_aplikasi)
            ->assertRedirect(route('aplikasi-mobile.index'));

        $this->assertDatabaseMissing('aplikasi_mobiles', ['id_aplikasi' => $aplikasi->id_aplikasi]);
    }

    public function test_authenticated_user_can_export_pdf_report(): void
    {
        $user = User::factory()->create(['username' => 'admin']);
        AplikasiMobile::factory()->create([
            'nama_aplikasi' => 'Instagram',
            'gambar' => 'images/instagram.jpeg',
        ]);

        $this->actingAs($user)
            ->get('/aplikasi-mobile/export-pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_gambar_path_resolves_public_images_and_fallback(): void
    {
        $denganGambarPublik = AplikasiMobile::factory()->make(['gambar' => 'images/whatsapp.jpeg']);
        $gambarHilang = AplikasiMobile::factory()->make(['gambar' => 'images/tidak-ada.jpeg']);
        $tanpaGambar = AplikasiMobile::factory()->make(['gambar' => null]);

        $this->assertSame(public_path('images/whatsapp.jpeg'), $denganGambarPublik->gambar_path);
        $this->assertSame(public_path('images/no-image.png'), $gambarHilang->gambar_path);
        $this->assertSame(public_path('images/no-image.png'), $tanpaGambar->gambar_path);
    }

    public function test_gambar_url_resolves_bare_filename_from_public_images(): void
    {
        $aplikasi = AplikasiMobile::factory()->make(['gambar' => 'whatsapp.jpeg']);

        $this->assertSame(asset('images/whatsapp.jpeg'), $aplikasi->gambar_url);
    }
}
