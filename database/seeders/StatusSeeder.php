<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::create([
            'name' => 'Waiting',
            'description' => 'Masih dalam antrian'
        ]);

        Status::create([
            'name' => 'Processed',
            'description' => 'Sudah atau sedang diproses'
        ]);

        Status::create([
            'name' => 'Pending',
            'description' => 'Tidak hadir saat 3 kali pemanggilan dalam 1 siklus antrian'
        ]);

        Status::create([
            'name' => 'Cancelled',
            'description' => 'Dibatalkan oleh User sendiri atau otomatis oleh Sistem setelah Pending (tidak ada respon) dalam 3 siklus antrian'
        ]);

        Status::create([
            'name' => 'Done',
            'description' => 'Sudah diproses'
        ]);
    }
}
