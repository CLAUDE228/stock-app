<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Exports\SalesExport;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);
Route::post('/sales', [SaleController::class, 'store']);

Route::get('/sales-stats', function () {
    return \App\Models\Sale::selectRaw('DATE(created_at) as date, SUM(total_price) as total')
        ->groupBy('date')
        ->orderBy('date')
        ->get();
});

Route::get('/sales-monthly', function () {
    return \App\Models\Sale::selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
        ->groupBy('month')
        ->orderBy('month')
        ->get();
});

Route::get('/sales-yearly', function () {
    return \App\Models\Sale::selectRaw('YEAR(created_at) as year, SUM(total_price) as total')
        ->groupBy('year')
        ->orderBy('year')
        ->get();
});

Route::get('/stock-history', function () {
    return StockMovement::with('product')->latest()->get();
});

Route::get('/export/pdf', function () {
    $sales = \App\Models\Sale::all();

    $pdf = Pdf::loadView('pdf.sales', compact('sales'));

    return $pdf->download('sales.pdf');
});

Route::get('/export/excel', function () {
    return Excel::download(new SalesExport, 'sales.xlsx');
});

Route::get('/dashboard', function () {
    return [
        'total_products' => \App\Models\Product::count(),
        'out_of_stock' => \App\Models\Product::where('quantity', 0)->count(),
        'total_sales' => \App\Models\Sale::sum('total_price')
    ];
});
