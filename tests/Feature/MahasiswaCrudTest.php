<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class MahasiswaCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_store_mahasiswa()
    {
        $user = User::factory()->create();

        $payload = [
            'nim' => '20260002',
            'nama' => 'Feature Mahasiswa',
            'email' => 'feature@example.com',
        ];

        $response = $this->actingAs($user)->post('/form-mahasiswa', $payload);

        $response->assertRedirect('/form-mahasiswa');

        $this->assertDatabaseHas('mahasiswa', [
            'nim' => '20260002',
            'nama' => 'Feature Mahasiswa',
        ]);
    }
}
