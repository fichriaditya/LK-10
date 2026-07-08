<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Mahasiswa;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_mahasiswa()
    {
        $data = [
            'nim' => '20260001',
            'nama' => 'Test Mahasiswa',
            'email' => 'mahasiswa@example.com',
        ];

        Mahasiswa::create($data);

        $this->assertDatabaseHas('mahasiswa', [
            'nim' => '20260001',
            'nama' => 'Test Mahasiswa',
        ]);
    }
}
