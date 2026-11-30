<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['nis_nip' => 'LAB001'],
            [
                'name' => 'Laboran SIMLAB',
                'email' => 'laboran@simlab.test',
                'role' => 'laboran',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['nis_nip' => '2026001'],
            [
                'name' => 'Siswa Pertama',
                'email' => 'siswa1@simlab.test',
                'role' => 'siswa',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['nis_nip' => '2026002'],
            [
                'name' => 'Siswa Kedua',
                'email' => 'siswa2@simlab.test',
                'role' => 'siswa',
                'password' => Hash::make('password'),
            ]
        );
    }
}
