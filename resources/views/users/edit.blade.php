@extends('layouts.app')
@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Edit Profil - SoundSphere')

@section('content')
<!-- Breadcrumbs -->
<div class="flex items-center gap-2 mb-8 text-on-surface-variant font-label-md text-label-md">
    <a class="hover:text-primary transition-colors" href="{{ route('master.users.index') }}">Master Data</a>
    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    <a class="hover:text-primary transition-colors" href="{{ route('master.users.index') }}">Manajemen Pengguna</a>
    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    <span class="text-primary font-bold">Edit Profil</span>
</div>

<form id="editProfileForm" action="{{ route('master.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
<div class="grid grid-cols-12 gap-gutter">
    <!-- Profile Identity Section -->
    <div class="col-span-12 lg:col-span-4 space-y-6">
        <div class="bg-surface-container rounded-xl p-8 border border-outline-variant/30 flex flex-col items-center text-center shadow-md">
            <label for="profile_image" class="relative group cursor-pointer block">
                <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-primary/20 shadow-xl bg-surface-container-highest flex items-center justify-center">
                    @if($user->profile_image)
                        <img id="image-preview" alt="{{ $user->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ Storage::url($user->profile_image) }}">
                    @else
                        <span class="material-symbols-outlined text-outline text-[48px]">person</span>
                        <img id="image-preview" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 hidden absolute inset-0 z-10" src="">
                    @endif
                </div>
                <div class="absolute bottom-1 right-1 bg-primary text-on-primary p-2 rounded-full shadow-lg hover:scale-110 active:scale-95 transition-all z-20">
                    <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                </div>
                <input type="file" name="profile_image" id="profile_image" class="hidden" accept="image/*" form="editProfileForm">
            </label>
            <div class="mt-6">
                <h2 class="font-headline-md text-headline-md text-on-surface font-bold" id="preview-name">{{ $user->name }}</h2>
                <p class="font-body-md text-body-md text-on-surface-variant mt-1" id="preview-role">{{ str_replace('_', ' ', $user->role ?? 'USER') }} • SoundSphere HQ</p>
            </div>
            <div class="mt-8 w-full pt-6 border-t border-outline-variant/20 flex justify-around">
                <div class="text-center">
                    <p class="text-[10px] uppercase text-primary font-bold tracking-widest">Entries</p>
                    <p class="font-headline-md text-headline-md text-on-surface font-bold">1,284</p>
                </div>
                <div class="text-center">
                    <p class="text-[10px] uppercase text-primary font-bold tracking-widest">Reports</p>
                    <p class="font-headline-md text-headline-md text-on-surface font-bold">42</p>
                </div>
            </div>
        </div>
        
        <div class="bg-surface-container rounded-xl p-6 border border-outline-variant/30 shadow-md">
            <h3 class="font-title-lg text-title-lg text-on-surface mb-4 font-bold">Keamanan Akun</h3>
            <div class="flex items-center gap-3 p-3 {{ $user->status == 'Aktif' ? 'bg-primary/5 border-primary/20' : 'bg-outline/5 border-outline/20' }} rounded-lg border">
                <span class="material-symbols-outlined {{ $user->status == 'Aktif' ? 'text-primary' : 'text-outline' }}" style="font-variation-settings: 'FILL' 1;">{{ $user->status == 'Aktif' ? 'verified_user' : 'gpp_bad' }}</span>
                <div class="text-left">
                    <p class="font-label-md text-label-md text-on-surface font-bold">Status: {{ $user->status ?? 'Aktif' }}</p>
                    <p class="text-[11px] text-on-surface-variant mt-0.5">Terakhir login: {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->diffForHumans() : 'Belum pernah login' }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Form Section -->
    <div class="col-span-12 lg:col-span-8">
        <div class="bg-surface-container rounded-xl border border-outline-variant/30 overflow-hidden shadow-2xl">
            <div class="p-8 space-y-8">
                <div>
                    <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Detail Profil</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">Perbarui informasi pribadi dan preferensi akses pengguna.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant px-1 block">Nama Lengkap</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">person</span>
                            <input name="name" required class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg py-3 pl-12 pr-4 text-on-surface font-body-md form-input-focus transition-all outline-none" id="fullname" type="text" value="{{ old('name', $user->name) }}">
                        </div>
                        @error('name') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Email -->
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant px-1 block">Alamat Email</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">mail</span>
                            <input name="email" required class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg py-3 pl-12 pr-4 text-on-surface font-body-md form-input-focus transition-all outline-none font-mono-sm" type="email" value="{{ old('email', $user->email) }}">
                        </div>
                        @error('email') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Role -->
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant px-1 block">Role Sistem</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">verified_user</span>
                            <select name="role" id="role-select" required class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg py-3 pl-12 pr-10 text-on-surface font-body-md form-input-focus transition-all outline-none appearance-none cursor-pointer">
                                <option value="SUPER_ADMIN" {{ old('role', $user->role) == 'SUPER_ADMIN' ? 'selected' : '' }}>Super Admin</option>
                                <option value="INVENTORY_MGR" {{ old('role', $user->role) == 'INVENTORY_MGR' ? 'selected' : '' }}>Inventory Manager</option>
                                <option value="STAFF_GUDANG" {{ old('role', $user->role) == 'STAFF_GUDANG' ? 'selected' : '' }}>Staff Gudang</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
                        </div>
                        @error('role') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Status -->
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant px-1 block">Status</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">toggle_on</span>
                            <select name="status" required class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg py-3 pl-12 pr-10 text-on-surface font-body-md form-input-focus transition-all outline-none appearance-none cursor-pointer">
                                <option value="Aktif" {{ old('status', $user->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Non-Aktif" {{ old('status', $user->status) == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
                        </div>
                        @error('status') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <!-- Phone -->
                    <div class="space-y-2 md:col-span-2">
                        <label class="font-label-md text-label-md text-on-surface-variant px-1 block">Nomor Telepon</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">call</span>
                            <input name="phone" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg py-3 pl-12 pr-4 text-on-surface font-body-md form-input-focus transition-all outline-none" type="text" value="{{ old('phone', $user->phone) }}" placeholder="+62...">
                        </div>
                    </div>
                </div>
                
                <div class="pt-6 border-t border-outline-variant/20">
                    <h3 class="font-title-lg text-title-lg text-on-surface mb-6 font-bold">Ubah Password <span class="text-on-surface-variant font-body-md text-body-md font-normal">(Opsional)</span></h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant px-1 block">Password Baru</label>
                                <input name="password" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg py-3 px-4 text-on-surface font-body-md form-input-focus transition-all outline-none" placeholder="••••••••••••" type="password">
                                @error('password') <span class="text-error text-label-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant px-1 block">Konfirmasi Password Baru</label>
                                <input name="password_confirmation" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg py-3 px-4 text-on-surface font-body-md form-input-focus transition-all outline-none" placeholder="Ulangi password baru" type="password">
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-4 bg-surface-container-lowest rounded-lg border border-outline-variant/30">
                            <span class="material-symbols-outlined text-tertiary">info</span>
                            <p class="text-[12px] text-on-surface-variant leading-relaxed">Kosongkan kolom password jika Anda tidak ingin mengubahnya. Password minimal 8 karakter.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Footer -->
            <div class="px-8 py-6 bg-surface-container-low border-t border-outline-variant/30 flex justify-between items-center">
                <a href="{{ route('master.users.index') }}" class="text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors px-6 py-2 cursor-pointer">
                    Batal
                </a>
                <div class="flex gap-4">
                    <button class="px-8 py-3 bg-primary text-on-primary rounded-lg font-headline-md text-label-md hover:opacity-90 active:scale-95 transition-all flex items-center gap-2 cursor-pointer font-bold shadow-md" type="submit">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Additional Context Card -->
        <div class="mt-8 p-6 bg-error-container/10 border border-error-container/30 rounded-xl flex items-start gap-4 shadow-sm">
            <span class="material-symbols-outlined text-error mt-1">warning</span>
            <div class="space-y-1 text-left">
                <h4 class="font-title-lg text-body-lg text-error font-bold">Informasi Keamanan</h4>
                <p class="text-on-surface-variant font-body-md text-body-md leading-relaxed">Pastikan Anda memberikan akses (*role*) yang tepat pada pengguna. Merubah *role* dapat berdampak langsung pada data dan hak akses sistem pengguna ini.</p>
            </div>
        </div>
    </div>
</div>
</form>
@endsection

@section('scripts')
<script>
    // Focus highlights icon
    document.querySelectorAll('#editProfileForm input').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.querySelector('.material-symbols-outlined')?.classList.add('text-primary');
        });
        input.addEventListener('blur', function() {
            this.parentElement.querySelector('.material-symbols-outlined')?.classList.remove('text-primary');
        });
    });

    const form = document.getElementById('editProfileForm');
    if (form) {
        form.addEventListener('submit', (e) => {
            const btn = form.querySelector('button[type="submit"]');
            
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">sync</span> Menyimpan...';
            btn.classList.add('opacity-80', 'cursor-not-allowed');
            // Do not disable button because it might prevent submission value or trigger bugs in some browsers
        });
    }

    const nameInput = document.getElementById('fullname');
    const roleSelect = document.getElementById('role-select');
    const previewName = document.getElementById('preview-name');
    const previewRole = document.getElementById('preview-role');

    if (nameInput && previewName) {
        nameInput.addEventListener('input', (e) => {
            previewName.textContent = e.target.value || "{{ $user->name }}";
        });
    }

    if (roleSelect && previewRole) {
        roleSelect.addEventListener('change', (e) => {
            const val = e.target.value;
            if (val === "SUPER_ADMIN") {
                previewRole.textContent = "Super Admin • SoundSphere HQ";
            } else if (val === "INVENTORY_MGR") {
                previewRole.textContent = "Inventory Manager • SoundSphere HQ";
            } else if (val === "STAFF_GUDANG") {
                previewRole.textContent = "Staff Gudang • SoundSphere HQ";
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
                    const placeholder = imagePreview.parentElement.querySelector('.text-outline');
                    if (placeholder) placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
</script>
@endsection
