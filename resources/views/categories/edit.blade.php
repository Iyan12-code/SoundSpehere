@extends('layouts.app')

@section('title', 'Edit Category | SoundSphere')

@section('content')
<nav class="flex items-center gap-2 mb-6 text-on-surface-variant font-label-md">
    <a class="hover:text-primary transition-colors font-label-md" href="{{ route('master.categories.index') }}">Master Data</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <a class="hover:text-primary transition-colors font-label-md" href="{{ route('master.categories.index') }}">Categories</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-primary font-bold">Edit Category</span>
</nav>

<div class="mb-10 flex items-end justify-between">
    <div>
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2 font-bold">Edit Category</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Modify the details of your instrument classification system.</p>
    </div>
    <div class="flex items-center gap-4">
        <span class="px-3 py-1 bg-primary-container/20 text-primary-fixed-dim border border-primary-fixed-dim/30 rounded-full font-mono-sm text-mono-sm">ID: CAT-0492-GE</span>
    </div>
</div>

<div class="grid grid-cols-12 gap-gutter">
    <div class="col-span-12 lg:col-span-8 glass-panel p-xl rounded-2xl relative shadow-lg">
        <div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>
        <form id="editCategoryForm" action="{{ route('master.categories.update', $category->id) }}" method="POST" class="space-y-xl">
            @csrf
            @method('PUT')
            <input type="hidden" name="icon" id="categoryIconInput" value="{{ old('icon', $category->icon ?? 'music_note') }}">
            <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-2 uppercase tracking-wider block">Category Name</label>
                <input name="name" required class="w-full bg-surface-container-low border-b-2 border-outline-variant focus:border-primary text-body-lg px-4 py-4 transition-all duration-300 focus:ring-0 rounded-t-lg text-on-surface outline-none" type="text" value="{{ old('name', $category->name) }}">
            </div>
            
            <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-2 uppercase tracking-wider block">Description</label>
                <textarea name="description" class="w-full bg-surface-container-low border-b-2 border-outline-variant focus:border-primary text-body-lg px-4 py-4 transition-all duration-300 focus:ring-0 rounded-t-lg resize-none text-on-surface outline-none" rows="5">{{ old('description', $category->description) }}</textarea>
            </div>
       
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-outline-variant">
                <a href="{{ route('master.categories.index') }}" class="px-8 py-3 rounded-lg border border-outline text-on-surface-variant font-label-md text-label-md hover:bg-surface-variant transition-all active:scale-95 text-center cursor-pointer">
                    Cancel
                </a>
                <button class="px-8 py-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold shadow-lg shadow-primary/20 hover:brightness-110 transition-all active:scale-95 cursor-pointer" type="submit">
                    Update Category
                </button>
            </div>
        </form>
    </div>
    
    <div class="col-span-12 lg:col-span-4 flex flex-col gap-gutter">
        <div class="glass-panel p-lg rounded-2xl shadow-sm">
            <label class="block font-label-md text-label-md text-on-surface-variant mb-4 uppercase tracking-wider block">Category Icon</label>
            <div class="flex items-center gap-6 mb-6">
                <div class="w-20 h-20 bg-primary-container/20 rounded-2xl flex items-center justify-center border border-primary/30">
                    <span id="active-icon-show" class="material-symbols-outlined text-4xl text-primary">{{ $category->icon ?? 'music_note' }}</span>
                </div>
                <div>
                    <p id="active-icon-name" class="font-title-lg text-title-lg text-on-surface font-semibold">{{ $category->icon ?? 'music_note' }}</p>
                    <span class="text-primary font-label-md text-label-md block mt-1 cursor-pointer">Active Icon</span>
                </div>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <div onclick="changeEditIcon('music_note')" class="aspect-square rounded-lg bg-surface-container-high flex items-center justify-center hover:bg-primary/20 cursor-pointer transition-colors border border-outline-variant text-on-surface-variant">
                    <span class="material-symbols-outlined opacity-60">music_note</span>
                </div>
                <div onclick="changeEditIcon('piano')" class="aspect-square rounded-lg bg-surface-container-high flex items-center justify-center hover:bg-primary/20 cursor-pointer transition-colors border border-outline-variant text-on-surface-variant">
                    <span class="material-symbols-outlined opacity-60">piano</span>
                </div>
                <div onclick="changeEditIcon('album')" class="aspect-square rounded-lg bg-surface-container-high flex items-center justify-center hover:bg-primary/20 cursor-pointer transition-colors border border-outline-variant text-on-surface-variant">
                    <span class="material-symbols-outlined opacity-60">album</span>
                </div>
                <div onclick="changeEditIcon('mic')" class="aspect-square rounded-lg bg-surface-container-high flex items-center justify-center hover:bg-primary/20 cursor-pointer transition-colors border border-outline-variant text-on-surface-variant">
                    <span class="material-symbols-outlined opacity-60">mic</span>
                </div>
            </div>
        </div>
        
        <div class="glass-panel p-lg rounded-2xl bg-gradient-to-br from-surface-container-low to-surface-container-high shadow-sm">
            <label class="block font-label-md text-label-md text-on-surface-variant mb-4 uppercase tracking-wider block">Live Inventory Stats</label>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="font-body-md text-body-md text-on-surface-variant">Total Items</span>
                    <span class="font-mono-sm text-mono-sm text-primary font-bold text-lg">128</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-body-md text-body-md text-on-surface-variant">Active Brands</span>
                    <span class="font-mono-sm text-mono-sm text-secondary font-bold text-lg">12</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-body-md text-body-md text-on-surface-variant">Market Value</span>
                    <span class="font-mono-sm text-mono-sm text-tertiary font-bold text-lg">Rp 842.5M</span>
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-outline-variant">
                <p class="font-label-md text-label-md text-on-surface-variant italic">Last updated: 2 hours ago by System</p>
            </div>
        </div>
        
        <div class="relative h-48 rounded-2xl overflow-hidden border border-outline-variant shadow-sm">
            <img class="w-full h-full object-cover grayscale opacity-40" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBTtSnYm81xtOSWyAPpCPX9aN8EAst8vlEFxQuW_OFvgKeampxd6EAJsVHRtvyRkGcsWgMWwTKVs1rDMWy6ELYQ0BbLR_QnOM8IMttRJo-_tU3dslU7OqMvqEqpRKKp-W6wpcnQlidW7gRWWXye9bp5DiIpJQVb_aKgx8XUAYmd9Ch5NkU2urWGUMjr4WggMWt5Icyfun2ohQ5Dv70FrjR8DFQZ5m39zDDVKTa4zzOcafG5WAm_eSf6Ah7fW-5bV6AxflLR9Cy5BYY">
            <div class="absolute inset-0 bg-gradient-to-t from-surface to-transparent flex items-end p-4">
                <p class="font-label-md text-label-md text-on-primary-fixed-variant font-bold">Category Feature Image</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function changeEditIcon(iconName) {
        document.getElementById('active-icon-show').textContent = iconName;
        document.getElementById('active-icon-name').textContent = iconName;
        document.getElementById('categoryIconInput').value = iconName;
    }

    const form = document.getElementById('editCategoryForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const originalContent = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[20px]">sync</span> Menyimpan...';
            
            setTimeout(() => {
                btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">check_circle</span> Berhasil!';
                btn.classList.add('bg-green-600', 'text-white');
                
                setTimeout(() => {
                    form.submit();
                }, 1000);
            }, 1500);
        });
    }
</script>
@endsection
