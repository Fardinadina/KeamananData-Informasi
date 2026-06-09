<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Teknisi',
            'email'    => 'mahasiswa@gmail.com',
            'password' => Hash::make("12345678"),

       
            ]);

            User::create([
            'name'     => 'Teknisi',
            'email'    => 'fardinadina9364@gmail.com',
            'password' => Hash::make("12345678"),
            
       
            ]);
             User::create([
            'name'     => 'Teknisi',
            'email'    => 'vika1@gmail.com',
            'password' => Hash::make("12345678"),
            
       
            ]);
             User::create([
            'name'     => 'Admin',
            'email'    => 'vikamoa34@gmail.com',
            'password' => Hash::make("12345678"),
            
       
            ]);
    }
}
