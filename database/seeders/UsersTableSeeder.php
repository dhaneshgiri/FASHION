<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Institution;
use Illuminate\Support\Facades\Hash;  

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'institution_id' => null,
            ]
        );

        // 2️⃣ Institution Admins for each institution with unique credentials
        $institutions = Institution::all();
        
        $adminCredentials = [
            1 => ['email' => 'namuna.admin@namuna.edu.np', 'password' => 'Namuna2024!'],
            2 => ['email' => 'iec.admin@iec.edu.np', 'password' => 'IEC2024!'],
            3 => ['email' => 'wlc.admin@wlc.edu.np', 'password' => 'WLC2024!'],
            4 => ['email' => 'fin.admin@fin.edu.np', 'password' => 'FIN2024!'],
            5 => ['email' => 'kfa.admin@kfa.edu.np', 'password' => 'KFA2024!'],
            6 => ['email' => 'ntac.admin@ntac.edu.np', 'password' => 'NTAC2024!'],
        ];

        foreach ($institutions as $institution) {
            $credentials = $adminCredentials[$institution->id] ?? [
                'email' => 'admin_'.$institution->id.'@example.com',
                'password' => 'password123'
            ];
            
            User::updateOrCreate(
                ['email' => $credentials['email']],
                [
                    'name' => $institution->name.' Admin',
                    'password' => Hash::make($credentials['password']),
                    'role' => 'institution_admin',
                    'institution_id' => $institution->id,   
                ]
            );
        }
    }
}

