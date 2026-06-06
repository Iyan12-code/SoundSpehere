@extends('layouts.app')
@php
    use Illuminate\Support\Facades\Storage;
@endphp
@section('title', 'Edit Alat Musik | SoundSphere')

@section('content')
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 mb-lg text-on-surface-variant font-label-md">
    <a class="hover:text-primary" href="{{ route('dashboard') }}">Dashboard</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <a class="hover:text-primary" href="{{ route('inventory.index') }}">Persediaan Alat Musik</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-primary font-bold">Edit Alat Musik</span>
</nav>

<form id="editInstrumentForm" action="{{ route('master.instruments.update', $instrument->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
<div class="grid grid-cols-12 gap-lg">
    <!-- Left Column: Visual Preview -->
    <div class="col-span-12 lg:col-span-4 space-y-lg">
        <div class="bg-surface-container rounded-xl border border-outline-variant p-lg overflow-hidden relative group shadow-md">
            <div class="aspect-square rounded-lg overflow-hidden bg-surface-container-highest mb-md relative">
                @if($instrument->image)
                    <img id="imagePreview" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ Storage::url($instrument->image) }}" alt="{{ $instrument->name }}">
                @else
                    <div id="imagePreviewContainer" class="w-full h-full flex flex-col items-center justify-center text-outline group-hover:scale-105 transition-transform duration-500">
                        <span class="material-symbols-outlined text-4xl mb-2">music_note</span>
                        <span class="font-label-md">No Image</span>
                    </div>
                    <img id="imagePreview" class="hidden w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="#" alt="Preview">
                @endif
            </div>
            <label for="imageUpload" class="w-full py-3 px-4 border border-outline border-dashed rounded-lg text-on-surface-variant font-label-md hover:bg-surface-container-high transition-colors flex items-center justify-center gap-2 cursor-pointer active:scale-[0.98]">
                <span class="material-symbols-outlined">add_a_photo</span>
                Ganti Foto Produk
            </label>
            <input type="file" name="image" id="imageUpload" class="hidden" accept="image/png, image/jpeg, image/webp" onchange="previewImage(this)" form="editInstrumentForm">
            <div class="mt-xl pt-lg border-t border-outline-variant">
                <h4 class="font-title-lg text-title-lg mb-sm text-on-surface">Informasi Terakhir</h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-on-surface-variant text-body-md">Status Stok</span>
                        <span class="bg-tertiary-container/20 text-tertiary-fixed px-3 py-1 rounded-full text-label-md">Menipis</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-on-surface-variant text-body-md">Terakhir Diperbarui</span>
                        <span class="text-on-surface text-body-md">{{ $instrument->updated_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-on-surface-variant text-body-md">Lokasi Gudang</span>
                        <span class="text-on-surface text-body-md">Section A-12</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Edit Form -->
    <div class="col-span-12 lg:col-span-8">
        <div class="bg-surface-container rounded-xl border border-outline-variant p-xl shadow-2xl">
            <div class="space-y-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                    <!-- Instrument Name -->
                    <div class="space-y-2 md:col-span-2">
                        <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider block">Instrument Name</label>
                        <input name="name" required class="w-full bg-surface-container-low border-b border-outline focus:border-primary focus:ring-0 text-body-lg py-3 transition-colors placeholder-outline-variant text-on-surface outline-none" type="text" value="{{ old('name', $instrument->name) }}">
                    </div>
                    <!-- Category -->
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider block">Category</label>
                        <div class="relative">
                            <select name="category_id" required class="w-full bg-surface-container-low border-b border-outline focus:border-primary focus:ring-0 text-body-md py-3 appearance-none cursor-pointer text-on-surface outline-none">
                                <option value="" disabled>Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $instrument->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-outline">expand_more</span>
                        </div>
                    </div>
                    <!-- Serial Number -->
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider block">Serial Number / Brand</label>
                        <input name="brand" class="w-full bg-surface-container-low border-b border-outline focus:border-primary focus:ring-0 text-body-md py-3 font-mono-sm text-on-surface outline-none" type="text" value="{{ old('brand', $instrument->brand) }}">
                    </div>
                    <!-- Stock -->
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider block">Current Stock</label>
                        <div class="flex items-center gap-4">
                            <button type="button" onclick="adjustStock(-1)" class="h-10 w-10 flex items-center justify-center rounded-lg bg-surface-container-high border border-outline-variant text-on-surface hover:bg-surface-container-highest transition-colors cursor-pointer active:scale-95">-</button>
                            <input name="stock" id="stock-input" class="w-20 text-center bg-surface-container-low border-b border-outline focus:border-primary focus:ring-0 text-body-lg font-bold text-on-surface outline-none" type="number" min="0" value="{{ old('stock', $instrument->stock) }}">
                            <button type="button" onclick="adjustStock(1)" class="h-10 w-10 flex items-center justify-center rounded-lg bg-surface-container-high border border-outline-variant text-on-surface hover:bg-surface-container-highest transition-colors cursor-pointer active:scale-95">+</button>
                        </div>
                    </div>
                    <!-- Price -->
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider block">Price (IDR)</label>
                        <div class="relative">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 text-on-surface-variant font-bold">Rp</span>
                            <!-- Removed comma formatting script for standard form post to ensure valid numeric save, or you handle in controller -->
                            <input name="price" id="price-input" required class="w-full bg-surface-container-low border-b border-outline focus:border-primary focus:ring-0 text-body-lg font-bold pl-8 py-3 text-on-surface outline-none" type="number" min="0" value="{{ old('price', $instrument->price) }}">
                        </div>
                    </div>
                </div>
                <!-- Description -->
                <div class="space-y-2">
                    <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider block">Description</label>
                    <textarea name="description" class="w-full bg-surface-container-low border border-outline focus:border-primary focus:ring-1 focus:ring-primary/20 rounded-lg text-body-md p-4 transition-all resize-none text-on-surface outline-none" rows="4">{{ old('description', $instrument->description) }}</textarea>
                </div>
                <!-- Actions -->
                <div class="flex items-center justify-end gap-4 pt-xl mt-xl border-t border-outline-variant">
                    <a href="{{ route('master.instruments.index') }}" class="px-8 py-3 rounded-full font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-highest transition-all active:scale-95 cursor-pointer text-center">
                        Batal
                    </a>
                    <button class="px-10 py-3 bg-primary-container text-on-primary-container rounded-full font-label-md text-label-md font-bold shadow-lg shadow-primary/20 hover:brightness-110 transition-all active:scale-95 flex items-center gap-2 cursor-pointer" type="submit">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">save</span>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Additional Metadata Section -->
        <div class="mt-lg grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <div class="bg-surface-container-low border border-outline-variant p-lg rounded-xl flex items-center gap-4 shadow-sm">
                <div class="h-12 w-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined">verified</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant">Quality Check</p>
                    <p class="text-body-md font-bold text-on-surface">Passed</p>
                </div>
            </div>
            <div class="bg-surface-container-low border border-outline-variant p-lg rounded-xl flex items-center gap-4 shadow-sm">
                <div class="h-12 w-12 rounded-full bg-secondary-container/30 flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined">local_shipping</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant">Delivery Mode</p>
                    <p class="text-body-md font-bold text-on-surface">Safe Handling</p>
                </div>
            </div>
            <div class="bg-surface-container-low border border-outline-variant p-lg rounded-xl flex items-center gap-4 shadow-sm">
                <div class="h-12 w-12 rounded-full bg-tertiary-container/20 flex items-center justify-center text-tertiary">
                    <span class="material-symbols-outlined">history</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant">Update History</p>
                    <p class="text-body-md font-bold text-on-surface">24 Logs</p>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
@endsection

@section('scripts')
<script>
    function adjustStock(amount) {
        const input = document.getElementById('stock-input');
        if (input) {
            let val = parseInt(input.value) || 0;
            val = val + amount;
            if (val < 0) val = 0;
            input.value = val;
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                var previewContainer = document.getElementById('imagePreviewContainer');
                if(previewContainer) previewContainer.classList.add('hidden');
                
                var imagePreview = document.getElementById('imagePreview');
                imagePreview.classList.remove('hidden');
                imagePreview.src = e.target.result;
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    const form = document.getElementById('editInstrumentForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const btn = form.querySelector('button[type="submit"]');
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[20px]">sync</span> Menyimpan...';
            btn.classList.add('opacity-80', 'cursor-not-allowed');
        });
    }
</script>
@endsection
