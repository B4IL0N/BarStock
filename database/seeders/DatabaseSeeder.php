<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Encargado',
            'email' => 'encargado@bar.test',
            'password' => 'barcopas',
        ]);

        $this->call(BarSeeder::class);
    }
}
