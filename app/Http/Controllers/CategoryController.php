<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        $categories = $query->paginate(10)->appends($request->query());
        
        // Also pass some stats for the top cards if needed, or we can just count
        $totalCategories = Category::count();

        return view('categories.index', compact('categories', 'totalCategories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        Category::create($request->all());

        return redirect()->route('master.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);
        $instruments = $category->instruments()->paginate(10);
        
        $topBrands = $category->instruments()
            ->selectRaw('brand, count(*) as unit_count')
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->groupBy('brand')
            ->orderByDesc('unit_count')
            ->take(2)
            ->get();
            
        $totalStock = $category->instruments()->sum('stock');
        $availableCount = $category->instruments()->where('stock', '>', 0)->count();
        $outOfStockCount = $category->instruments()->where('stock', '=', 0)->count();

        return view('categories.show', compact('category', 'instruments', 'topBrands', 'totalStock', 'availableCount', 'outOfStockCount'));
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('master.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            
            // Loop through each instrument to delete its related transactions first
            // to prevent foreign key constraint violations
            foreach ($category->instruments as $instrument) {
                $instrument->stockTransactions()->delete();
                $instrument->delete();
            }
            
            // Delete the category itself
            $category->delete();

            return redirect()->route('master.categories.index')->with('success', 'Kategori dan semua instrumen terkait berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.categories.index')->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
