@extends('layouts.app')

@section('title', 'SoundSphere | Inventory Management Dashboard')

@section('content')
<!-- Hero Metrics Section (Bento Grid) -->
<section class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-gutter mb-xl">
    <!-- Card 1 -->
    <div class="bg-transparent border border-outline-variant p-lg rounded-xl flex flex-col hover:border-primary transition-all duration-300">
        <div class="flex justify-between items-start mb-md">
            <div class="bg-white w-10 h-10 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]" style="color: #000; font-variation-settings: 'FILL' 0, 'wght' 500;">piano</span>
            </div>
            <span class="text-[12px] font-bold text-[#00e676] tracking-widest flex items-center gap-0.5">+4%<span class="material-symbols-outlined text-[14px]">trending_up</span></span>
        </div>
        <div class="mt-auto pt-sm">
            <p class="font-label-md text-label-md text-on-surface-variant mb-xs font-bold">Total Instruments</p>
            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">{{ number_format($totalBarang) }}</h2>
        </div>
    </div>
    
    <!-- Card 2 -->
    <div class="bg-transparent border border-outline-variant p-lg rounded-xl flex flex-col hover:border-primary transition-all duration-300">
        <div class="flex justify-between items-start mb-md">
            <div class="bg-white w-10 h-10 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]" style="color: #000; font-variation-settings: 'FILL' 0, 'wght' 500;">login</span>
            </div>
        </div>
        <div class="mt-auto pt-sm">
            <p class="font-label-md text-label-md text-on-surface-variant mb-xs font-bold">Stock Masuk</p>
            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">{{ number_format($totalStockIn) }}</h2>
            <p class="text-[10px] text-outline italic mt-1">Last 24 hours</p>
        </div>
    </div>
    
    <!-- Card 3 -->
    <div class="bg-transparent border border-outline-variant p-lg rounded-xl flex flex-col hover:border-primary transition-all duration-300">
        <div class="flex justify-between items-start mb-md">
            <div class="bg-white w-10 h-10 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]" style="color: #000; font-variation-settings: 'FILL' 0, 'wght' 500;">logout</span>
            </div>
        </div>
        <div class="mt-auto pt-sm">
            <p class="font-label-md text-label-md text-on-surface-variant mb-xs font-bold">Stock Keluar</p>
            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">{{ number_format($totalStockOut) }}</h2>
            <p class="text-[10px] text-outline italic mt-1">Last 24 hours</p>
        </div>
    </div>
    
    <!-- Card 4 (Alert) -->
    <div class="bg-transparent border border-outline-variant p-lg rounded-xl flex flex-col hover:border-error transition-all duration-300">
        <div class="flex justify-between items-start mb-md">
            <div class="bg-error-container/20 w-10 h-10 rounded-lg flex items-center justify-center text-error">
                <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 0, 'wght' 500;">warning</span>
            </div>
        </div>
        <div class="mt-auto pt-sm">
            <p class="font-label-md text-label-md text-on-surface-variant mb-xs font-bold">peringatan Stock terendah</p>
            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">{{ $lowStockAlerts }}</h2>
            <p class="text-[10px] text-on-surface font-bold mt-1">Action Required</p>
            <ul class="mt-2 space-y-1">
                @foreach($lowStockItems as $item)
                    <li class="text-sm text-on-surface-variant">
                        {{ $item->name }} ({{ $item->stock }} units)
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    
    <!-- Card 5 -->
    <div class="bg-transparent border border-outline-variant p-lg rounded-xl flex flex-col hover:border-primary transition-all duration-300">
        <div class="flex justify-between items-start mb-md">
            <div class="bg-white w-10 h-10 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]" style="color: #000; font-variation-settings: 'FILL' 0, 'wght' 500;">leaderboard</span>
            </div>
        </div>
        <div class="mt-auto pt-sm">
            <p class="font-label-md text-label-md text-on-surface-variant mb-xs font-bold">Top Kategori Musik</p>
            <h2 class="font-title-lg text-title-lg text-on-surface font-bold leading-tight">{{ $highestStockInstrument ? $highestStockInstrument->category->name ?? 'Acoustic Gtrs' : 'Acoustic Gtrs' }}</h2>
            <p class="text-[10px] text-outline mt-1">{{ $highestStockInstrument ? number_format($highestStockInstrument->stock) : 0 }} units total</p>
        </div>
    </div>
</section>

<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    
    <!-- Recent Transactions -->
    <!-- Recent Transactions -->
    <div class="lg:col-span-2 bg-surface-container border border-outline-variant rounded-xl overflow-hidden shadow-sm">
        <div class="p-lg flex justify-between items-center border-b border-outline-variant/30">
            <h3 class="font-title-lg text-title-lg text-on-surface font-semibold">Riwayat Transaksi</h3>
            <a href="{{ route('reports') }}" class="font-label-sm text-label-sm text-[#ADC6FF] hover:text-white transition-colors font-bold tracking-wider">
                View All History
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="border-b border-outline-variant/30">
                        <th class="font-label-sm text-[10px] text-on-surface-variant uppercase tracking-widest py-md px-lg">INSTRUMENT / S.N.</th>
                        <th class="font-label-sm text-[10px] text-on-surface-variant uppercase tracking-widest py-md px-lg">ACTION</th>
                        <th class="font-label-sm text-[10px] text-on-surface-variant uppercase tracking-widest py-md px-lg">QUANTITY</th>
                        <th class="font-label-sm text-[10px] text-on-surface-variant uppercase tracking-widest py-md px-lg text-right">DATE</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/30">
                    @forelse($recentTransactions as $tx)
                    <tr class="hover:bg-surface-container-highest/50 transition-colors group">
                        <td class="px-lg py-md">
                            <div class="flex items-center gap-md">
                                @php
                                    $insName = strtolower($tx->instrument->name ?? '');
                                    $catName = strtolower($tx->instrument->category->name ?? '');
                                    $combined = $insName . ' ' . $catName;
                                    
                                    $icon = 'music_note'; // default
                                    if (str_contains($combined, 'drum') || str_contains($combined, 'percussion')) $icon = 'album';
                                    elseif (str_contains($combined, 'ukulele') || str_contains($combined, 'guitar') || str_contains($combined, 'bass')) $icon = 'piano'; // Fallback to piano as seen in screenshot
                                    elseif (str_contains($combined, 'piano') || str_contains($combined, 'keyboard')) $icon = 'piano';
                                    elseif (str_contains($combined, 'headphone')) $icon = 'headphones';
                                    elseif (str_contains($combined, 'focusrite') || str_contains($combined, 'interface') || str_contains($combined, 'gear')) $icon = 'album';
                                    elseif (str_contains($combined, 'sennheiser') || str_contains($combined, 'cable')) $icon = 'all_inclusive';
                                @endphp
                                <div class="w-10 h-10 rounded bg-transparent border border-[#2C394F] flex items-center justify-center text-slate-300">
                                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 0;">{{ $icon }}</span>
                                </div>
                                <div>
                                    <p class="font-body-md text-on-surface font-semibold max-w-[150px] leading-tight mb-1">{{ $tx->instrument->name ?? '-' }}</p>
                                    <p class="text-[10px] font-mono text-outline">SN: #{{ strtoupper(substr($tx->instrument->brand ?? 'UNK', 0, 3)) }}-{{ $tx->instrument->id ?? '00' }}-{{ rand(100, 999) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-lg py-md">
                            @if($tx->transaction_type === 'masuk')
                                <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#25324D] text-[#A6C1F7] text-[9px] font-bold tracking-wider">
                                    <span class="material-symbols-outlined text-[11px]" style="font-variation-settings: 'FILL' 0;">add_circle</span> ADDED
                                </div>
                            @else
                                <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#42251D] text-[#DB906A] text-[9px] font-bold tracking-wider">
                                    <span class="material-symbols-outlined text-[11px]" style="font-variation-settings: 'FILL' 0;">remove_circle</span> REMOVED
                                </div>
                            @endif
                        </td>
                        <td class="px-lg py-md font-body-md text-on-surface">{{ $tx->transaction_type == 'masuk' ? '+' : '-' }}{{ $tx->quantity }} {{ Str::plural('Unit', $tx->quantity) }}</td>
                        <td class="px-lg py-md text-right">
                            <p class="font-body-md text-on-surface leading-snug">
                                {{ \Carbon\Carbon::parse($tx->transaction_date)->isToday() ? 'Today' : (\Carbon\Carbon::parse($tx->transaction_date)->isYesterday() ? 'Yesterday' : \Carbon\Carbon::parse($tx->transaction_date)->format('M d')) }}, {{ \Carbon\Carbon::parse($tx->created_at)->format('h:i') }}<br>
                                {{ \Carbon\Carbon::parse($tx->created_at)->format('A') }}
                            </p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-xl text-outline">No recent transactions</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Categories Visualization (1/3 Column) -->
    <section class="bg-surface-container border border-outline-variant rounded-xl p-lg flex flex-col">
        <div class="mb-lg">
            <h3 class="font-title-lg text-title-lg text-on-surface font-semibold">Inventory Distribution</h3>
            <p class="font-label-md text-label-md text-on-surface-variant">Top 5 Categories by Value</p>
        </div>
        <div id="distribution-container" class="flex-grow flex flex-col justify-start gap-md py-md">
            <!-- Bars will be injected here -->
        </div>
        <!-- Category Spotlight Card -->
        <div class="mt-auto bg-primary/10 border border-primary/20 rounded-lg p-md flex items-center gap-md">
            <div class="text-primary">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
            </div>
            <div>
                <p class="font-label-md text-label-md font-bold text-primary uppercase">Hot Trend</p>
                <p class="font-body-md text-on-surface leading-snug">Analog Synths are up 15% in quarterly valuation.</p>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    // Fetch and render distribution chart data
    function renderDistribution(data) {
        const container = document.getElementById('distribution-container');
        container.innerHTML = '';
        data.categories.slice(0,5).forEach(cat => {
            const percent = data.total ? (cat.value / data.total) * 100 : 0;
            const barHtml = `
                <div class="space-y-md">
                    <div>
                        <div class="flex justify-between items-center mb-xs">
                            <span class="font-label-md text-label-md text-on-surface">${cat.category}</span>
                            <span class="font-mono-sm text-mono-sm text-primary">Rp ${cat.value.toLocaleString()}</span>
                        </div>
                        <div class="h-2 w-full bg-surface-container-lowest rounded-full overflow-hidden">
                            <div class="h-full bg-primary rounded-full chart-bar" style="width: ${percent}%"></div>
                        </div>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', barHtml);
        });
    }

    async function fetchChartData() {
        try {
            const res = await fetch('/dashboard/chart-data');
            const data = await res.json();
            renderDistribution(data);
        } catch (e) {
            console.error('Failed to load chart data', e);
        }
    }

    window.addEventListener('DOMContentLoaded', () => {
        fetchChartData();
    });

    // Optional: listen for a custom event after CRUD operations to refresh chart
    document.addEventListener('crudCompleted', fetchChartData);
</script>
@endsection
