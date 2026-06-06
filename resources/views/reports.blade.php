@extends('layouts.app')

@section('title', 'SoundSphere | Laporan')

@section('content')
<!-- Hero Stats / Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter mb-xl">
    <!-- Total Valuasi Aset -->
    <div class="bg-surface-container-low border border-outline-variant rounded-xl p-lg flex flex-col justify-between">
        <div class="flex justify-between items-center mb-md">
            <span class="material-symbols-outlined text-primary text-[32px] bg-primary/10 p-sm rounded-lg">trending_up</span>
            <span class="font-mono-sm text-mono-sm text-primary px-2 py-0.5 bg-primary/10 rounded">+12.4%</span>
        </div>
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest">Total Valuasi Aset</p>
            <h3 class="font-headline-lg text-headline-lg text-on-surface mt-xs font-bold">Rp {{ number_format($totalValuation ?? 0, 0, ',', '.') }}</h3>
        </div>
    </div>
    
    <!-- Stok Menipis -->
    <div class="bg-surface-container-low border border-outline-variant rounded-xl p-lg flex flex-col justify-between">
        <div class="flex justify-between items-center mb-md">
            <span class="material-symbols-outlined text-tertiary text-[32px] bg-tertiary/10 p-sm rounded-lg">warning</span>
            <span class="font-mono-sm text-mono-sm text-tertiary px-2 py-0.5 bg-tertiary/10 rounded">{{ $lowStockCount ?? 0 }} Items</span>
        </div>
        <div>
            <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest">Stok Menipis</p>
            <h3 class="font-headline-lg text-headline-lg text-on-surface mt-xs font-bold">{{ number_format($lowStockUnitTotal ?? 0) }} Unit</h3>
        </div>
    </div>
</div>

<!-- Transaction Logs / Detailed List -->
<div class="bg-surface-container-low border border-outline-variant rounded-xl overflow-hidden shadow-xl">
    <div class="px-lg py-md border-b border-outline-variant flex justify-between items-center bg-surface-container-high/30">
        <h3 class="font-title-lg text-title-lg text-on-surface font-semibold">Log Pergerakan Barang</h3>
        <form action="{{ route('reports') }}" method="GET" class="flex flex-wrap w-full md:w-auto items-center gap-md mt-4 md:mt-0">
            <div class="flex items-center gap-sm">
                <span class="font-label-md text-label-md text-on-surface-variant">Tipe:</span>
                <select name="type" onchange="this.form.submit()" class="bg-surface-container-low border border-outline-variant rounded-lg text-body-md text-on-surface px-md py-sm focus:border-primary outline-none cursor-pointer appearance-none pr-8 relative">
                    <option value="">Semua Barang</option>
                    <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                    <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                </select>
            </div>
            <div class="flex items-center gap-sm">
                <span class="font-label-md text-label-md text-on-surface-variant">Dari:</span>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="bg-surface-container-low border border-outline-variant rounded-lg text-body-md text-on-surface px-md py-sm focus:border-primary outline-none cursor-pointer">
            </div>
            <div class="flex items-center gap-sm">
                <span class="font-label-md text-label-md text-on-surface-variant">Sampai:</span>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="bg-surface-container-low border border-outline-variant rounded-lg text-body-md text-on-surface px-md py-sm focus:border-primary outline-none cursor-pointer">
            </div>
            <button type="submit" class="p-sm border border-outline-variant rounded-lg text-on-surface-variant hover:bg-surface-container-highest transition-colors cursor-pointer ml-md">
                <span class="material-symbols-outlined">filter_list</span>
            </button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-high/10">
                    <th class="px-lg py-md font-label-md text-label-md text-outline uppercase">Tanggal &amp; Waktu</th>
                    <th class="px-lg py-md font-label-md text-label-md text-outline uppercase">Instrumen</th>
                    <th class="px-lg py-md font-label-md text-label-md text-outline uppercase">Tipe</th>
                    <th class="px-lg py-md font-label-md text-label-md text-outline uppercase">Jumlah</th>
                    <th class="px-lg py-md font-label-md text-label-md text-outline uppercase">Petugas</th>
                    <th class="px-lg py-md font-label-md text-label-md text-outline uppercase text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($transactions as $tx)
                <tr class="hover:bg-surface-container-highest/30 transition-colors group">
                    <td class="px-lg py-md">
                        <p class="font-body-md text-body-md text-on-surface">{{ \Carbon\Carbon::parse($tx->transaction_date)->format('d M Y') }}</p>
                        <p class="font-mono-sm text-mono-sm text-outline">{{ \Carbon\Carbon::parse($tx->created_at)->format('H:i:s') }}</p>
                    </td>
                    <td class="px-lg py-md">
                        <div class="flex items-center gap-md">
                            <div class="w-10 h-10 rounded bg-surface-container flex items-center justify-center overflow-hidden border border-outline-variant">
                                <span class="material-symbols-outlined text-on-surface-variant text-body-lg">music_note</span>
                            </div>
                            <div>
                                <p class="font-body-md text-body-md text-on-surface font-semibold">{{ $tx->instrument->name ?? '-' }}</p>
                                <p class="font-mono-sm text-mono-sm text-primary">{{ $tx->instrument->brand ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-lg py-md">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-{{ $tx->transaction_type == 'masuk' ? 'primary' : 'tertiary' }}/10 text-{{ $tx->transaction_type == 'masuk' ? 'primary' : 'tertiary' }} text-[10px] font-bold uppercase">
                            <span class="material-symbols-outlined text-[14px]">{{ $tx->transaction_type == 'masuk' ? 'arrow_downward' : 'arrow_upward' }}</span> {{ ucfirst($tx->transaction_type) }}
                        </span>
                    </td>
                    <td class="px-lg py-md">
                        <p class="font-body-md text-body-md text-on-surface font-bold">{{ $tx->quantity }} Unit</p>
                    </td>
                    <td class="px-lg py-md">
                        <p class="font-body-md text-body-md text-on-surface">Admin</p>
                    </td>
                    <td class="px-lg py-md text-right">
                        <span class="text-[10px] font-bold text-primary px-2 py-1 rounded bg-primary/5 border border-primary/20">VERIFIED</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-xl text-outline">Tidak ada transaksi pada rentang tanggal ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-lg py-md flex justify-between items-center bg-surface-container-high/10 border-t border-outline-variant">
        <p class="font-label-md text-label-md text-on-surface-variant">Menampilkan {{ $transactions->firstItem() ?? 0 }}-{{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} aktivitas</p>
        <div class="flex gap-sm">
            @if ($transactions->onFirstPage())
                <button disabled class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center opacity-50 cursor-not-allowed">
                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                </button>
            @else
                <a href="{{ $transactions->previousPageUrl() }}" class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container-highest transition-colors cursor-pointer text-on-surface">
                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                </a>
            @endif

            @foreach ($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
                @if ($page == $transactions->currentPage())
                    <button class="w-8 h-8 rounded bg-primary text-on-primary font-mono-sm flex items-center justify-center font-bold">{{ $page }}</button>
                @else
                    <a href="{{ $url }}" class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container-highest transition-colors font-mono-sm cursor-pointer text-on-surface">{{ $page }}</a>
                @endif
            @endforeach

            @if ($transactions->hasMorePages())
                <a href="{{ $transactions->nextPageUrl() }}" class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container-highest transition-colors cursor-pointer text-on-surface">
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </a>
            @else
                <button disabled class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center opacity-50 cursor-not-allowed">
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
