<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Recommendation;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'pin' => '12345',
        ]);

        // Create cashier user
        User::create([
            'name' => 'Cashier',
            'email' => 'cashier@pos.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
            'pin' => '12345',
        ]);

        // Create sample products
        $roti = Product::create([
            'name' => 'Roti',
            'sku' => 'ROT001',
            'barcode' => '123456789012',
            'price' => 5000,
            'stock' => 50,
            'category' => 'Bakery',
        ]);

        $selai = Product::create([
            'name' => 'Selai',
            'sku' => 'SEL001',
            'barcode' => '123456789013',
            'price' => 15000,
            'stock' => 20,
            'category' => 'Spread',
        ]);

        $margarin = Product::create([
            'name' => 'Margarin',
            'sku' => 'MAR001',
            'barcode' => '123456789014',
            'price' => 10000,
            'stock' => 30,
            'category' => 'Spread',
        ]);

        $kopi = Product::create([
            'name' => 'Kopi',
            'sku' => 'KOP001',
            'barcode' => '123456789015',
            'price' => 20000,
            'stock' => 15,
            'category' => 'Beverage',
        ]);

        $gula = Product::create([
            'name' => 'Gula',
            'sku' => 'GUL001',
            'barcode' => '123456789016',
            'price' => 12000,
            'stock' => 25,
            'category' => 'Sweetener',
        ]);

        // Create recommendations
        Recommendation::create(['product_id' => $roti->id, 'recommended_product_id' => $selai->id, 'weight' => 5]);
        Recommendation::create(['product_id' => $roti->id, 'recommended_product_id' => $margarin->id, 'weight' => 4]);
        Recommendation::create(['product_id' => $kopi->id, 'recommended_product_id' => $gula->id, 'weight' => 3]);
    }
}