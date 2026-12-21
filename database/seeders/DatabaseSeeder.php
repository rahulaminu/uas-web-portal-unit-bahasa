<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@unitbahasa.test'],
            [
                'name' => 'Dr. Hendra Wijaya',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@unitbahasa.test'],
            [
                'name' => 'Siti Rahmawati, M.Hum.',
                'password' => Hash::make('password'),
                'role' => 'editor',
            ],
        );

        $this->call(PortalContentSeeder::class);
    }
}
