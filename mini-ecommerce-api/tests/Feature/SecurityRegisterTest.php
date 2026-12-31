<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase; 
use Tests\TestCase;

class SecurityRegisterTest extends TestCase
{
    use RefreshDatabase;

    // Kita ganti nama fungsinya agar diawali dengan kata "test" (menggunakan snake_case)
    public function testPenyerangTanpaTokenAdminHarusDipaksaMenjadiPembeli()
    {
        $payload = [
            'username' => 'test_hacker',
            'email' => 'test_hacker@mail.com',
            'no_tlp' => '+62 812-3456-7891',
            'password' => 'password123',
            'nama_lengkap' => 'Hacker',
            'role' => 'ADMIN' 
        ];

        // Tembak API registrasi publik
        $response = $this->postJson('/api/register', $payload);

        // Pastikan response code 200 dan rolenya didegradasi ke PEMBELI
        $response->assertStatus(200)
                 ->assertJsonPath('data.role', 'PEMBELI');
    }
}