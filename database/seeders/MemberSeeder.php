<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => 'Ahmad Fauzi',    'email' => 'ahmad@member.com',  'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 1, Jakarta'],
            ['name' => 'Siti Nurhaliza',  'email' => 'siti@member.com',   'phone' => '081234567891', 'address' => 'Jl. Sudirman No. 25, Bandung'],
            ['name' => 'Budi Santoso',    'email' => 'budi@member.com',   'phone' => '081234567892', 'address' => 'Jl. Diponegoro No. 8, Surabaya'],
            ['name' => 'Dewi Lestari',    'email' => 'dewi@member.com',   'phone' => '081234567893', 'address' => 'Jl. Gatot Subroto No. 12, Yogyakarta'],
            ['name' => 'Rizki Pratama',   'email' => 'rizki@member.com',  'phone' => '081234567894', 'address' => 'Jl. Ahmad Yani No. 3, Semarang'],
        ];

        foreach ($members as $member) {
            User::firstOrCreate(
                ['email' => $member['email']],
                array_merge($member, [
                    'password' => Hash::make('password'),
                    'role'     => 'member',
                    'status'   => 'active',
                ])
            );
        }
    }
}
