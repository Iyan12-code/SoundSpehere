@extends('layouts.app')

@section('title', 'SoundSphere | Persediaan Alat Musik')

@section('content')
<!-- Page Header -->
<div class="mb-xl">
    @if(session('success'))
    <div class="mb-lg p-md bg-[#00e676]/10 border border-[#00e676]/30 rounded-lg flex items-center gap-md">
        <span class="material-symbols-outlined text-[#00e676]">check_circle</span>
        <p class="font-body-md text-[#00e676] font-bold">{{ session('success') }}</p>
    </div>
    @endif
    <h2 class="font-headline-md text-3xl text-primary ">Manajemen Persediaan</h2>
    <p class="font-body-md text-body-md text-on-surface-variant">Pantau pergerakan stok instrumen musik secara real-time dari seluruh gudang.</p>
</div>

<!-- Action Areas (Bento Layout) -->
<div class="grid grid-cols-12 gap-lg mb-xl">
    <!-- Barang Masuk Card -->
    <div class="col-span-12 md:col-span-6 lg:col-span-4 glass-card rounded-xl p-lg group cursor-pointer hover:border-primary/50 transition-all overflow-hidden relative">
        <div class="absolute -right-4 -top-4 w-32 h-32 bg-primary/5 rounded-full blur-3xl group-hover:bg-primary/10 transition-colors"></div>
        <div class="flex justify-between items-start mb-md relative z-10">
            <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined" style="font-variation-settings: 'wght' 700;">login</span>
            </div>
            <span class="font-mono-sm text-mono-sm text-primary bg-primary/10 px-sm py-xs rounded">Stock Masuk</span>
        </div>
        <h3 class="font-headline-md text-headline-md mb-xs text-on-surface">Barang Masuk</h3>
        <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Input penerimaan instrumen baru dari supplier atau pindahan antar cabang.</p>
        <a href="{{ route('inventory.inbound') }}" class="w-full bg-primary text-on-primary font-label-md py-md rounded-lg flex items-center justify-center gap-sm hover:opacity-90 transition-opacity cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">add_circle</span>
            CATAT PENERIMAAN
        </a>
    </div>
    <!-- Barang Keluar Card -->
    <div class="col-span-12 md:col-span-6 lg:col-span-4 glass-card rounded-xl p-lg group cursor-pointer hover:border-error/50 transition-all overflow-hidden relative">
        <div class="absolute -right-4 -top-4 w-32 h-32 bg-error/5 rounded-full blur-3xl group-hover:bg-error/10 transition-colors"></div>
        <div class="flex justify-between items-start mb-md relative z-10">
            <div class="w-12 h-12 rounded-lg bg-error/10 flex items-center justify-center text-error">
                <span class="material-symbols-outlined" style="font-variation-settings: 'wght' 700;">logout</span>
            </div>
            <span class="font-mono-sm text-mono-sm text-error bg-error/10 px-sm py-xs rounded">Stock Keluar</span>
        </div>
        <h3 class="font-headline-md text-headline-md mb-xs text-on-surface">Barang Keluar</h3>
        <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Proses pengiriman untuk pesanan pelanggan atau pemindahan keluar gudang.</p>
        <a href="{{ route('inventory.outbound') }}" class="w-full border border-outline text-on-surface font-label-md py-md rounded-lg flex items-center justify-center gap-sm hover:bg-surface-container-highest transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">remove_circle</span>
            PROSES PENGELUARAN
        </a>
    </div>
    <!-- Quick Stats / Image Hero -->
    <div class="col-span-12 lg:col-span-4 glass-card rounded-xl p-0 overflow-hidden relative h-[256px]">
        <img class="w-full h-full object-cover opacity-60" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAAKfIdrqwNuqsbpP7fjruWajk18Fk4W63AM6ihMhclxjYx4VJH87mxyYp_e_Ijkl8kNmWMTqgp3Zfjiwx6RSJ9TEsCyDpEhhYF7Ugzgz9Dx7TxEXEkOjO3gAdoJEKZ_shdpuPhwAiSnaWv0h2Gx7EZt_Lo8JIBfyrUv6rdifJxqKjPppWwxb7J5GxnN_2SQzfReeB4WqTOvHN95WxW9x648VvgzByHqZoFZyXPqeZ7bJ7-VzOujtg5J0cAiAOj7G8u2mb7FSmG5Qs">
        <div class="absolute inset-0 bg-gradient-to-t from-[#051424] via-transparent to-transparent flex flex-col justify-end p-lg">
            <div class="flex items-center gap-md">
                <div>
                    <p class="font-label-md text-label-md text-on-secondary-container">STOCK TOTAL</p>
                    <p class="font-display-lg text-display-lg text-primary">{{ number_format($totalStock) }}</p>
                </div>
                <div class="ml-auto text-right">
                    <p class="font-label-md text-label-md text-tertiary">LOW STOCK</p>
                    <p class="font-headline-md text-headline-md text-tertiary">{{ $lowStock }} Items</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock Saat Ini / Terakhir -->
<section class="glass-card rounded-xl overflow-hidden shadow-xl mb-xl">
    <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container">
        <div>
            <h3 class="font-title-lg text-title-lg text-on-surface font-semibold">Stock Alat Musik Saat Ini</h3>
            <p class="font-body-md text-body-md text-on-surface-variant">Daftar persediaan instrumen beserta status ketersediaannya.</p>
        </div>
    </div>
    <div class="overflow-x-auto max-h-[400px] overflow-y-auto">
        <table class="w-full border-collapse text-left">
            <thead class="sticky top-0 z-10">
                <tr class="bg-surface-container-low border-b border-outline-variant">
                    <th class="p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Instrumen / Model</th>
                    <th class="p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Kategori</th>
                    <th class="p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-center">Stock Terakhir</th>
                    <th class="p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-right">Status Ketersediaan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($instruments as $inst)
                <tr class="hover:bg-surface-container-highest/50 transition-colors group border-b border-outline-variant/30">
                    <td class="p-md">
                        <div class="font-body-md text-body-md font-bold text-on-surface">{{ $inst->name }}</div>
                        <div class="font-mono-sm text-mono-sm text-on-surface-variant">{{ $inst->brand }}</div>
                    </td>
                    <td class="p-md">
                        <span class="px-sm py-xs bg-surface-container-highest rounded text-on-surface-variant font-label-md">{{ $inst->category->name ?? '-' }}</span>
                    </td>
                    <td class="p-md text-center">
                        <span class="font-mono-sm text-mono-sm font-bold {{ $inst->stock < 10 ? 'text-error' : 'text-primary' }}">{{ $inst->stock }} Unit</span>
                    </td>
                    <td class="p-md text-right">
                        @if($inst->stock > 0)
                            <span class="px-sm py-xs rounded bg-[#00e676]/10 text-[#00e676] font-label-md border border-[#00e676]/20 inline-flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                TERSEDIA
                            </span>
                        @else
                            <span class="px-sm py-xs rounded bg-error/10 text-error font-label-md border border-error/20 inline-flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[14px]">cancel</span>
                                TIDAK TERSEDIA
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-md text-outline">Belum ada data instrumen.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<!-- Unified Transaction History -->
<section class="glass-card rounded-xl overflow-hidden shadow-xl">
    <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container">
        <div>
            <h3 class="font-title-lg text-title-lg text-on-surface font-semibold">Riwayat Transaksi Terkini</h3>
            <p class="font-body-md text-body-md text-on-surface-variant">Log aktivitas pergerakan instrumen 24 jam terakhir.</p>
        </div>
        <form method="GET" action="{{ route('inventory.index') }}" class="flex gap-md">
            <select name="type" onchange="this.form.submit()" class="p-sm rounded-lg border border-outline-variant hover:bg-surface-container-highest transition-colors cursor-pointer bg-transparent outline-none font-label-md text-on-surface-variant">
                <option value="">Semua Transaksi</option>
                <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
            </select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left">
            <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant">
                    <th class="p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Date &amp; Time</th>
                    <th class="p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Instrument / Model</th>
                    <th class="p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Transaction Type</th>
                    <th class="text-center p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Quantity</th>
                    <th class="p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Handled By</th>
                    <th class="text-right p-md font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                </tr>
            </thead>
                    @forelse($recentTransactions as $tx)
                    <tr class="hover:bg-surface-container-highest/50 transition-colors group">
                        <td class="p-md">
                            <div class="font-body-md text-body-md text-on-surface">{{ \Carbon\Carbon::parse($tx->transaction_date)->format('d M Y') }}</div>
                            <div class="font-mono-sm text-mono-sm text-on-surface-variant">{{ \Carbon\Carbon::parse($tx->created_at)->format('H:i:s') }}</div>
                        </td>
                        <td class="p-md">
                            <div class="flex items-center gap-md">
                                <div class="w-10 h-10 rounded bg-slate-700 flex items-center justify-center text-on-surface-variant">
                                    <span class="material-symbols-outlined">inventory_2</span>
                                </div>
                                <div>
                                    <div class="font-body-md text-body-md font-bold text-on-surface">{{ $tx->instrument->name ?? '-' }}</div>
                                    <div class="font-mono-sm text-mono-sm text-on-surface-variant">{{ $tx->instrument->brand ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="p-md">
                            <span class="flex items-center gap-sm text-{{ $tx->transaction_type == 'masuk' ? 'primary' : 'error' }} font-label-md">
                                <span class="material-symbols-outlined text-[16px]">{{ $tx->transaction_type == 'masuk' ? 'arrow_downward' : 'arrow_upward' }}</span>
                                {{ ucfirst($tx->transaction_type) }}
                            </span>
                        </td>
                        <td class="p-md text-center">
                            <span class="font-mono-sm text-mono-sm bg-surface-container py-xs px-sm rounded text-on-surface">{{ $tx->quantity }} Unit</span>
                        </td>
                        <td class="p-md">
                            <div class="flex items-center gap-sm">
                                <div class="w-6 h-6 rounded-full bg-primary-container text-[10px] flex items-center justify-center font-bold text-on-primary-container">AD</div>
                                <span class="font-body-md text-body-md text-on-surface">Admin</span>
                            </div>
                        </td>
                        <td class="p-md text-right">
                            <span class="px-sm py-xs rounded bg-green-500/10 text-green-400 font-label-md border border-green-500/20">COMPLETED</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-md text-outline">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
        </table>
    </div>
    <!-- Pagination (Omitted for brevity, using take(10)) -->
    <div class="p-md bg-surface-container-low border-t border-outline-variant flex justify-between items-center">
        <p class="font-label-md text-label-md text-on-surface-variant">Menampilkan data transaksi {{ request('type') ? '('.request('type').')' : '' }}</p>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.glass-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });
</script>
@endsection
