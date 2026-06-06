@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru - SoundSphere')

@section('content')
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 mb-8 text-on-surface-variant font-label-md text-label-md">
    <a href="{{ route('master.users.index') }}" class="hover:text-primary transition-colors">Master Data</a>
    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    <a href="{{ route('master.users.index') }}" class="hover:text-primary transition-colors">Manajemen Pengguna</a>
    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    <span class="text-primary font-bold">Tambah Pengguna</span>
</nav>

<header class="mb-lg">
    <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Tambah Pengguna Baru</h2>
    <p class="font-body-md text-body-md text-on-surface-variant">Daftarkan pengguna sistem baru dengan hak akses yang sesuai ke dalam platform SoundSphere.</p>
</header>

<form id="addUserForm" action="{{ route('master.users.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
<div class="grid grid-cols-12 gap-gutter">
    <!-- Main Form Column -->
    <div class="col-span-12 lg:col-span-8">
        <section class="glass-panel rounded-xl p-xl shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div class="md:col-span-2">
                        <label class="block font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-2 block">Nama Lengkap</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-on-surface-variant">person</span>
                            <input name="name" required class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg pl-12 pr-4 py-3 text-body-lg text-on-surface transition-all outline-none" id="fullname" placeholder="Masukkan nama lengkap" type="text" value="{{ old('name') }}">
                        </div>
                        @error('name') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Email Address -->
                    <div class="md:col-span-2">
                        <label class="block font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-2 block">Alamat Email</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-on-surface-variant">mail</span>
                            <input name="email" required class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg pl-12 pr-4 py-3 text-body-lg text-on-surface transition-all outline-none font-mono-sm" id="email" placeholder="contoh@soundsphere.com" type="email" value="{{ old('email') }}">
                        </div>
                        @error('email') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Phone Number -->
                    <div class="md:col-span-2">
                        <label class="block font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-2 block">Nomor Telepon</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-on-surface-variant">call</span>
                            <input name="phone" class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg pl-12 pr-4 py-3 text-body-lg text-on-surface transition-all outline-none" placeholder="+62 812-3456-7890" type="text" value="{{ old('phone') }}">
                        </div>
                    </div>
                    <!-- System Role -->
                    <div class="md:col-span-1">
                        <label class="block font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-2 block">Role Sistem</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-on-surface-variant">verified_user</span>
                            <select name="role" id="role-select" required class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg pl-12 pr-10 py-3 text-body-lg text-on-surface transition-all outline-none appearance-none cursor-pointer">
                                <option value="">Pilih Role</option>
                                <option value="SUPER_ADMIN" {{ old('role') == 'SUPER_ADMIN' ? 'selected' : '' }}>Super Admin</option>
                                <option value="INVENTORY_MGR" {{ old('role') == 'INVENTORY_MGR' ? 'selected' : '' }}>Inventory Manager</option>
                                <option value="STAFF_GUDANG" {{ old('role') == 'STAFF_GUDANG' ? 'selected' : '' }}>Staff Gudang</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-4 pointer-events-none text-on-surface-variant">expand_more</span>
                        </div>
                        @error('role') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Status -->
                    <div class="md:col-span-1">
                        <label class="block font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-2 block">Status</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-on-surface-variant">toggle_on</span>
                            <select name="status" required class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg pl-12 pr-10 py-3 text-body-lg text-on-surface transition-all outline-none appearance-none cursor-pointer">
                                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Non-Aktif" {{ old('status') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-4 pointer-events-none text-on-surface-variant">expand_more</span>
                        </div>
                        @error('status') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Password -->
                    <div>
                        <label class="block font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-2 block">Password</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-on-surface-variant">lock</span>
                            <input name="password" required class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg pl-12 pr-4 py-3 text-body-lg text-on-surface transition-all outline-none" placeholder="••••••••" type="password">
                        </div>
                        @error('password') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Confirm Password -->
                    <div>
                        <label class="block font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-2 block">Konfirmasi Password</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-on-surface-variant">lock_reset</span>
                            <input name="password_confirmation" required class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg pl-12 pr-4 py-3 text-body-lg text-on-surface transition-all outline-none" placeholder="••••••••" type="password">
                        </div>
                    </div>
                </div>
                <!-- Form Actions -->
                <div class="pt-8 border-t border-outline-variant flex items-center justify-end gap-4">
                    <a href="{{ route('master.users.index') }}" class="px-6 py-2.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high transition-colors text-center cursor-pointer">Batal</a>
                    <button class="px-8 py-2.5 rounded-lg font-label-md text-label-md bg-primary text-on-primary hover:opacity-90 active:scale-95 transition-all flex items-center gap-2 shadow-lg shadow-primary/20 cursor-pointer font-bold" type="submit">
                        <span class="material-symbols-outlined text-[18px]">person_add</span>
                        Tambah Pengguna
                    </button>
                </div>
            </div>
        </section>
    </div>
    
    <!-- Right Column: Sidebar Detail -->
    <div class="col-span-12 lg:col-span-4 space-y-gutter">
        <!-- Profile Preview Card -->
        <div class="glass-panel rounded-xl p-lg relative overflow-hidden group shadow-md bg-surface-container">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-transparent opacity-50"></div>
            <h3 class="font-label-md text-label-md text-on-surface-variant uppercase mb-6 flex items-center gap-2 text-on-surface">
                <span class="material-symbols-outlined text-[14px]">visibility</span>
                Pratinjau Profil
            </h3>
            <div class="relative z-10 flex flex-col items-center text-center">
                <label for="profile_image" class="w-24 h-24 rounded-full bg-surface-container-high border-2 border-dashed border-outline-variant flex items-center justify-center text-on-surface-variant mb-4 group-hover:border-primary transition-colors cursor-pointer overflow-hidden relative">
                    <span class="material-symbols-outlined text-4xl z-10">add_a_photo</span>
                    <img id="image-preview" class="absolute inset-0 w-full h-full object-cover hidden z-20">
                    <input type="file" name="profile_image" id="profile_image" class="hidden" accept="image/*" form="addUserForm">
                </label>
                <h4 class="font-title-lg text-title-lg text-on-surface font-semibold" id="preview-name">Nama Pengguna</h4>
                <p class="font-body-md text-body-md text-on-surface-variant mb-4" id="preview-email">email@soundsphere.com</p>
                <div id="preview-role" class="px-4 py-1.5 rounded-full bg-primary-container/20 border border-primary/30 text-primary font-label-md text-[10px] uppercase tracking-widest">
                    Role Belum Dipilih
                </div>
            </div>
        </div>
        <!-- Security Tips Card -->
        <div class="bg-primary-container/10 border border-primary/20 rounded-xl p-lg shadow-sm">
            <div class="flex gap-4">
                <span class="material-symbols-outlined text-primary">security</span>
                <div class="space-y-2">
                    <h4 class="font-label-md text-label-md text-primary font-bold">Panduan Keamanan</h4>
                    <ul class="space-y-3 text-on-surface-variant leading-relaxed">
                        <li class="flex gap-2 text-body-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-1.5 shrink-0"></span>
                            Password harus mengandung minimal 8 karakter.
                        </li>
                        <li class="flex gap-2 text-body-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-1.5 shrink-0"></span>
                            Gunakan kombinasi huruf, angka, dan simbol.
                        </li>
                        <li class="flex gap-2 text-body-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary mt-1.5 shrink-0"></span>
                            Email yang didaftarkan akan menerima link verifikasi otomatis.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Decorative Branding Card -->
        <div class="rounded-xl overflow-hidden h-32 relative border border-outline-variant group shadow-sm">
            <img class="w-full h-full object-cover grayscale opacity-30 group-hover:scale-110 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDazrUXJFIEFKpPn5qP0mntjhS9yNF5lfm2WMzybIhxu6ysBV9kME1ylwXUzxWfwwxTmd1lP7Y6quOse1B9YWP7Axu-cn8JbO8hs0i013QhCkrVVjWFZ3Mdotev-AcmiV3dkUNveg1TpiEOYg_k5L7CwaDdqOFALKAuoY5varXHBzcPEo-0QamE9ouoynTiokOSpepEk_psIz2WTrmSR7Hpw3aIV0CpEndDCm3LjHzLPY9vkzxZ_ttINj_BMAVNKfzdsz1El2Fvbpg">
            <div class="absolute inset-0 bg-gradient-to-t from-background to-transparent"></div>
            <div class="absolute bottom-3 left-4">
                <p class="font-mono-sm text-[10px] text-primary/60 tracking-widest uppercase">System Provisioning</p>
            </div>
        </div>
    </div>
</div>
</form>
@endsection

@section('scripts')
<script>
    const nameInput = document.getElementById('fullname');
    const emailInput = document.getElementById('email');
    const roleSelect = document.getElementById('role-select');
    const previewName = document.getElementById('preview-name');
    const previewEmail = document.getElementById('preview-email');
    const previewRole = document.getElementById('preview-role');

    // Real-time preview sync
    if (nameInput && previewName) {
        nameInput.addEventListener('input', (e) => {
            previewName.textContent = e.target.value || "Nama Pengguna";
        });
    }

    if (emailInput && previewEmail) {
        emailInput.addEventListener('input', (e) => {
            previewEmail.textContent = e.target.value || "email@soundsphere.com";
        });
    }

    if (roleSelect && previewRole) {
        roleSelect.addEventListener('change', (e) => {
            const val = e.target.value;
            if (val === "SUPER_ADMIN") {
                previewRole.textContent = "Super Admin";
            } else if (val === "INVENTORY_MGR") {
                previewRole.textContent = "Inventory Manager";
            } else if (val === "STAFF_GUDANG") {
                previewRole.textContent = "Staff Gudang";
            } else {
                previewRole.textContent = "Role Belum Dipilih";
            }
        });
    }

    // Image preview
    const imageInput = document.getElementById('profile_image');
    const imagePreview = document.getElementById('image-preview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // Submission interaction
    const form = document.getElementById('addUserForm');
    if (form) {
        form.addEventListener('submit', (e) => {
            const btn = form.querySelector('button[type="submit"]');
            
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">sync</span> Memproses...';
            btn.classList.add('opacity-80', 'cursor-not-allowed');
            // Do not disable button because it might prevent submission value or trigger bugs in some browsers
        });
    }
</script>
@endsection
