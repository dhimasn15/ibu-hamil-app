<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Dhimas',
            'email' => 'dhimas@gmail.com',
            'password' => Hash::make('kampungilmu'), 
            'qr_code' => Str::uuid(),
        ]);
    }
}
