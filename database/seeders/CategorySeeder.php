<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Software',
            'description' => 'Perangkat Komputer bertulang lunak'
        ]);

        Category::create([
            'name' => 'Hardware',
            'description' => 'Perangkat Komputer bertulang keras'
        ]);
    }
}
