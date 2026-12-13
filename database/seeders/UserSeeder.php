<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Cluster One Admin',
                'email' => 'admin@dmc1-masterguideclub.com',
                'password' => 'password',
                'role' => 'Admin',
                'approved_by'  => 1,
                'approved_at'  => now(),
            ],
            [
                'name' => 'Leon Scott Kennedy',
                'email' => 'viewer@dmc1-masterguideclub.com',
                'password' => 'password',
                'role' => 'Viewer',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'role' => $data['role'],
                    'email_verified_at' => now(),
                    'approved_by'       => $data['approved_by'] ?? null,
                    'approved_at'       => $data['approved_at'] ?? null,
                ]
            );
        }
    }
}
