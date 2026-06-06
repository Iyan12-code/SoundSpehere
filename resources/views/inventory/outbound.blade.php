@extends('layouts.app')

@section('title', 'SoundSphere | Formulir Barang Keluar')

@section('content')
<div class="mb-xl">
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
        <span class="text-on-surface">TRANSAKSI KELUAR</span>
    </div>
    <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">Formulir Barang Keluar</h1>
    <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Catat pengeluaran instrumen musik untuk penjualan atau pemindahan aset.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <!-- Left Form -->
    <div class="lg:col-span-2 bg-surface-container-low border border-outline-variant rounded-xl p-lg shadow-xl">
        <form action="{{ route('inventory.outbound.store') }}" method="POST" class="space-y-lg">
            @csrf
            
            <!-- Pilih Alat Musik -->
            <div class="space-y-xs">
                <label class="font-label-md text-label-md text-on-surface-variant uppercase ml-1 block" for="instrument">Pilih Alat Musik</label>
                <div class="relative">
                    <select id="instrument" name="instrument" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 px-md text-on-surface font-body-md appearance-none focus:ring-1 focus:ring-primary focus:border-primary outline-none" required>
                        <option value="" disabled selected>Pilih instrumen...</option>
                        @foreach($instruments as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->name }} - Stok: {{ $inst->stock }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                </div>
            </div>

            <!-- Jumlah & Tanggal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant uppercase ml-1 block" for="quantity">Jumlah Keluar</label>
                    <input type="number" id="quantity" name="quantity" placeholder="0" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 px-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                </div>
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant uppercase ml-1 block" for="date">Tanggal Keluar</label>
                    <input type="date" id="date" name="date" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 px-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                </div>
            </div>

            <!-- Tujuan -->
            <div class="space-y-xs">
                <label class="font-label-md text-label-md text-on-surface-variant uppercase ml-1 block" for="destination">Tujuan / Pembeli</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">person</span>
                    </div>
                    <input type="text" id="destination" name="destination" placeholder="Nama instansi atau pembeli perorangan" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 pl-11 pr-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                </div>
            </div>

            <!-- Keterangan -->
            <div class="space-y-xs">
                <label class="font-label-md text-label-md text-on-surface-variant uppercase ml-1 block" for="notes">Keterangan Tambahan</label>
                <textarea id="notes" name="notes" rows="4" placeholder="Alasan pengeluaran, nomor invoice, atau detail pengiriman..." class="w-full bg-surface-container-highest border border-outline-variant rounded-lg py-3 px-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary outline-none resize-none"></textarea>
            </div>

            <div class="border-t border-outline-variant pt-lg flex justify-end gap-md">
                <button type="button" class="px-xl py-3 border border-outline-variant text-on-surface-variant rounded-lg font-label-md text-label-md uppercase tracking-wider hover:bg-surface-container-highest transition-colors active:scale-[0.98]">Batalkan</button>
                <button type="submit" class="px-xl py-3 bg-surface-container-lowest text-on-surface border border-outline-variant rounded-lg font-label-md text-label-md uppercase tracking-wider hover:bg-surface-container-highest transition-colors shadow-lg active:scale-[0.98]">Proses Transaksi</button>
            </div>
        </form>
    </div>

    <!-- Right Side -->
    <div class="space-y-gutter">
        <!-- Instrument Preview -->
        <div class="bg-surface-container-low border border-outline-variant rounded-xl overflow-hidden shadow-xl">
            <!-- Item Preview Card -->
            <div class="relative h-48 bg-surface-container-highest flex items-center justify-center p-lg">
                <span id="preview-icon" class="material-symbols-outlined text-[80px] text-outline opacity-50">inventory_2</span>
                <img id="preview-image" src="" alt="Preview" class="absolute inset-0 w-full h-full object-cover hidden opacity-80 mix-blend-overlay">
                <div class="absolute bottom-md left-md right-md flex justify-between items-end">
                    <span id="preview-tag" class="bg-surface/80 backdrop-blur-md px-sm py-xs rounded text-[10px] font-bold uppercase tracking-wider text-on-surface shadow-sm">Pilih Item</span>
                </div>
            </div>
            <div class="p-lg">
                <h3 id="preview-name" class="font-title-lg text-title-lg text-on-surface font-bold mb-xs">Pilih Instrumen</h3>
                <p class="font-body-md text-on-surface-variant mb-md flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">inventory_2</span> <span id="preview-stock">Pilih dari daftar untuk info detail</span>
                </p>
                <div class="space-y-sm text-body-md font-body-md border-t border-outline-variant pt-md">
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Maintenance Terakhir</span>
                        <span id="preview-update" class="text-on-surface font-semibold">-</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Box -->
        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-lg">
            <div class="flex items-center gap-sm text-outline mb-md">
                <span class="material-symbols-outlined">lightbulb</span>
                <h4 class="font-title-md text-title-md font-semibold">Informasi Penting</h4>
            </div>
            <ul class="space-y-sm text-body-sm font-body-sm text-outline list-disc pl-md">
                <li>Pastikan nomor seri instrumen sesuai dengan yang ada di label fisik sebelum pengiriman.</li>
                <li>Setiap transaksi keluar akan otomatis memperbarui laporan inventaris real-time.</li>
                <li>Gunakan kolom keterangan untuk mencatat cacat kecil jika ada sebelum barang keluar.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const instruments = @json($instruments);
        const select = document.getElementById('instrument');
        
        const previewName = document.getElementById('preview-name');
        const previewTag = document.getElementById('preview-tag');
        const previewStock = document.getElementById('preview-stock');
        const previewUpdate = document.getElementById('preview-update');
        const previewIcon = document.getElementById('preview-icon');
        
        select.addEventListener('change', function() {
            const selectedId = this.value;
            const item = instruments.find(i => i.id == selectedId);
            
            if (item) {
                previewName.textContent = item.name;
                previewTag.textContent = item.brand || 'No Brand';
                previewStock.innerHTML = `Sisa Stok: <strong class="${item.stock < 5 ? 'text-error' : 'text-primary'}">${item.stock} Unit</strong>`;
                
                const txs = item.stock_transactions || [];
                if(txs.length > 0) {
                    const dateObj = new Date(txs[0].transaction_date);
                    previewUpdate.textContent = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
                } else {
                    previewUpdate.textContent = 'Belum pernah';
                }
                
                // Ganti gambar berdasarkan nama
                let imageUrl = 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=800&q=80'; // Default music gear
                const lowerName = item.name.toLowerCase();
                
                if(lowerName.includes('gitar') || lowerName.includes('stratocaster') || lowerName.includes('ukulele')) {
                    imageUrl = 'https://images.unsplash.com/photo-1550995694-3f5f4a7e1bd2?w=800&q=80';
                } else if(lowerName.includes('bass')) {
                    imageUrl = 'https://images.unsplash.com/photo-1512684534440-b6ab2572111d?w=800&q=80'; // Bass
                } else if(lowerName.includes('piano') || lowerName.includes('keyboard') || lowerName.includes('synthesizer')) {
                    imageUrl = 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?w=800&q=80';
                } else if(lowerName.includes('drum') || lowerName.includes('cajon')) {
                    imageUrl = 'https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?w=800&q=80';
                } else if(lowerName.includes('biola') || lowerName.includes('cello')) {
                    imageUrl = 'https://images.unsplash.com/photo-1612225330812-01a9c6b355ec?w=800&q=80'; // Violin/Cello
                } else if(lowerName.includes('terompet') || lowerName.includes('flute') || lowerName.includes('klarinet')) {
                    imageUrl = 'https://images.unsplash.com/photo-1573871666457-7c7329118cf9?w=800&q=80'; // Wind
                }
                
                const previewImage = document.getElementById('preview-image');
                previewImage.onload = () => {
                    previewImage.classList.remove('hidden');
                    previewIcon.classList.add('hidden');
                };
                previewImage.src = imageUrl;
            }
        });
    });
</script>
@endsection
