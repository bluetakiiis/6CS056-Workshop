<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrNew(['email' => 'admin@example.com']);

        $user->forceFill([
            'name' => 'Admin',
            'password' => 'Admin@123',
            'role' => 'admin',
        ])->save();
    }
}
