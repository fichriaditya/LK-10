<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'Fichri Aditya',
            'email' => 'fichri@example.com',
            'password' => bcrypt('password'),
        ]);

        \App\Models\Mahasiswa::create([
            'nim' => '242787372642',
            'nama' => 'Fichri Aditya',
            'email' => 'fichri.aditya@gmail.com',
        ]);

        \App\Models\Mahasiswa::create([
            'nim' => '123424',
            'nama' => 'warr 19',
            'email' => 'aryadaw@gmail.com',
        ]);
    }
}
