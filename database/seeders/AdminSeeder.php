<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Admin One',
                'email' => 'admin1@admin.com',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Admin Two',
                'email' => 'admin2@admin.com',
                'password' => bcrypt('12345678'),
            ],
        ];

        foreach ($admins as $admin) {
            $user = User::firstOrCreate(
                ['email' => $admin['email']],
                $admin
            );

            $user->assignRole('Admin');
        }
    }
}
