@extends('layouts.app')

@section('title', 'SoundSphere - Tambah Kategori')

@section('content')
<div class="mb-xl">
    <nav class="flex items-center gap-sm text-outline font-label-md mb-xs">
        <a href="{{ route('master.categories.index') }}" class="hover:text-primary">Master Data</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <a href="{{ route('master.categories.index') }}" class="hover:text-primary">Kategori</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-primary font-bold">Tambah Baru</span>
    </nav>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-xl">
    <div class="lg:col-span-8 bg-surface-container-low border border-outline-variant rounded-2xl p-xl shadow-lg relative">
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#AEC6FF] rounded-l-2xl"></div>
        <div class="mb-xl pl-md">
            <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mb-xs">Tambah Kategori Baru</h2>
            <p class="font-body-md text-on-surface-variant">Definisikan klasifikasi instrumen baru untuk mengorganisir inventaris SoundSphere dengan lebih presisi.</p>
        </div>

        <form action="{{ route('master.categories.store') }}" method="POST" class="space-y-lg pl-md">
            @csrf
            
            <div class="space-y-xs">
                <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest text-xs font-bold block mb-2">Nama Kategori</label>
                <input type="text" name="name" id="name-input" required placeholder="Contoh: Gitar Elektrik, Piano Grand..." class="w-full bg-surface-container border border-outline-variant rounded-xl p-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all placeholder:text-outline/50">
            </div>

            <div class="space-y-xs">
                <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest text-xs font-bold block mb-2">Deskripsi</label>
                <textarea name="description" id="desc-input" rows="4" placeholder="Jelaskan karakteristik unik dari kategori ini..." class="w-full bg-surface-container border border-outline-variant rounded-xl p-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none placeholder:text-outline/50"></textarea>
            </div>

            <div class="space-y-xs pt-md">
                <div class="flex justify-between items-center mb-md">
                    <label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest text-xs font-bold">Pilih Ikon Visual</label>
                    <span class="font-mono-sm text-outline text-xs tracking-widest">ID_ICON_042</span>
                </div>
                
                <div class="flex flex-wrap gap-md">
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="piano" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">piano</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="music_note" class="peer sr-only" checked>
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">music_note</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="equalizer" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">equalizer</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="speaker" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">speaker</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="headphones" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">headphones</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="mic" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">mic</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="album" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">album</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="queue_music" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">queue_music</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="library_music" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">library_music</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="icon" value="add" class="peer sr-only">
                        <div class="w-16 h-16 rounded-xl border border-outline-variant bg-surface-container flex items-center justify-center text-outline peer-checked:bg-[#5B9CFF] peer-checked:text-black peer-checked:border-[#5B9CFF] transition-all hover:bg-surface-container-high shadow-sm">
                            <span class="material-symbols-outlined text-[28px]">add</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-md pt-xl border-t border-outline-variant/30 mt-xl">
                <a href="{{ route('master.categories.index') }}" class="px-8 py-3 font-label-md text-label-md text-on-surface-variant hover:text-white transition-colors cursor-pointer">Batal</a>
                <button type="submit" class="bg-[#AEC6FF] text-black px-8 py-3 rounded-xl font-label-md text-label-md font-bold hover:bg-[#8CAEFF] transition-colors flex items-center gap-xs shadow-lg shadow-primary/10 cursor-pointer">
                    <span class="material-symbols-outlined text-sm">save</span>
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>

    <div class="lg:col-span-4 space-y-lg">
        <div class="bg-surface-container-low border border-outline-variant rounded-2xl p-xl shadow-lg relative overflow-hidden">
            <div class="flex items-center gap-xs text-outline font-label-md uppercase tracking-widest text-xs mb-lg">
                <span class="material-symbols-outlined text-sm">visibility</span>
                PRATINJAU KARTU
            </div>
            
            <div class="bg-[#1A212E] border border-outline-variant rounded-2xl p-xl shadow-2xl relative overflow-hidden group">
                <div class="absolute right-0 top-0 w-32 h-32 bg-primary/5 rounded-bl-full pointer-events-none"></div>
                
                <div class="w-14 h-14 bg-[#4A5568] rounded-xl flex items-center justify-center text-[#AEC6FF] mb-lg" id="preview-icon-bg">
                    <span class="material-symbols-outlined text-[32px]" id="preview-icon">music_note</span>
                </div>
                
                <h3 class="font-headline-md text-headline-md text-white font-bold mb-xs" id="preview-name">Nama Kategori</h3>
                <p class="font-body-md text-outline mb-xl line-clamp-2" id="preview-desc">Deskripsi singkat yang Anda masukkan akan tampil di sini untuk memudahkan...</p>
                
                <div class="flex items-end justify-between mt-auto">
                    <div>
                        <p class="text-[10px] uppercase tracking-widest text-outline font-bold mb-1">Jumlah Asset</p>
                        <p class="font-headline-sm text-white">0</p>
                    </div>
                    <div class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-outline group-hover:border-[#AEC6FF] group-hover:text-[#AEC6FF] transition-all">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#1A2840] border border-[#2D3E5E] rounded-2xl p-lg flex gap-md shadow-md">
            <span class="material-symbols-outlined text-[#AEC6FF]">info</span>
            <div>
                <h4 class="font-label-md text-label-md text-[#AEC6FF] font-bold mb-xs tracking-wider uppercase text-xs">Panduan Taksonomi</h4>
                <p class="font-body-sm text-body-sm text-outline leading-relaxed">
                    Kategori yang baru dibuat akan segera muncul di dashboard inventaris dan laporan stok bulanan. Pastikan nama kategori belum pernah digunakan sebelumnya.
                </p>
            </div>
        </div>

        <div class="bg-surface-container rounded-2xl overflow-hidden border border-outline-variant shadow-md relative h-[200px]">
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAnYza2H8QNFdCBpksnSjKY94YZZusWzsVpoSSMxxCTxj7EFYljNECHsrCDIOzZXRIUU7hJzTAzDqNf-e5C6iSjhhnr3RESTfzIEAshnvhoIr76fgNxu-deu5Sz5kfKyZGw2xACfezysgWkcUY3hACDi3XTEDy5Px0b6sgdW5d47ODZ1V58P6NKuZqY4MRxjvV3v9poFWYqirHj8gmD9bznmdk_72E29rTYdnDOyz5BZs0QyI9TkEeAXAX_5JnihOCglj1NwGuAIow" class="w-full h-full object-cover opacity-50 grayscale blend-luminosity hover:grayscale-0 transition-all duration-1000">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F1522] to-transparent"></div>
            <p class="absolute bottom-md left-md font-mono-sm text-[10px] tracking-widest text-[#AEC6FF] uppercase">Authentic Craftsmanship</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const nameInput = document.getElementById('name-input');
    const descInput = document.getElementById('desc-input');
    const previewName = document.getElementById('preview-name');
    const previewDesc = document.getElementById('preview-desc');
    const previewIcon = document.getElementById('preview-icon');
    const radios = document.querySelectorAll('input[name="icon"]');

    nameInput.addEventListener('input', (e) => {
        previewName.textContent = e.target.value || 'Nama Kategori';
    });

    descInput.addEventListener('input', (e) => {
        previewDesc.textContent = e.target.value || 'Deskripsi singkat yang Anda masukkan akan tampil di sini untuk memudahkan...';
    });

    radios.forEach(radio => {
        radio.addEventListener('change', (e) => {
            if(e.target.checked) {
                previewIcon.textContent = e.target.value;
            }
        });
    });
</script>
@endsection
