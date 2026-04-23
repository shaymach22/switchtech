<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        

        $users = [
            
            [
                'name'              => 'Sami Ben Ali',
                'email'             => 'sami@shop.tn',
                'password'          => Hash::make('Vendor@1234'),
                'email_verified_at' => now(),
            ],
            [
                'name'              => 'Fatma Trabelsi',
                'email'             => 'fatma@shop.tn',
                'password'          => Hash::make('Vendor@1234'),
                'email_verified_at' => now(),
            ],
            [
                'name'              => 'Khaled Mansouri',
                'email'             => 'khaled@shop.tn',
                'password'          => Hash::make('Vendor@1234'),
                'email_verified_at' => now(),
            ],

            
            [
                'name'              => 'Amira Bouaziz',
                'email'             => 'amira@gmail.com',
                'password'          => Hash::make('User@1234'),
                'email_verified_at' => now(),
            ],
            [
                'name'              => 'Mohamed Chaabane',
                'email'             => 'mohamed@gmail.com',
                'password'          => Hash::make('User@1234'),
                'email_verified_at' => now(),
            ],
            [
                'name'              => 'Nour Essid',
                'email'             => 'nour@gmail.com',
                'password'          => Hash::make('User@1234'),
                'email_verified_at' => now(),
            ],
            [
                'name'              => 'Yassine Gharbi',
                'email'             => 'yassine@gmail.com',
                'password'          => Hash::make('User@1234'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert([
                ...$user,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
