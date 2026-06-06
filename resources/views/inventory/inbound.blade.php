@extends('layouts.app')

@section('title', 'SoundSphere | Formulir Barang Masuk')

@section('content')
<div class="mb-xl flex justify-between items-end">
    <div class="w-full">
        @if(session('success'))
        <div class="mb-lg p-md bg-[#00e676]/10 border border-[#00e676]/30 rounded-lg flex items-center gap-md">
            <span class="material-symbols-outlined text-[#00e676]">check_circle</span>
            <p class="font-body-md text-[#00e676] font-bold">{{ session('success') }}</p>
        </div>
        @endif
        @if($errors->any())
        <div class="mb-lg p-md bg-error/10 border border-error/30 rounded-lg flex flex-col gap-xs">
            @foreach($errors->all() as $error)
            <div class="flex items-center gap-md">
                <span class="material-symbols-outlined text-error">error</span>
                <p class="font-body-md text-error font-bold">{{ $error }}</p>
            </div>
            @endforeach
        </div>
        @endif
        <div class="flex items-center gap-2 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider mb-sm">
            <a href="{{ route('inventory.index') }}" class="hover:text-primary transition-colors">INVENTORY</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-on-surface">BARANG MASUK</span>
        </div>
        <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">Formulir Barang Masuk</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Catat kedatangan aset alat musik baru ke gudang pusat.</p>
    </div>
    <div class="bg-surface-container border border-outline-variant rounded-xl p-md flex items-center gap-md">
        <span class="material-symbols-outlined text-primary text-[32px] bg-primary/10 p-sm rounded-lg">inventory_2</span>
        <div>
            <p class="text-[10px] text-on-surface-variant font-bold uppercase tracking-wider">Total Stok Saat Ini</p>
            <p class="font-headline-md text-headline-md font-bold text-on-surface">{{ number_format($totalStock) }} Unit</p>
        </div>
    </div>
</div>

<div class="bg-surface-container-low border border-outline-variant rounded-xl shadow-xl overflow-hidden mb-xl">
    <div class="px-lg py-md border-b border-outline-variant bg-surface-container-high/30 flex justify-between items-center">
        <div class="flex items-center gap-sm">
            <span class="material-symbols-outlined text-on-surface-variant">add_box</span>
            <h3 class="font-title-lg text-title-lg text-on-surface font-semibold">Detail Form Persediaan</h3>
        </div>
        <div class="bg-surface-container border border-outline-variant px-sm py-xs rounded text-[10px] font-mono-sm text-outline">
            ID: TR-IN-{{ date('YmdHis') }}
        </div>
    </div>
    <div class="p-lg">
        <form action="{{ route('inventory.inbound.store') }}" method="POST" class="space-y-lg">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-md">
                <!-- Pilih Alat Musik -->
                <div class="lg:col-span-2 space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant ml-1 block" for="instrument">Pilih Alat Musik</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">music_note</span>
                        </div>
                        <select id="instrument" name="instrument" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 pl-11 pr-md text-on-surface font-body-md appearance-none focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                            <option value="" disabled selected>Cari atau pilih model alat musik...</option>
                            @foreach($instruments as $inst)
                                <option value="{{ $inst->id }}">{{ $inst->name }} - {{ $inst->brand }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-outline pointer-events-none">unfold_more</span>
                    </div>
                    <p class="text-[10px] text-outline italic ml-1 mt-1">Ketik nama model untuk memfilter pencarian.</p>
                </div>
                
                <!-- Jumlah -->
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant ml-1 block" for="quantity">Jumlah</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                            <span class="font-bold text-outline group-focus-within:text-primary transition-colors">#</span>
                        </div>
                        <input type="number" id="quantity" name="quantity" placeholder="0" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 pl-11 pr-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                    </div>
                </div>
            </div>

            <!-- Tanggal & Supplier -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-md">
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant ml-1 block" for="date">Tanggal Masuk</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">calendar_today</span>
                        </div>
                        <input type="date" id="date" name="date" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 pl-11 pr-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                    </div>
                </div>
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant ml-1 block" for="supplier">Supplier</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">local_shipping</span>
                        </div>
                        <select id="supplier" name="supplier" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 pl-11 pr-md text-on-surface font-body-md appearance-none focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                            <option value="" disabled selected>Pilih vendor pemasok...</option>
                            <option value="PT Yamaha Musik Indonesia">PT Yamaha Musik Indonesia</option>
                            <option value="Fender Musical Instruments">Fender Musical Instruments</option>
                            <option value="Korg Inc.">Korg Inc.</option>
                            <option value="Roland Corporation">Roland Corporation</option>
                            <option value="Supplier Lokal (Distributor)">Supplier Lokal (Distributor)</option>
                            <option value="Lainnya">Lainnya...</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>
            </div>

            <!-- Catatan -->
            <div class="space-y-xs">
                <label class="font-label-md text-label-md text-on-surface-variant ml-1 block" for="notes">Catatan Tambahan</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Berikan keterangan detail pengiriman, kondisi fisik saat diterima, atau nomor surat jalan..." class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 px-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary outline-none resize-none"></textarea>
            </div>

            <div class="border-t border-outline-variant pt-lg flex justify-end gap-md mt-xl">
                <button type="button" class="px-xl py-3 border border-outline-variant text-on-surface-variant rounded-lg font-label-md text-label-md hover:bg-surface-container-highest transition-colors active:scale-[0.98]">Batalkan</button>
                <button type="submit" class="px-xl py-3 bg-surface-container-lowest text-on-surface border border-outline-variant rounded-lg font-label-md text-label-md flex items-center gap-2 hover:bg-surface-container-highest transition-colors shadow-lg active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[18px]">save</span> Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Transaksi Terakhir -->
<div>
    <h3 class="font-title-lg text-title-lg text-on-surface font-semibold mb-md">Transaksi Terakhir (Masuk)</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        @forelse($recentTransactions as $tx)
        <!-- Card -->
        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-md hover:border-primary transition-colors cursor-pointer">
            <div class="flex justify-between items-start mb-md">
                <span class="bg-[#e8f5e9] text-[#2e7d32] text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">DITERIMA</span>
                <span class="text-[10px] text-outline">{{ \Carbon\Carbon::parse($tx->created_at)->diffForHumans() }}</span>
            </div>
            <h4 class="font-title-md text-title-md text-on-surface font-bold">{{ $tx->instrument->name ?? 'Unknown' }}</h4>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-md">{{ $tx->quantity }} Unit</p>
            <div class="flex items-center gap-sm mt-auto">
                <div class="w-8 h-8 rounded bg-surface-container-highest flex items-center justify-center border border-outline-variant">
                    <span class="material-symbols-outlined text-[16px] text-on-surface-variant">person</span>
                </div>
                <div>
                    <p class="text-[10px] text-outline">Petugas Penerima</p>
                    <p class="font-label-md text-[12px] text-on-surface font-semibold">Admin</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center text-outline">Belum ada transaksi masuk</div>
        @endforelse
    </div>
</div>
@endsection
