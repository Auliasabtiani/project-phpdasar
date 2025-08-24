<?php

namespace Database\Seeders;

use App\models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'Putri',
            'email'=>'Putri@gmail.com',
            'password'=>bcrypt('ketikajalah')
        ]);
        User::create([
            'name'=>'Putri',
            'email'=>'PutriAu@gmail.com',
            'password'=>bcrypt('sini guaketikin')
        ]);
    }
}
