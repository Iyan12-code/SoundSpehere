@extends('layouts.app')

@section('title', 'SoundSphere - Tambah Alat Musik')

@section('content')
<!-- Breadcrumbs -->
<div class="mb-xl">
    <nav class="flex items-center gap-sm text-outline font-label-md mb-xs">
        <a href="{{ route('master.instruments.index') }}" class="hover:text-primary">Inventory</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-primary-fixed-dim font-bold">Tambah Alat Musik</span>
    </nav>
</div>

<div class="mb-xl">
    <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mb-xs">Tambah Instrumen Baru</h2>
    <p class="font-body-md text-on-surface-variant">Lengkapi detail instrumen musik untuk ditambahkan ke dalam sistem inventaris.</p>
</div>

<form id="addInstrumentForm" action="{{ route('master.instruments.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl">
        <!-- Form Section -->
        <div class="lg:col-span-8 bg-surface-container-low border border-outline-variant rounded-2xl p-xl shadow-lg">
            <div class="space-y-lg">
            
            <div class="space-y-xs">
                <label class="font-label-md text-label-md text-on-surface-variant font-bold block mb-2">Nama Instrumen</label>
                <input type="text" name="name" required placeholder="Contoh: Fender Stratocaster Custom Shop" class="w-full bg-[#1A212E] border border-outline-variant rounded-xl p-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all placeholder:text-outline/50 shadow-inner">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant font-bold block mb-2">Kategori</label>
                    <div class="relative">
                        <select name="category_id" required class="w-full bg-[#1A212E] border border-outline-variant rounded-xl p-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all appearance-none shadow-inner">
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>

                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant font-bold block mb-2">Nomor Seri</label>
                    <input type="text" name="brand" placeholder="SN-XXXX-XXXX" class="w-full bg-[#1A212E] border border-outline-variant rounded-xl p-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all placeholder:text-outline/50 shadow-inner">
                </div>

                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant font-bold block mb-2">Jumlah Stok</label>
                    <div class="relative">
                        <input type="number" name="stock" min="0" required placeholder="0" class="w-full bg-[#1A212E] border border-outline-variant rounded-xl py-4 pl-4 pr-16 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all placeholder:text-outline/50 shadow-inner">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-outline font-label-md">Unit</span>
                    </div>
                </div>

                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant font-bold block mb-2">Harga Jual (IDR)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-outline font-label-md">Rp</span>
                        <input type="number" name="price" min="0" required placeholder="15.000.000" class="w-full bg-[#1A212E] border border-outline-variant rounded-xl py-4 pl-12 pr-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all placeholder:text-outline/50 shadow-inner">
                    </div>
                </div>
            </div>

            <div class="space-y-xs pt-sm">
                <label class="font-label-md text-label-md text-on-surface-variant font-bold block mb-2">Deskripsi Detail</label>
                <textarea name="description" rows="5" placeholder="Tuliskan spesifikasi lengkap, kondisi, dan kelengkapan instrumen..." class="w-full bg-[#1A212E] border border-outline-variant rounded-xl p-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none placeholder:text-outline/50 shadow-inner"></textarea>
            </div>

            <div class="flex justify-end gap-md pt-lg border-t border-outline-variant/30 mt-xl">
                <a href="{{ route('master.instruments.index') }}" class="px-8 py-3 rounded-full font-label-md text-label-md text-on-surface-variant border border-outline-variant hover:bg-white/5 transition-colors cursor-pointer flex items-center justify-center">BATAL</a>
                <button type="submit" class="bg-[#5B9CFF] text-black px-8 py-3 rounded-full font-label-md text-label-md font-bold hover:bg-[#8CAEFF] transition-colors flex items-center gap-sm shadow-[0_0_20px_rgba(91,156,255,0.2)] cursor-pointer">
                    <span class="material-symbols-outlined text-sm font-bold">add</span>
                    Tambah Instrumen
                </button>
            </div>
            </div>
        </div>


    <!-- Right Column (Preview & Info) -->
    <div class="lg:col-span-4 space-y-lg">
        <!-- Upload Box -->
        <label for="imageUpload" class="block bg-transparent border-2 border-dashed border-outline-variant/60 rounded-2xl p-xl flex flex-col items-center justify-center h-[240px] hover:border-[#5B9CFF] hover:bg-[#5B9CFF]/5 transition-colors cursor-pointer group relative overflow-hidden">
            <input type="file" name="image" id="imageUpload" class="hidden" accept="image/png, image/jpeg, image/webp" onchange="previewImage(this)" form="addInstrumentForm">
            
            <div id="uploadPlaceholder" class="flex flex-col items-center">
                <div class="w-16 h-16 bg-[#2D3E5E] rounded-full flex items-center justify-center text-[#AEC6FF] mb-lg group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-[32px]">image</span>
                </div>
                <h4 class="font-headline-sm text-headline-sm text-white mb-2 text-center">Upload Foto Instrumen</h4>
                <p class="font-body-sm text-body-sm text-outline text-center">Format: JPG, PNG, WEBP<br>Maks: 5MB</p>
            </div>
            
            <img id="imagePreview" src="#" alt="Preview" class="hidden absolute inset-0 w-full h-full object-cover">
        </label>

        <!-- Tips Panel -->
        <div class="bg-[#1A212E] border border-outline-variant rounded-2xl p-xl shadow-lg">
            <div class="flex items-center gap-sm mb-lg">
                <span class="material-symbols-outlined text-[#AEC6FF]">lightbulb</span>
                <h4 class="font-headline-sm text-headline-sm text-[#AEC6FF] font-bold">Tips Inventaris</h4>
            </div>
            <ul class="space-y-md">
                <li class="flex items-start gap-md">
                    <div class="w-1.5 h-1.5 rounded-full bg-[#AEC6FF] mt-2 shrink-0"></div>
                    <p class="font-body-md text-body-md text-outline leading-relaxed">Pastikan nomor seri sesuai dengan fisik instrumen untuk validitas garansi.</p>
                </li>
                <li class="flex items-start gap-md">
                    <div class="w-1.5 h-1.5 rounded-full bg-[#AEC6FF] mt-2 shrink-0"></div>
                    <p class="font-body-md text-body-md text-outline leading-relaxed">Gunakan deskripsi yang informatif untuk membantu pencarian data kedepannya.</p>
                </li>
                <li class="flex items-start gap-md">
                    <div class="w-1.5 h-1.5 rounded-full bg-[#AEC6FF] mt-2 shrink-0"></div>
                    <p class="font-body-md text-body-md text-outline leading-relaxed">Foto instrumen dari berbagai sudut (depan, belakang, headstock).</p>
                </li>
            </ul>
        </div>

        <!-- Total Inventory Box -->
        <div class="bg-surface-container-low border border-outline-variant rounded-2xl p-xl shadow-lg flex justify-between items-end relative overflow-hidden">
            <div class="relative z-10">
                <p class="font-label-md text-label-md text-outline tracking-widest uppercase mb-sm">Total Inventory</p>
                <div class="flex items-baseline gap-sm">
                    <h2 class="text-5xl font-bold text-white tracking-tight">1,284</h2>
                    <span class="text-[#FFD57B] font-label-md font-bold">+12% MoM</span>
                </div>
            </div>
            <div class="flex flex-col gap-1 w-16 relative z-10">
                <div class="h-2 w-full bg-outline-variant/30 rounded-full"></div>
                <div class="h-2 w-3/4 bg-outline-variant/30 rounded-full"></div>
                <div class="h-2 w-5/6 bg-outline-variant/30 rounded-full"></div>
            </div>
        </div>
    </div>
</div>
</form>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                document.getElementById('uploadPlaceholder').classList.add('hidden');
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('imagePreview').src = e.target.result;
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
