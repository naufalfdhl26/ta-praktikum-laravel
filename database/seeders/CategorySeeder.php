<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Category::create(['nama_category' => 'Elektronik']);
        Category::create(['nama_category' => 'Pakaian']);
        Category::create(['nama_category' => 'Makanan']);
        Category::create(['nama_category' => 'Kecantikan']);
    }
}
