<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instrument;
use App\Models\StockTransaction;

class InventoryController extends Controller
{
    public function index()
    {
        $instruments = Instrument::with('category')->get();
        $totalStock = Instrument::sum('stock');
        $lowStock = Instrument::where('stock', '<=', 5)->count();
        $query = StockTransaction::with('instrument')->orderByDesc('created_at');
        
        if (request()->has('type') && in_array(request('type'), ['masuk', 'keluar'])) {
            $query->where('transaction_type', request('type'));
        }
        
        $recentTransactions = $query->take(10)->get();
        
        return view('inventory.index', compact('instruments', 'totalStock', 'lowStock', 'recentTransactions'));
    }

    public function inboundForm()
    {
        $instruments = Instrument::all();
        $totalStock = Instrument::sum('stock');
        $recentTransactions = StockTransaction::with('instrument')->where('transaction_type', 'masuk')->orderByDesc('created_at')->take(3)->get();
        return view('inventory.inbound', compact('instruments', 'totalStock', 'recentTransactions'));
    }

    public function storeInbound(Request $request)
    {
        $request->validate([
            'instrument' => 'required|exists:instruments,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $instrument = Instrument::findOrFail($request->instrument);
        $instrument->stock += $request->quantity;
        $instrument->save();

        $description = $request->notes;
        if ($request->supplier) {
            $description = "Vendor: " . $request->supplier . " | " . $description;
        }

        StockTransaction::create([
            'instrument_id' => $instrument->id,
            'transaction_type' => 'masuk',
            'quantity' => $request->quantity,
            'transaction_date' => $request->date,
            'description' => $description
        ]);

        return redirect()->route('inventory.index')->with('success', 'Transaksi barang masuk berhasil dicatat.');
    }

    public function outboundForm()
    {
        $instruments = Instrument::with(['stockTransactions' => function($q) {
            $q->where('transaction_type', 'keluar')->orderByDesc('transaction_date');
        }])->get();
        return view('inventory.outbound', compact('instruments'));
    }

    public function storeOutbound(Request $request)
    {
        $request->validate([
            'instrument' => 'required|exists:instruments,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'destination' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $instrument = Instrument::findOrFail($request->instrument);

        if ($instrument->stock < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi untuk jumlah keluar yang diminta.']);
        }

        $instrument->stock -= $request->quantity;
        $instrument->save();

        $description = $request->notes;
        if ($request->destination) {
            $description = "Tujuan: " . $request->destination . " | " . $description;
        }

        StockTransaction::create([
            'instrument_id' => $instrument->id,
            'transaction_type' => 'keluar',
            'quantity' => $request->quantity,
            'transaction_date' => $request->date,
            'description' => $description
        ]);

        return redirect()->route('inventory.index')->with('success', 'Transaksi barang keluar berhasil dicatat.');
    }
}
