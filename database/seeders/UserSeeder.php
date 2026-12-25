<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => 'admin123',
                'role' => 'admin',
            ],
            [
                'name' => 'Operator',
                'email' => 'operator@example.com',
                'password' => 'operator123',
                'role' => 'operator',
            ],
            [
                'name' => 'User',
                'email' => 'user@example.com',
                'password' => 'user123',
                'role' => 'user',
            ],
        ];

        foreach ($users as $user) {
            $record = User::firstOrNew(['email' => $user['email']]);
            $record->name = $user['name'];
            $record->password = $user['password'];
            $record->role = $user['role'];
            $record->save();
        }
    }
}