<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [[
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt ('admin123321'),
            'role' => 'admin',
        ], [
            'name'=> 'Fitra',
            'email'=> 'fitra@test.com',
            'password'=> bcrypt ('user123'),
            'role'=> 'user',

        ], [
            'name'=> 'Budi',
            'email'=> 'budi@test.com',
            'password'=> bcrypt ('user1231'),
            'role'=> 'user',
        ]];

        foreach ($users as $u){
            User::create($u);
        }
    }

}
