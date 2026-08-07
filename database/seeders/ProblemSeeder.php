<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Problem;

class ProblemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Problem::create([
            'name' => 'Install/Uninstall Aplikasi',
            'description' => 'Permintaan pemasangan dan atau melepas pemasangan Aplikasi pada perangkat User',
            'category_id' => 1
        ]);

        Problem::create([
            'name' => 'Problem Login Aplikasi',
            'description' => 'Kendala dalam proses autentikasi pada Aplikasi Web dan atau Mobile',
            'category_id' => 1
        ]);

        Problem::create([
            'name' => 'Problem Email/Sharepoint Folder',
            'description' => 'Kendala transaksi pesan pada akun Email dan atau folder akun Sharepoint',
            'category_id' => 1
        ]);

        Problem::create([
            'name' => 'Request Setting WiFi/VPN',
            'description' => 'Permintaan pemasangan dan atau perubahan jaringan internet pada perangkat User',
            'category_id' => 1
        ]);

        Problem::create([
            'name' => 'Other (Software)',
            'description' => 'Permintaan atau kendala lainnya mengenai perangkat lunak',
            'category_id' => 1
        ]);

        Problem::create([
            'name' => 'Install Ulang Notebook/PC',
            'description' => 'Permintaan pemasangan ulang Sistem Operasi pada perangkat User',
            'category_id' => 2
        ]);

        Problem::create([
            'name' => 'Pergantian Sparepart Notebook/PC',
            'description' => 'Permintaan penggantian Periferal tertentu pada perangkat User',
            'category_id' => 2
        ]);

        Problem::create([
            'name' => 'Request Pengadaan Perangkat IT',
            'description' => 'Permintaan pengadaan perangkat baru seperti Notebook dan atau PC',
            'category_id' => 2
        ]);

        Problem::create([
            'name' => 'Other (Hardware)',
            'description' => 'Permintaan atau kendala lainnya mengenai perangkat keras',
            'category_id' => 2
        ]);
    }
}
