<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'name' => 'Administrator',
            'description' => 'Mengelola Sistem dengan hak akses penuh'
        ]);

        Role::create([
            'name' => 'Operator',
            'description' => 'Mengelola antrian dan melayani User'
        ]);
    }
}
