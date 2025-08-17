<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('menus')->insert([
            [
                'name' => 'Americano',
                'description' => 'Kopi hitam klasik tanpa gula, cocok untuk penikmat rasa kopi murni.',
                'price' => 18000,
                'image' => 'americano.jpeg',
                'status' => 'Available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kopsu Ulu',
                'description' => 'Kopi susu gula aren khas dengan cita rasa manis dan creamy.',
                'price' => 20000,
                'image' => 'kopsu-ulu.jpeg',
                'status' => 'Available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Milk Matcha',
                'description' => 'Matcha latte lembut dengan susu segar.',
                'price' => 22000,
                'image' => 'milk-matcha.jpeg',
                'status' => 'Available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Milk Strawberry',
                'description' => 'Minuman susu segar dengan rasa stroberi alami.',
                'price' => 22000,
                'image' => 'milk-strawberry.jpeg',
                'status' => 'Available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nasi Goreng',
                'description' => 'Nasi goreng spesial dengan bumbu khas.',
                'price' => 25000,
                'image' => 'nasi-goreng.jpeg',
                'status' => 'Available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Risol',
                'description' => 'Risol isi sayur dan daging dengan kulit renyah.',
                'price' => 8000,
                'image' => 'risol.jpeg',
                'status' => 'Available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Singkong',
                'description' => 'Singkong goreng gurih, cocok untuk camilan.',
                'price' => 7000,
                'image' => 'singkong.jpeg',
                'status' => 'Available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
