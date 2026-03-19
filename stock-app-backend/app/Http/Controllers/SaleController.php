<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    // POST /sales
    public function store(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        // Vérifier stock
        if ($product->quantity < $request->quantity) {
            return response()->json([
                'message' => 'Stock insuffisant'
            ], 400);
        }

        // Mise à jour stock
        $product->quantity -= $request->quantity;
        $product->save();

        // Enregistrer vente
        $sale = Sale::create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $product->price * $request->quantity
        ]);

        StockMovement::create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'type' => 'out'
        ]);

        return response()->json($sale, 201);
    }
}
