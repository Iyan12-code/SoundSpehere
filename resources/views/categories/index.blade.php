@extends('layouts.app')

@section('title', 'SoundSphere - Kategori Alat Musik')

@section('content')
<div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl">
    <div>
        <div class="flex items-center gap-sm text-on-surface-variant font-label-md text-label-md mb-sm">
            <a href="{{ route('dashboard') }}" class="hover:text-primary">Master Data</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-primary-fixed-dim font-bold">Kategori Alat Musik</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg font-bold text-on-surface">Kategori Alat Musik</h2>
    </div>
    <a href="{{ route('master.categories.create') }}" class="flex items-center gap-sm bg-primary text-on-primary font-label-md text-label-md px-xl py-md rounded-xl hover:shadow-[0_0_20px_rgba(173,198,255,0.3)] transition-all active:scale-95 cursor-pointer">
        <span class="material-symbols-outlined">add</span>
        Tambah Kategori
    </a>
</div>

<div class="bg-surface-container-low border border-outline-variant rounded-2xl overflow-hidden shadow-lg">
    <!-- mengatur tabel -->
    <div class="p-lg border-b border-outline-variant flex flex-wrap gap-md justify-between items-center bg-surface-container">
        <form action="{{ route('master.categories.index') }}" method="GET" class="flex w-full md:w-auto items-center gap-md">
            <div class="flex items-center gap-sm">
                <span class="font-label-md text-label-md text-on-surface-variant">Filter by:</span>
                <select name="search" onchange="this.form.submit()" class="bg-surface-container-low border border-outline-variant rounded-lg text-body-md text-on-surface px-md py-sm focus:border-primary outline-none cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach(\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->name }}" {{ request('search') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="p-sm border border-outline-variant rounded-lg text-on-surface-variant hover:bg-surface-container-highest transition-colors cursor-pointer ml-md">
                <span class="material-symbols-outlined">filter_list</span>
            </button>
            <button type="button" class="p-sm border border-outline-variant rounded-lg text-on-surface-variant hover:bg-surface-container-highest transition-colors cursor-pointer">
                <span class="material-symbols-outlined">download</span>
            </button>
        </form>
    </div>
    <!-- data utama Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-high/50 border-b border-outline-variant">
                    <th class="p-lg font-label-md text-label-md text-on-surface-variant">ID</th>
                    <th class="p-lg font-label-md text-label-md text-on-surface-variant">Icon</th>
                    <th class="p-lg font-label-md text-label-md text-on-surface-variant">Kategori</th>
                    <th class="p-lg font-label-md text-label-md text-on-surface-variant">Deskripsi Singkat</th>
                    <th class="p-lg font-label-md text-label-md text-on-surface-variant">Jumlah Produk</th>
                    <th class="p-lg font-label-md text-label-md text-on-surface-variant text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="font-body-md text-body-md">
                @forelse($categories as $category)
                <tr class="hover:bg-surface-container-highest/30 transition-colors border-b border-outline-variant/50">
                    <td class="p-lg font-mono-sm text-on-surface-variant">CAT-{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="p-lg">
                        <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-outline">
                            <span class="material-symbols-outlined">{{ $category->icon ?? 'category' }}</span>
                        </div>
                    </td>
                    <td class="p-lg font-bold text-on-surface">
                        <a href="{{ route('master.categories.show', $category->id) }}" class="hover:text-primary">{{ $category->name }}</a>
                    </td>
                    <td class="p-lg text-on-surface-variant">{{ Str::limit($category->description, 50) }}</td>
                    <td class="p-lg">
                        <div class="flex items-center gap-sm">
                            <span class="px-md py-xs rounded-full text-xs font-bold" style="background-color: #2D3E5E; color: #AEC6FF;">{{ $category->instruments()->count() ?? 0 }} Items</span>
                        </div>
                    </td>
                    <td class="p-lg">
                        <div class="flex items-center justify-center gap-md">
                            <a href="{{ route('master.categories.edit', $category->id) }}" class="text-outline hover:text-primary transition-colors" title="Edit"><span class="material-symbols-outlined text-sm">edit</span></a>
                            <button onclick="confirmDeleteCategory('CAT-{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}', '{{ addslashes($category->name) }}', {{ $category->id }})" class="text-[#FFB4AB] hover:text-[#FF9A9A] transition-colors cursor-pointer" title="Delete"><span class="material-symbols-outlined text-sm">delete</span></button>
                            <a href="{{ route('master.categories.show', $category->id) }}" class="text-outline hover:text-primary transition-colors" title="Detail"><span class="material-symbols-outlined text-sm">visibility</span></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-lg text-center text-on-surface-variant">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- halaman Table  -->
    @if($categories->hasPages())
    <div class="p-lg bg-surface-container-low border-t border-outline-variant">
        {{ $categories->links('pagination::tailwind') }}
    </div>
    @endif
</div>

<!-- Dashboard Analytics Quick Glance -->
<div class="mt-2xl grid grid-cols-1 md:grid-cols-3 gap-xl">
    <div class="bg-surface-container-low border border-outline-variant p-xl rounded-2xl flex items-center justify-between shadow-sm">
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wide">Total Kategori</p>
            <p class="font-headline-lg text-headline-lg font-bold text-on-surface">12</p>
        </div>
        <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center">
            <span class="material-symbols-outlined text-[32px]">category</span>
        </div>
    </div>
    <div class="bg-surface-container-low border border-outline-variant p-xl rounded-2xl flex items-center justify-between shadow-sm">
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wide">Kategori Teraktif</p>
            <p class="font-headline-lg text-headline-lg font-bold text-on-surface">Strings</p>
        </div>
        <div class="w-12 h-12 bg-tertiary-container/10 text-tertiary rounded-xl flex items-center justify-center">
            <span class="material-symbols-outlined text-[32px]">trending_up</span>
        </div>
    </div>
    <div class="bg-surface-container-low border border-outline-variant p-xl rounded-2xl flex items-center justify-between shadow-sm">
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wide">Kapasitas Gudang</p>
            <p class="font-headline-lg text-headline-lg font-bold text-on-surface">82%</p>
        </div>
        <div class="w-12 h-12 bg-secondary-container/20 text-on-secondary-container rounded-xl flex items-center justify-center">
            <span class="material-symbols-outlined text-[32px]">warehouse</span>
        </div>
    </div>
</div>

<!-- Modal: Konfirmasi Hapus -->
<div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-md" id="delete-category-modal">
    <div class="bg-surface-container-low border border-outline-variant rounded-2xl w-full max-w-[440px] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300 relative" style="background-color: #222E40;">
        <div class="absolute right-4 top-4">
            <button class="p-xs text-on-surface-variant hover:text-white transition-colors cursor-pointer" onclick="toggleDeleteModal('delete-category-modal')">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        
        <div class="p-8 pb-6 flex flex-col items-center text-center">
            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-6" style="background-color: #4A2D33;">
                <span class="material-symbols-outlined text-[32px]" style="color: #FF9B9B;">warning</span>
            </div>
            
            <h3 class="font-headline-sm text-headline-sm text-white mb-2 font-bold">Hapus Instrumen?</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-8 leading-relaxed">
               Apakah Anda yakin ingin menghapus kategori ini? Tindakan ini tidak dapat dibatalkan dan semua relasi data akan terpengaruh.
            </p>
            
            <div class="flex gap-3 w-full">
                <button class="flex-1 py-3 px-4 rounded-xl font-label-lg text-label-lg border border-outline-variant hover:bg-white/5 transition-colors cursor-pointer" style="color: #E2E2E2;" onclick="toggleModal('delete-category-modal', false)">
                    Batal
                </button>
                <form id="delete-form" action="" method="POST" class="flex-1 contents">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex-1 py-3 px-4 rounded-xl font-label-lg text-label-lg font-bold hover:opacity-90 transition-opacity cursor-pointer shadow-lg shadow-red-500/20" style="background-color: #FFB0A5; color: #1A1A1A;">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function toggleModal(id, show) {
        const modal = document.getElementById(id);
        if (show) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    function confirmDeleteCategory(code, name, id) {
        let form = document.getElementById('delete-form');
        form.action = `/master/categories/${id}`;
        toggleModal('delete-category-modal', true);
    }

    document.querySelectorAll('tbody tr').forEach(row => {
        row.addEventListener('mouseenter', () => {
            row.style.boxShadow = 'inset 4px 0 0 #adc6ff';
        });
        row.addEventListener('mouseleave', () => {
            row.style.boxShadow = 'none';
        });
    });
=
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            toggleModal('category-modal', false);
            toggleModal('delete-category-modal', false);
        }
    });
</script>
@endsection
