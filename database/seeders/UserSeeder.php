<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'mahasiswa@example.test'],
            [
                'name' => 'Mahasiswa Praktikum',
                'password' => Hash::make('AdminWeb123!'),
            ]
        );
        $admin->role = 'admin';
        $admin->save();

        $pembaca = User::updateOrCreate(
            ['email' => 'pembaca@example.test'],
            [
                'name' => 'Pembaca Uji',
                'password' => Hash::make('BacaWeb123!'),
            ]
        );
        $pembaca->role = 'pembaca';
        $pembaca->save();
    }
}
