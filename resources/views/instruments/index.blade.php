@extends('layouts.app')
@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'SoundSphere - Master Data Alat Musik')

@section('content')
<!-- Page Header & Stats -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-xl gap-lg">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">Daftar Alat Musik</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mt-unit">Kelola katalog instrumen premium, stok gudang, dan penyesuaian harga.</p>
    </div>
    <a href="{{ route('master.instruments.create') }}" class="flex items-center gap-sm bg-primary text-on-primary px-xl py-md rounded-lg font-label-md text-label-md hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-primary/20 cursor-pointer">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add</span>
        Tambah Alat Musik
    </a>>
</div>

<!-- Quick Stats Bento -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-lg mb-xl">
    <div class="bg-surface-container-low border border-outline-variant p-lg rounded-xl flex items-center gap-lg hover:border-primary/50 transition-colors">
        <div class="w-12 h-12 rounded-lg bg-primary-container/20 flex items-center justify-center text-primary font-bold">
            <span class="material-symbols-outlined">piano</span>
        </div>
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant">Total Produk</p>
            <p class="font-headline-md text-headline-md text-on-surface">{{ number_format($totalProduk) }}</p>
        </div>
    </div>
    <div class="bg-surface-container-low border border-outline-variant p-lg rounded-xl flex items-center gap-lg hover:border-tertiary/50 transition-colors">
        <div class="w-12 h-12 rounded-lg bg-tertiary-container/20 flex items-center justify-center text-tertiary font-bold">
            <span class="material-symbols-outlined">warning</span>
        </div>
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant">Stok Menipis</p>
            <p class="font-headline-md text-headline-md text-tertiary">{{ number_format($stokMenipis) }}</p>
        </div>
    </div>
    <div class="bg-surface-container-low border border-outline-variant p-lg rounded-xl flex items-center gap-lg hover:border-secondary/50 transition-colors">
        <div class="w-12 h-12 rounded-lg bg-secondary-container/20 flex items-center justify-center text-secondary font-bold">
            <span class="material-symbols-outlined">trending_up</span>
        </div>
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant">Valuasi Aset</p>
            <p class="font-headline-sm text-headline-sm text-on-surface">Rp {{ number_format($valuasiAset, 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="bg-surface-container-low border border-outline-variant p-lg rounded-xl flex items-center gap-lg hover:border-error/50 transition-colors">
        <div class="w-12 h-12 rounded-lg bg-error-container/20 flex items-center justify-center text-error font-bold">
            <span class="material-symbols-outlined">inventory</span>
        </div>
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant">Habis Terjual</p>
            <p class="font-headline-md text-headline-md text-error">{{ number_format($habisTerjual) }}</p>
        </div>
    </div>
</div>

<section class="bg-surface-container-low border border-outline-variant rounded-xl overflow-hidden shadow-lg">
    <div class="p-lg border-b border-outline-variant flex flex-col sm:flex-row items-center justify-between bg-surface-container gap-md">
        <form action="{{ route('master.instruments.index') }}" method="GET" class="flex items-center gap-md w-full sm:w-auto">
            <span class="font-label-md text-label-md text-on-surface-variant whitespace-nowrap">Filter Stock:</span>
            <select name="stock_filter" onchange="this.form.submit()" class="bg-surface-container-low border border-outline-variant rounded-lg text-body-md text-on-surface px-md py-sm focus:border-primary outline-none cursor-pointer w-full sm:w-auto">
                <option value="">Semua Stock</option>
                <option value="biasa" {{ request('stock_filter') == 'biasa' ? 'selected' : '' }}>Stock Biasa Saja </option>
                <option value="kurang" {{ request('stock_filter') == 'kurang' ? 'selected' : '' }}>Stock Kurang</option>
                <option value="habis" {{ request('stock_filter') == 'habis' ? 'selected' : '' }}>Habis Terjual</option>
            </select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-high border-b border-outline-variant">
                    <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">ID / SKU</th>
                    <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Instrumen</th>
                    <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Kategori</th>
                    <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Stok</th>
                    <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-right">Harga (IDR)</th>
                    <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($instruments as $item)
                <tr class="hover:bg-surface-container-highest/50 transition-colors group">
                    <td class="px-lg py-md">
                        <span class="mono-font text-mono-sm text-primary">INS-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td class="px-lg py-md">
                        <div class="flex items-center gap-md">
                            <div class="w-12 h-12 rounded bg-background border border-outline-variant flex-shrink-0 overflow-hidden">
                                @if($item->image)
                                    <img class="w-full h-full object-cover" src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-outline">
                                        <span class="material-symbols-outlined text-xl">music_note</span>
                                    </div>
                                @endif
                            </div>
                            <div class="max-w-[200px] sm:max-w-[300px]">
                                <p class="font-body-md text-body-md font-bold text-on-surface truncate" title="{{ $item->name }}">{{ $item->name }}</p>
                                <p class="font-mono-sm text-mono-sm text-on-surface-variant truncate">SN/Brand: {{ $item->brand ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-lg py-md">
                        <span class="px-sm py-xs rounded bg-secondary-container/30 text-on-secondary-container font-label-md text-[10px]">{{ $item->category->name ?? '-' }}</span>
                    </td>
                    <td class="px-lg py-md">
                        <div class="flex items-center gap-sm">
                            @if($item->stock >= 10)
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <span class="font-body-md text-body-md text-on-surface">{{ $item->stock }} unit</span>
                            @elseif($item->stock > 0)
                                <div class="w-2 h-2 rounded-full bg-tertiary"></div>
                                <span class="font-body-md text-body-md text-tertiary">{{ $item->stock }} unit (Low)</span>
                            @else
                                <div class="w-2 h-2 rounded-full bg-error"></div>
                                <span class="font-body-md text-body-md text-error">Habis</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-lg py-md text-right">
                        <span class="mono-font text-body-md font-bold text-on-surface">{{ number_format($item->price, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-lg py-md">
                        <div class="flex items-center justify-center gap-sm opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('master.instruments.edit', $item->id) }}" class="p-xs text-on-surface-variant hover:text-primary transition-colors" title="Edit"><span class="material-symbols-outlined text-[20px]">edit</span></a>
                            <button onclick="confirmDelete('INS-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}', '{{ addslashes($item->name) }}', {{ $item->id }})" class="p-xs text-on-surface-variant hover:text-error transition-colors cursor-pointer" title="Delete"><span class="material-symbols-outlined text-[20px]">delete</span></button>
                            <a href="{{ route('master.instruments.show', $item->id) }}" class="p-xs text-on-surface-variant hover:text-primary transition-colors" title="View"><span class="material-symbols-outlined text-[20px]">visibility</span></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-xl text-center text-outline">Belum ada alat musik yang ditambahkan atau tidak ada yang sesuai dengan filter.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    <div class="p-lg flex flex-col items-center justify-center gap-4 border-t border-outline-variant bg-surface-container-low">
        <div class="flex items-center justify-center gap-4 w-full">
            @if ($instruments->onFirstPage())
                <span class="p-sm rounded-lg opacity-30 cursor-not-allowed text-outline">
                    <span class="material-symbols-outlined">chevron_left</span>
                </span>
            @else
                <a href="{{ $instruments->previousPageUrl() }}&stock_filter={{ request('stock_filter') }}" class="p-sm rounded-lg hover:bg-surface-container-highest transition-colors cursor-pointer text-on-surface">
                    <span class="material-symbols-outlined">chevron_left</span>
                </a>
            @endif

            <div class="flex items-center gap-xs hidden sm:flex">
                @foreach ($instruments->getUrlRange(max(1, $instruments->currentPage() - 2), min($instruments->lastPage(), $instruments->currentPage() + 2)) as $page => $url)
                    @if ($page == $instruments->currentPage())
                        <span class="w-8 h-8 rounded bg-primary text-on-primary font-label-md text-label-md flex items-center justify-center">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&stock_filter={{ request('stock_filter') }}" class="w-8 h-8 rounded hover:bg-surface-container-highest text-on-surface-variant font-label-md text-label-md flex items-center justify-center transition-colors">{{ $page }}</a>
                    @endif
                @endforeach
            </div>

            @if ($instruments->hasMorePages())
                <a href="{{ $instruments->nextPageUrl() }}&stock_filter={{ request('stock_filter') }}" class="p-sm rounded-lg hover:bg-surface-container-highest transition-colors cursor-pointer text-on-surface">
                    <span class="material-symbols-outlined">chevron_right</span>
                </a>
            @else
                <span class="p-sm rounded-lg opacity-30 cursor-not-allowed text-outline">
                    <span class="material-symbols-outlined">chevron_right</span>
                </span>
            @endif
        </div>
        <div class="font-label-md text-label-md text-on-surface-variant text-center">
            Showing {{ $instruments->firstItem() ?? 0 }} to {{ $instruments->lastItem() ?? 0 }} of {{ $instruments->total() }} results
        </div>
    </div>
</section>


<!-- Modal: Konfirmasi Hapus -->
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
                Apakah Anda yakin ingin menghapus <span id="delete-item-name" class="font-bold text-white"></span> (<span id="delete-item-id" class="text-[#FF9B9B] font-mono"></span>)? Tindakan ini tidak dapat dibatalkan.
            </p>
            
            <div class="flex gap-3 w-full">
                <button class="flex-1 py-3 px-4 rounded-xl font-label-lg text-label-lg border border-outline-variant hover:bg-white/5 transition-colors cursor-pointer" style="color: #E2E2E2;" onclick="toggleDeleteModal(false)">
                    Batal
                </button>
                <form id="deleteForm" action="" method="POST" class="flex-1 contents">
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

    function confirmDelete(sku, name, id) {
        document.getElementById('delete-item-id').textContent = sku;
        document.getElementById('delete-item-name').textContent = name;
        document.getElementById('deleteForm').action = '{{ url("/master/instruments") }}/' + id;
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
