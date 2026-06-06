<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockTransaction;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = StockTransaction::with(['instrument', 'instrument.category'])
                                 ->orderByDesc('transaction_date');

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }
        
        if ($request->filled('type')) {
            $query->where('transaction_type', $request->type);
        }

        $transactions = $query->paginate(5)->appends($request->all());

        $totalValuation = \App\Models\Instrument::selectRaw('SUM(price * stock) as total_valuation')->value('total_valuation') ?? 0;
        
        $lowStockItems = \App\Models\Instrument::where('stock', '<', 10)->get();
        $lowStockCount = $lowStockItems->count();
        $lowStockUnitTotal = $lowStockItems->sum('stock');

        return view('reports', compact('transactions', 'totalValuation', 'lowStockCount', 'lowStockUnitTotal'));
    }
}
