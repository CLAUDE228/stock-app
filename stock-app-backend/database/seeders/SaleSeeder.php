<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('Aucun produit trouvé. Lance ProductSeeder en premier.');
            return;
        }

        // Vente 1 : 2 Ordinateurs portables
        $product1 = $products->firstWhere('name', 'Ordinateur portable');
        if ($product1) {
            Sale::create([
                'product_id'  => $product1->id,
                'quantity'    => 2,
                'total_price' => 2 * $product1->price,
            ]);
        }

        // Vente 2 : 5 Smartphones
        $product2 = $products->firstWhere('name', 'Smartphone');
        if ($product2) {
            Sale::create([
                'product_id'  => $product2->id,
                'quantity'    => 5,
                'total_price' => 5 * $product2->price,
            ]);
        }

        // Vente 3 : 3 Casques sans fil
        $product3 = $products->firstWhere('name', 'Casque sans fil');
        if ($product3) {
            Sale::create([
                'product_id'  => $product3->id,
                'quantity'    => 3,
                'total_price' => 3 * $product3->price,
            ]);
        }

        // Vente 4 : 1 Clavier mécanique
        $product4 = $products->firstWhere('name', 'Clavier mécanique');
        if ($product4) {
            Sale::create([
                'product_id'  => $product4->id,
                'quantity'    => 1,
                'total_price' => 1 * $product4->price,
            ]);
        }

        // Vente 5 : 4 Souris Bluetooth
        $product5 = $products->firstWhere('name', 'Souris Bluetooth');
        if ($product5) {
            Sale::create([
                'product_id'  => $product5->id,
                'quantity'    => 4,
                'total_price' => 4 * $product5->price,
            ]);
        }

        $this->command->info('✅ SaleSeeder : ' . Sale::count() . ' ventes insérées.');
    }
}
