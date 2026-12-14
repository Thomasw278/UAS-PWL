<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Jonathan',
                'email' => 'admin@ukdw.ac.id',
                'password' => Hash::make('ukdwseru'),
                'role' => 'admin',
            ],
            [
                'name' => 'Pak Eko',
                'email' => 'pakeko@ukdw.ac.id',
                'password' => Hash::make('ukdwseru'),
                'role' => 'anggota',
            ],
            [
                'name' => 'wisnu',
                'email' => 'wisnu@ukdw.ac.id',
                'password' => Hash::make('ukdwseru'),
                'role' => 'anggota',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
