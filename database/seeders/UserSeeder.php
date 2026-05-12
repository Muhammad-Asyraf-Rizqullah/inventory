<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin BotolKu',
            'email' => 'admin@botolku.com',
            'password' => bcrypt('admin123'), // Password untuk login
        ]);
    }
}