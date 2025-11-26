<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'test one ',
                'email' => 'member1@member.com',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'test two',
                'email' => 'member2@member.com',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'test three',
                'email' => 'member3@member.com',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'test four',
                'email' => 'member4@member.com',
                'password' => bcrypt('12345678'),
            ],
        ];

        foreach ($members as $member) {
            $user = User::firstOrCreate(
                ['email' => $member['email']],
                $member
            );

            $user->assignRole('Member');
        }
    }
}
