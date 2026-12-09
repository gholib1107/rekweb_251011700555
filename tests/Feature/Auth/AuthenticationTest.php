<?php

namespace Tests\Feature\Auth;

// Memanggil model User untuk membuat data pengguna
use App\Models\User;

// Digunakan untuk mereset database sebelum setiap pengujian
use Illuminate\Foundation\Testing\RefreshDatabase;

// Memanggil class TestCase untuk menjalankan pengujian Laravel
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    // Database akan di-reset sebelum setiap pengujian
    use RefreshDatabase;

    // 1. Menguji apakah halaman login dapat dibuka
    public function test_login_screen_can_be_rendered(): void
    {
        // Mengakses halaman login
        $response = $this->get('/login');

        // Memastikan halaman berhasil ditampilkan dengan status 200
        $response->assertStatus(200);
    }

    // 2. Menguji apakah pengguna dapat login menggunakan akun yang benar
    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        // Membuat data pengguna menggunakan User Factory
        $user = User::factory()->create();

        // Mengirim email dan password untuk login
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        // Memastikan pengguna berhasil login
        $this->assertAuthenticated();

        // Memastikan setelah login diarahkan ke halaman dashboard
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    // 3. Menguji apakah login ditolak ketika password salah
    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        // Membuat data pengguna
        $user = User::factory()->create();

        // Mencoba login menggunakan password yang salah
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        // Memastikan pengguna tidak berhasil login
        $this->assertGuest();
    }

    // 4. Menguji apakah pengguna dapat logout
    public function test_users_can_logout(): void
    {
        // Membuat data pengguna
        $user = User::factory()->create();

        // Login sebagai pengguna, kemudian mengakses proses logout
        $response = $this->actingAs($user)->post('/logout');

        // Memastikan pengguna sudah keluar dari akun
        $this->assertGuest();

        // Memastikan setelah logout diarahkan ke halaman login
        $response->assertRedirect('/login');
    }
}
