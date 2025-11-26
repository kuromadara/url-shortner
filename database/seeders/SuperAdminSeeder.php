<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'daya.sa@sadmin.com'],
            [
                'name' => 'Daya',
                'password' => bcrypt('12345678'),
            ]
        );

        $user->assignRole('SuperAdmin');
    }
}
