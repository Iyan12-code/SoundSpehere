@extends('layouts.app')

@section('title', 'Kategori ' . $category->name . ' - SoundSphere')

@section('content')
<div class="flex justify-between items-start mb-xl">
    <div>
        <nav class="flex items-center gap-sm text-outline font-label-md mb-xs">
            <a href="{{ route('master.categories.index') }}" class="hover:text-primary">Master Data</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <a href="{{ route('master.categories.index') }}" class="hover:text-primary">Kategori Alat Musik</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-primary font-bold">Detail Kategori</span>
        </nav>
        <div class="flex items-baseline gap-lg mt-xs">
            <h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">{{ $category->name }}</h2>
            <span class="bg-secondary-container text-on-secondary-container px-md py-[2px] rounded-full font-mono-sm text-xs border border-outline-variant">
                {{ $instruments->total() }} Unit Terdaftar
            </span>
        </div>
    </div>
    <div class="flex gap-md">
        <a href="{{ route('master.categories.index') }}" class="flex items-center gap-sm px-lg py-sm border border-outline text-on-surface hover:bg-surface-container-high transition-colors rounded-lg font-body-md cursor-pointer">
            <span class="material-symbols-outlined text-md">arrow_back</span>
            Kembali
        </a>
        <a href="{{ route('master.categories.edit', $category->id) }}" class="flex items-center gap-sm px-lg py-sm bg-primary text-on-primary hover:opacity-90 transition-all rounded-lg font-body-md font-bold cursor-pointer">
            <span class="material-symbols-outlined text-md">edit</span>
            Edit Kategori
        </a>
    </div>
</div>

<div class="grid grid-cols-12 gap-lg mb-xl">
    <div class="col-span-12 md:col-span-8 glass-panel p-lg rounded-xl relative overflow-hidden flex items-end shadow-md">
        <div class="relative z-10 w-full">
            <p class="font-label-md text-outline uppercase tracking-widest mb-xs">Dominasi Brand</p>
            @if($topBrands->count() > 0)
                <h3 class="font-headline-md text-headline-md text-on-surface mb-md">
                    {{ $topBrands->pluck('brand')->join(' & ') }} memimpin kategori ini
                </h3>
                <div class="flex gap-xl">
                    @foreach($topBrands as $index => $tb)
                    <div class="{{ $index > 0 ? 'border-l border-outline-variant pl-xl' : '' }}">
                        <p class="font-mono-sm {{ $index == 0 ? 'text-primary' : 'text-tertiary' }}">{{ $tb->brand }}</p>
                        <p class="font-headline-md text-on-surface">{{ $tb->unit_count }} <span class="text-body-md text-outline">Varian</span></p>
                    </div>
                    @endforeach
                </div>
            @else
                <h3 class="font-headline-md text-headline-md text-on-surface mb-md">Belum ada dominasi brand.</h3>
                <p class="text-on-surface-variant font-body-md">Tambahkan instrumen dengan nama brand untuk melihat metrik ini.</p>
            @endif
        </div>
        <div class="absolute right-[-40px] top-[-20px] opacity-10 rotate-12 pointer-events-none">
            <span class="material-symbols-outlined !text-[240px]">category</span>
        </div>
    </div>
    <div class="col-span-12 md:col-span-4 bg-primary-container p-lg rounded-xl text-on-primary-container shadow-md">
        <p class="font-label-md uppercase tracking-widest mb-xs">Status Inventaris</p>
        <div class="space-y-md mt-md">
            <div class="flex justify-between items-center border-b border-on-primary-container/20 pb-sm">
                <span class="font-body-md">Total Item Stok</span>
                <span class="font-headline-md">{{ $totalStock }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-on-primary-container/20 pb-sm">
                <span class="font-body-md text-primary-fixed-dim">Tersedia</span>
                <span class="font-headline-md text-primary-fixed-dim">{{ $availableCount }}</span>
            </div>
            <div class="flex justify-between items-center text-error">
                <span class="font-body-md">Habis</span>
                <span class="font-headline-md">{{ $outOfStockCount }}</span>
            </div>
        </div>
    </div>
</div>

<!-- data utama Table Container -->
<div class="glass-panel rounded-xl overflow-hidden shadow-lg">
    <div class="px-lg py-md border-b border-outline-variant flex justify-between items-center bg-surface-container">
        <h4 class="font-title-lg text-title-lg text-on-surface font-semibold">Daftar Inventaris Instrumen</h4>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-high/50 text-outline font-label-md">
                <tr class="border-b border-outline-variant">
                    <th class="px-lg py-md border-b border-outline-variant">ID SERI</th>
                    <th class="px-lg py-md border-b border-outline-variant">NAMA ALAT</th>
                    <th class="px-lg py-md border-b border-outline-variant">STOK</th>
                    <th class="px-lg py-md border-b border-outline-variant">STATUS</th>
                    <th class="px-lg py-md border-b border-outline-variant text-right">ACTION</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($instruments as $instrument)
                <tr class="hover:bg-surface-variant/30 transition-colors group">
                    <td class="px-lg py-md font-mono-sm text-primary">INST-{{ str_pad($instrument->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-lg py-md">
                        <div class="flex items-center gap-md">
                            <div class="w-10 h-10 rounded bg-surface-container flex items-center justify-center overflow-hidden">
                                <span class="material-symbols-outlined text-outline">music_note</span>
                            </div>
                            <div>
                                <p class="font-body-lg font-semibold text-on-surface">{{ $instrument->name }}</p>
                                <p class="text-[10px] text-outline uppercase font-label-md">{{ $instrument->brand ?? 'No Brand' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-lg py-md font-mono-sm text-on-surface">{{ $instrument->stock }} Unit</td>
                    <td class="px-lg py-md">
                        @if($instrument->stock > 0)
                            <span class="px-sm py-[2px] rounded bg-on-primary/10 text-primary border border-primary/20 text-[10px] font-bold uppercase">Tersedia</span>
                        @else
                            <span class="px-sm py-[2px] rounded bg-error/10 text-error border border-error/20 text-[10px] font-bold uppercase">Habis</span>
                        @endif
                    </td>
                    <td class="px-lg py-md text-right">
                        <a href="{{ route('master.instruments.show', $instrument->id) }}" class="opacity-0 group-hover:opacity-100 transition-opacity p-xs hover:text-primary inline-block"><span class="material-symbols-outlined">visibility</span></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-lg py-md text-center text-outline">Belum ada instrumen di kategori ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($instruments->hasPages())
    <div class="px-lg py-md bg-surface-container-low border-t border-outline-variant">
        {{ $instruments->links('pagination::tailwind') }}
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // menambahkan Ripple effect pada row click
    document.querySelectorAll('tbody tr').forEach(row => {
        row.addEventListener('click', () => {
            row.classList.add('bg-primary/10');
            setTimeout(() => row.classList.remove('bg-primary/10'), 200);
        });
    });
</script>
@endsection
