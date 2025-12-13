<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'Yanira',
                'email' => 'yanira@example.com',
                'password' => Hash::make('123456'),
                'role' => 'admin',
            ],
            [
                'username' => 'Jose',
                'email' => 'Jose@example.com',
                'password' => Hash::make('123456'),
                'role' => 'user',
            ],
        ]);
    }
}
