<?php

namespace Database\Seeders;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('Aucun produit trouvé. Lance ProductSeeder en premier.');
            return;
        }

        $movements = [
            // Entrées de stock initiales
            ['product' => 'Ordinateur portable',  'quantity' => 20,  'type' => 'entrée'],
            ['product' => 'Smartphone',            'quantity' => 50,  'type' => 'entrée'],
            ['product' => 'Casque sans fil',       'quantity' => 60,  'type' => 'entrée'],
            ['product' => 'Clavier mécanique',     'quantity' => 30,  'type' => 'entrée'],
            ['product' => 'Souris Bluetooth',      'quantity' => 45,  'type' => 'entrée'],

            // Sorties liées aux ventes
            ['product' => 'Ordinateur portable',  'quantity' => 2,   'type' => 'sortie'],
            ['product' => 'Smartphone',            'quantity' => 5,   'type' => 'sortie'],
            ['product' => 'Casque sans fil',       'quantity' => 3,   'type' => 'sortie'],
            ['product' => 'Clavier mécanique',     'quantity' => 1,   'type' => 'sortie'],
            ['product' => 'Souris Bluetooth',      'quantity' => 4,   'type' => 'sortie'],

            // Ajustements de stock
            ['product' => 'Ordinateur portable',  'quantity' => 5,   'type' => 'ajustement'],
            ['product' => 'Smartphone',            'quantity' => 10,  'type' => 'ajustement'],
        ];

        foreach ($movements as $movement) {
            $product = $products->firstWhere('name', $movement['product']);
            if ($product) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'quantity'   => $movement['quantity'],
                    'type'       => $movement['type'],
                ]);
            }
        }

        $this->command->info('✅ StockMovementSeeder : ' . StockMovement::count() . ' mouvements insérés.');
    }
}
