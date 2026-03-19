<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Ordinateur portable',  'price' => 1499.99, 'quantity' => 12],
            ['name' => 'Smartphone',            'price' => 799.99,  'quantity' => 25],
            ['name' => 'Casque sans fil',       'price' => 199.99,  'quantity' => 40],
            ['name' => 'Clavier mécanique',     'price' => 89.99,   'quantity' => 30],
            ['name' => 'Souris Bluetooth',      'price' => 49.99,   'quantity' => 50],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✅ ProductSeeder : ' . Product::count() . ' produits insérés.');
    }
}
