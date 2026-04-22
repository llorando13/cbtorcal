<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Size;

class SizeSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = ['6','8','10','12','XS','S','M','L','XL'];
        foreach ($sizes as $s) {
            Size::firstOrCreate(['name' => $s]);
        }
    }
}


