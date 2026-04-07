<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Brand::create(['nama_brand' => 'VegaTech']);
        Brand::create(['nama_brand' => 'ModaKu']);
        Brand::create(['nama_brand' => 'FreshFood']);
        Brand::create(['nama_brand' => 'BeautyGlow']);
    }
}
