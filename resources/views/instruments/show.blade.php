@extends('layouts.app')

@section('title', 'Detail Alat Musik - SoundSphere')

@section('content')
<!-- Breadcrumbs -->
<nav class="flex items-center gap-sm mb-lg text-secondary font-label-md text-label-md">
    <a class="hover:text-primary" href="{{ route('master.instruments.index') }}">Master Data</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <a class="hover:text-primary" href="{{ route('master.instruments.index') }}">Daftar Alat Musik</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-on-surface font-bold">Detail Alat Musik</span>
</nav>

<!-- Header Actions -->
<div class="flex items-center justify-between mb-xl">
    <div>
        <h2 class="font-headline-lg text-headline-lg text-on-surface">{{ $instrument->name }}</h2>
        <div class="flex items-center gap-sm mt-xs">
            <span class="bg-primary-container text-on-primary-container px-sm py-[2px] rounded font-mono-sm text-mono-sm">{{ $instrument->brand ?? 'No Brand' }}</span>
            <span class="flex items-center gap-xs text-tertiary">
                <span class="w-2 h-2 rounded-full {{ $instrument->stock > 0 ? 'bg-tertiary' : 'bg-error' }}"></span>
                <span class="font-label-md text-label-md {{ $instrument->stock > 0 ? '' : 'text-error' }}">{{ $instrument->stock > 0 ? 'Available' : 'Out of Stock' }}</span>
            </span>
        </div>
    </div>
    <div class="flex items-center gap-md">
        <a href="{{ route('master.instruments.index') }}" class="flex items-center gap-sm px-lg py-md rounded-lg border border-outline text-on-surface font-title-lg hover:bg-surface-variant transition-all cursor-pointer">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali
        </a>
        <a href="{{ route('master.instruments.edit', $instrument->id) }}" class="flex items-center gap-sm px-lg py-md rounded-lg bg-primary text-on-primary font-title-lg hover:opacity-90 transition-all cursor-pointer">
            <span class="material-symbols-outlined">edit</span>
            Edit Data
        </a>
        <button onclick="triggerDelete()" class="flex items-center gap-sm px-lg py-md rounded-lg border border-error text-error font-title-lg hover:bg-error-container/20 transition-all cursor-pointer">
            <span class="material-symbols-outlined">delete</span>
            Hapus
        </button>
    </div>
</div>

<!-- Bento Layout -->
<div class="grid grid-cols-12 gap-gutter">
    <!-- Left: Product Image & Quick Specs -->
    <div class="col-span-12 lg:col-span-5 space-y-gutter">
        <div class="bg-surface-container rounded-xl overflow-hidden border border-outline-variant group shadow-md flex items-center justify-center">
            <div class="aspect-square relative overflow-hidden w-full h-full flex items-center justify-center">
                @if($instrument->image)
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ asset('storage/' . $instrument->image) }}" alt="{{ $instrument->name }}">
                @else
                    <span class="material-symbols-outlined text-[80px] text-outline opacity-30 group-hover:scale-105 transition-transform duration-500">music_note</span>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-background/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
        </div>
        <!-- Quick Info Cards -->
        <div class="grid grid-cols-2 gap-sm">
            <div class="bg-surface-container-low p-md rounded-lg border border-outline-variant">
                <p class="text-secondary font-label-md text-label-md mb-xs">PRICE</p>
                <p class="text-tertiary font-headline-md text-headline-md truncate" title="Rp {{ number_format($instrument->price, 0, ',', '.') }}">Rp {{ number_format($instrument->price, 0, ',', '.') }}</p>
            </div>
            <div class="bg-surface-container-low p-md rounded-lg border border-outline-variant">
                <p class="text-secondary font-label-md text-label-md mb-xs">STOCK</p>
                <p class="text-on-surface font-headline-md text-headline-md">{{ $instrument->stock }} <span class="text-body-md font-normal opacity-60">Unit</span></p>
            </div>
        </div>
    </div>
    
    <!-- Right: Details & History -->
    <div class="col-span-12 lg:col-span-7 space-y-gutter">
        <!-- Specification Card -->
        <div class="bg-surface-container-high p-xl rounded-xl border border-outline-variant shadow-md">
            <h3 class="font-title-lg text-title-lg mb-lg border-b border-outline-variant pb-md flex items-center gap-sm text-on-surface">
                <span class="material-symbols-outlined text-primary">info</span>
                Informasi Detail
            </h3>
            <div class="grid grid-cols-2 gap-y-lg gap-x-xl">
                <div>
                    <p class="text-secondary font-label-md text-label-md">BRAND</p>
                    <p class="text-on-surface font-body-lg text-body-lg mt-1">{{ $instrument->brand ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-secondary font-label-md text-label-md">CATEGORY</p>
                    <p class="text-on-surface font-body-lg text-body-lg mt-1">{{ $instrument->category->name ?? '-' }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-secondary font-label-md text-label-md">DESCRIPTION</p>
                    <div class="text-on-surface/80 font-body-md text-body-md mt-md leading-relaxed whitespace-pre-line">
                        {{ $instrument->description ?? 'Tidak ada deskripsi.' }}
                    </div>
                </div>
            </div>
        </div>
        <!-- Activity Log -->
        <div class="bg-surface-container p-xl rounded-xl border border-outline-variant shadow-md">
            <div class="flex items-center justify-between mb-lg">
                <h3 class="font-title-lg text-title-lg flex items-center gap-sm text-on-surface">
                    <span class="material-symbols-outlined text-primary">history</span>
                    Activity Log / History
                </h3>
                <button class="text-primary font-label-md text-label-md hover:underline cursor-pointer">View All</button>
            </div>
            <div class="space-y-md">
                <!-- Log Item 1 -->
                <div class="flex items-start gap-md p-md rounded-lg bg-surface-container-low hover:bg-surface-variant transition-colors group">
                    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">add_circle</span>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between">
                            <p class="font-body-md font-bold text-on-surface">Stok Masuk (Restock)</p>
                            <p class="font-mono-sm text-secondary text-right">24 Oct 2023</p>
                        </div>
                        <p class="text-body-md text-on-surface-variant">Penambahan 5 unit ke Gudang Utama A</p>
                        <p class="font-label-md text-label-md text-secondary mt-1">Oleh: Budi Santoso</p>
                    </div>
                </div>
                <!-- Log Item 2 -->
                <div class="flex items-start gap-md p-md rounded-lg bg-surface-container-low hover:bg-surface-variant transition-colors group">
                    <div class="w-10 h-10 rounded-full bg-error/10 flex items-center justify-center flex-shrink-0 text-error">
                        <span class="material-symbols-outlined">remove_circle</span>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between">
                            <p class="font-body-md font-bold text-on-surface">Stok Keluar (Penjualan)</p>
                            <p class="font-mono-sm text-secondary text-right">18 Oct 2023</p>
                        </div>
                        <p class="text-body-md text-on-surface-variant">Pengurangan 1 unit - INV/20231018/002</p>
                        <p class="font-label-md text-label-md text-secondary mt-1">Oleh: Siti Aminah</p>
                    </div>
                </div>
                <!-- Log Item 3 -->
                <div class="flex items-start gap-md p-md rounded-lg bg-surface-container-low hover:bg-surface-variant transition-colors group">
                    <div class="w-10 h-10 rounded-full bg-tertiary/10 flex items-center justify-center flex-shrink-0 text-tertiary">
                        <span class="material-symbols-outlined">sync_alt</span>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between">
                            <p class="font-body-md font-bold text-on-surface">Update Data</p>
                            <p class="font-mono-sm text-secondary text-right">15 Oct 2023</p>
                        </div>
                        <p class="text-body-md text-on-surface-variant">Perubahan harga dari Rp 17.500.000 ke Rp 18.500.000</p>
                        <p class="font-label-md text-label-md text-secondary mt-1">Oleh: Admin System</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reusable Delete Modal overlay, toggled via JavaScript -->
<div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-md" id="delete-modal">
    <div class="bg-surface-container-low border border-outline-variant rounded-2xl w-full max-w-[440px] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300 relative" style="background-color: #222E40;">
        <div class="absolute right-4 top-4">
            <button class="p-xs text-on-surface-variant hover:text-white transition-colors cursor-pointer" onclick="toggleDeleteModal(false)">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        
        <div class="p-8 pb-6 flex flex-col items-center text-center">
            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-6" style="background-color: #4A2D33;">
                <span class="material-symbols-outlined text-[32px]" style="color: #FF9B9B;">warning</span>
            </div>
            
            <h3 class="font-headline-sm text-headline-sm text-white mb-2 font-bold">Hapus Instrumen?</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-8 leading-relaxed">
                Apakah Anda yakin ingin menghapus <span class="font-bold text-white">{{ $instrument->name }}</span>? Tindakan ini tidak dapat dibatalkan.
            </p>
            
            <div class="flex gap-3 w-full">
                <button class="flex-1 py-3 px-4 rounded-xl font-label-lg text-label-lg border border-outline-variant hover:bg-white/5 transition-colors cursor-pointer" style="color: #E2E2E2;" onclick="toggleDeleteModal(false)">
                    Batal
                </button>
                <form action="{{ route('master.instruments.destroy', $instrument->id) }}" method="POST" class="flex-1 contents">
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
    function toggleDeleteModal(show) {
        const modal = document.getElementById('delete-modal');
        if (show) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    function triggerDelete() {
        toggleDeleteModal(true);
    }

    // Escape key closes modals
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            toggleDeleteModal(false);
        }
    });
</script>
@endsection
