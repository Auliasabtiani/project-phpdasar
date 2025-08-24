<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSedeer extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name'=>'ice crime',
            'code'=>'9999',
            'price'=>11.000
        ]);
        Product::create([
            'name'=>'brownise',
            'code'=>'9999',
            'price'=>40.000
        ]);
        Product::create([
            'name'=>'chocelate',
            'code'=>'9999',
            'price'=>13.000
        ]);
        Product::create([
            'name'=>'shusi',
            'code'=>'9999',
            'price'=>20.000
        ]);
        Product::create([
            'name'=>'tamago',
            'code'=>'9999',
            'price'=>20.000
        ]);
    }
}
