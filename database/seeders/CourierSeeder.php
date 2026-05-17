<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class CourierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Courier::create([
            'name' => 'Budiono Hadi Agung',
            'phone' => '081234567890',
            'email' => 'budiono@mail.com',
            'address' => 'Jakarta',
            'level' => 2,
            'is_active' => true,
        ]);

        Courier::create([
            'name' => 'Andi Saputra',
            'phone' => '081298765432',
            'email' => 'andi@mail.com',
            'address' => 'Bandung',
            'level' => 3,
            'is_active' => true,
        ]);

        Courier::create([
            'name' => 'Siti Rahma',
            'phone' => '081277788899',
            'email' => 'siti@mail.com',
            'address' => 'Surabaya',
            'level' => 1,
            'is_active' => true,
        ]);

        Courier::create([
            'name' => 'Dewi Lestari',
            'phone' => '081355566677',
            'email' => 'dewi@mail.com',
            'address' => 'Yogyakarta',
            'level' => 4,
            'is_active' => false,
        ]);

        Courier::create([
            'name' => 'Rizky Pratama',
            'phone' => '081366677788',
            'email' => 'rizky@mail.com',
            'address' => 'Malang',
            'level' => 5,
            'is_active' => true,
        ]);

        // Additional dummy data
        Courier::factory()->count(20)->create();
    }
}
