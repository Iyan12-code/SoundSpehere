<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instrument;
use App\Models\Category;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Instrument::count(); // "total barang"
        $totalStock = Instrument::sum('stock'); // total stok keseluruhan
        
        $lowStockItems = Instrument::where('stock', '<', 10)->get();
        $lowStockAlerts = $lowStockItems->count();
        
        $totalStockIn = StockTransaction::where('transaction_type', 'masuk')->sum('quantity');
        $totalStockOut = StockTransaction::where('transaction_type', 'keluar')->sum('quantity');
        
        $highestStockInstrument = Instrument::orderByDesc('stock')->first();
        
        $recentTransactions = StockTransaction::with('instrument')->orderByDesc('created_at')->take(5)->get();

        return view('dashboard', compact(
            'totalBarang',
            'totalStock', 
            'lowStockAlerts', 
            'totalStockIn', 
            'totalStockOut', 
            'highestStockInstrument', 
            'recentTransactions', 
            'lowStockItems'
        ));
    }

    public function chartData()
    {
        // Placeholder data – replace with real valuation logic
        $categories = Category::with('instruments')->get()->map(function($cat){
            $value = $cat->instruments->sum(function($inst){
                // Assume each instrument has a 'price' column; fallback to 0
                return ($inst->price ?? 0) * ($inst->stock ?? 0);
            });
            return ['category' => $cat->name, 'value' => $value];
        })->sortByDesc('value')->values();
        $total = $categories->sum('value');
        return response()->json(['categories' => $categories, 'total' => $total]);
    }
}
