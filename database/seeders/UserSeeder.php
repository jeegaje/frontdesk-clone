<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'role_id' => 1,
            'name' => 'Primata Modern',
            'email' => 'primatampan@opencloud.id',
            'email_verified_at' => date('Y-m-d H:i:s'),
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => 2,
            'name' => 'OP 1',
            'email' => 'op1@opencloud.id',
            'email_verified_at' => date('Y-m-d H:i:s'),
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => 2,
            'name' => 'OP 2',
            'email' => 'op2@opencloud.id',
            'email_verified_at' => date('Y-m-d H:i:s'),
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => 2,
            'name' => 'Operator Nakal',
            'email' => 'bad.operator@opencloud.id',
            'email_verified_at' => date('Y-m-d H:i:s'),
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => 2,
            'name' => 'Operator Medioker',
            'email' => 'mid.operator@opencloud.id',
            'email_verified_at' => date('Y-m-d H:i:s'),
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => 2,
            'name' => 'Operator Baik',
            'email' => 'gud.operator@opencloud.id',
            'email_verified_at' => date('Y-m-d H:i:s'),
            'password' => Hash::make('password'),
        ]);
    }
}
