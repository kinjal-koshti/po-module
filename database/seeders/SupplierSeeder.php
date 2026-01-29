<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;


class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::insert([
            [
                'name' => 'ABC Pvt Ltd',
                'email' => 'abc@example.com',
                'phone' => '9999999999',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'XYZ Traders',
                'email' => 'xyz@example.com',
                'phone' => '8888888888',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Global Supplies',
                'email' => 'global@example.com',
                'phone' => '7777777777',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
