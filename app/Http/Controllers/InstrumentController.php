<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instrument;
use App\Models\Category;

class InstrumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Instrument::with('category');

        if ($request->filled('stock_filter')) {
            if ($request->stock_filter == 'kurang') {
                $query->where('stock', '<', 10)->where('stock', '>', 0);
            } elseif ($request->stock_filter == 'biasa') {
                $query->where('stock', '>=', 10);
            } elseif ($request->stock_filter == 'habis') {
                $query->where('stock', '<=', 0);
            }
        }

        $instruments = $query->latest()->paginate(10);

        $totalProduk = Instrument::count();
        $stokMenipis = Instrument::where('stock', '<', 10)->where('stock', '>', 0)->count();
        $valuasiAset = \Illuminate\Support\Facades\DB::table('instruments')->select(\Illuminate\Support\Facades\DB::raw('SUM(price * stock) as total'))->value('total') ?? 0;
        $habisTerjual = Instrument::where('stock', '<=', 0)->count();

        return view('instruments.index', compact('instruments', 'totalProduk', 'stokMenipis', 'valuasiAset', 'habisTerjual'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('instruments.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
    'category_id' => 'required|exists:categories,id',
    'name' => 'required|string|max:150',
    'brand' => 'nullable|string|max:100',
    'price' => 'required|numeric|min:0|max:9000000000000000',
    'stock' => 'required|integer|min:0',
    'description' => 'nullable|string',
    'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480',
]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('instruments', 'public');
            $validatedData['image'] = $imagePath;
        }

        $instrument = Instrument::create($validatedData);

        // Record initial stock as an inbound transaction if stock > 0
        if ($instrument->stock > 0) {
            \App\Models\StockTransaction::create([
                'instrument_id' => $instrument->id,
                'transaction_type' => 'masuk',
                'quantity' => $instrument->stock,
                'transaction_date' => now(),
                'description' => 'Stok awal (Penambahan Data Master)'
            ]);
        }

        return redirect()->route('master.instruments.index')->with('success', 'Alat musik berhasil ditambahkan.');
    }

    public function show($id)
    {
        $instrument = Instrument::with('category')->findOrFail($id);
        return view('instruments.show', compact('instrument'));
    }

    public function edit($id)
    {
        $instrument = Instrument::findOrFail($id);
        $categories = Category::all();
        return view('instruments.edit', compact('instrument', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'brand' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0|max:9000000000000000',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20480',
        ]);

        $instrument = Instrument::findOrFail($id);

        $oldStock = $instrument->stock;

        if ($request->hasFile('image')) {
            // Optionally delete old image here if needed:
            // if ($instrument->image) { Storage::disk('public')->delete($instrument->image); }
            $imagePath = $request->file('image')->store('instruments', 'public');
            $validatedData['image'] = $imagePath;
        }

        $instrument->update($validatedData);

        $newStock = $instrument->stock;
        if ($newStock > $oldStock) {
            \App\Models\StockTransaction::create([
                'instrument_id' => $instrument->id,
                'transaction_type' => 'masuk',
                'quantity' => $newStock - $oldStock,
                'transaction_date' => now(),
                'description' => 'Penyesuaian stok (Edit Data Master)'
            ]);
        } elseif ($newStock < $oldStock) {
            \App\Models\StockTransaction::create([
                'instrument_id' => $instrument->id,
                'transaction_type' => 'keluar',
                'quantity' => $oldStock - $newStock,
                'transaction_date' => now(),
                'description' => 'Penyesuaian stok (Edit Data Master)'
            ]);
        }

        return redirect()->route('master.instruments.index')->with('success', 'Alat musik berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $instrument = Instrument::findOrFail($id);
            // Delete related stock transactions first to prevent foreign key constraint violations
            $instrument->stockTransactions()->delete();
            $instrument->delete();
            
            return redirect()->route('master.instruments.index')->with('success', 'Alat musik beserta riwayat transaksinya berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.instruments.index')->with('error', 'Gagal menghapus alat musik. Data mungkin masih terhubung dengan tabel lain.');
        }
    }
}
