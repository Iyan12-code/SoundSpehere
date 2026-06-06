@extends('layouts.app')

@section('title', 'Detail Pengguna - SoundSphere')

@section('content')
<!-- Breadcrumbs & Header Actions -->
<div class="flex flex-col md:flex-row md:items-center justify-between mb-xl gap-md">
    <nav class="flex items-center text-label-md font-label-md text-outline">
        <span>Master Data</span>
        <span class="material-symbols-outlined mx-xs text-[16px]">chevron_right</span>
        <span>Manajemen Pengguna</span>
        <span class="material-symbols-outlined mx-xs text-[16px]">chevron_right</span>
        <span class="text-primary font-bold">Detail Pengguna</span>
    </nav>
    <div class="flex items-center gap-sm">
        <a href="{{ route('master.users.index') }}" class="px-lg py-sm rounded-lg border border-outline-variant text-on-surface font-body-md hover:bg-surface-variant transition-all cursor-pointer">Kembali</a>
        <button type="button" onclick="toggleDeleteUserModal(true)" class="px-lg py-sm rounded-lg border border-error/50 text-error font-body-md hover:bg-error/10 transition-all cursor-pointer">Hapus Akun</button>
        <a href="{{ route('master.users.edit', $user->id) }}" class="px-lg py-sm rounded-lg bg-primary text-on-primary-fixed font-bold flex items-center gap-xs hover:shadow-[0_0_15px_rgba(173,198,255,0.3)] transition-all cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">edit</span>
            Edit Pengguna
        </a>
    </div>
</div>

<div class="grid grid-cols-12 gap-gutter">
    <!-- Left Column: Profile Card -->
    <div class="col-span-12 lg:col-span-4 space-y-gutter">
        <!-- Profile Section -->
        <div class="bg-surface-container rounded-xl p-xl border border-outline-variant/30 flex flex-col items-center text-center shadow-md">
            <div class="relative mb-lg w-32 h-32 rounded-full border-4 border-primary/20 shadow-xl overflow-hidden bg-surface-container-highest flex items-center justify-center">
                @if($user->profile_image)
                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $user->profile_image) }}">
                @else
                    <span class="material-symbols-outlined text-[48px] text-outline">person</span>
                @endif
                <div class="absolute bottom-2 right-2 w-6 h-6 {{ $user->status == 'Aktif' ? 'bg-green-500' : 'bg-outline' }} border-4 border-surface-container rounded-full {{ $user->status == 'Aktif' ? 'animate-pulse' : '' }}" title="Status: {{ $user->status ?? 'Aktif' }}"></div>
            </div>
            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">{{ $user->name }}</h2>
            <p class="text-primary font-title-lg mt-0.5">{{ str_replace('_', ' ', $user->role ?? 'USER') }}</p>
            <div class="mt-md px-md py-xs {{ $user->status == 'Aktif' ? 'bg-primary/10 text-primary' : 'bg-outline/10 text-outline' }} rounded-full text-label-md font-label-md font-bold">
                STATUS: {{ strtoupper($user->status ?? 'Aktif') }}
            </div>
            <div class="w-full mt-xl pt-xl border-t border-outline-variant/30 space-y-md">
                <div class="flex items-center gap-md text-left">
                    <span class="material-symbols-outlined text-outline">mail</span>
                    <div>
                        <p class="text-label-md text-outline">Email Address</p>
                        <p class="text-body-md text-on-surface font-mono-sm">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-md text-left">
                    <span class="material-symbols-outlined text-outline">phone</span>
                    <div>
                        <p class="text-label-md text-outline">Phone Number</p>
                        <p class="text-body-md text-on-surface font-mono-sm">{{ $user->phone ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Details & Activity -->
    <div class="col-span-12 lg:col-span-8 space-y-gutter">
        <!-- Permissions / Access Levels -->
        <div class="bg-surface-container rounded-xl p-xl border border-outline-variant/30 shadow-md">
            <div class="flex items-center justify-between mb-lg">
                <h3 class="font-title-lg text-on-surface font-bold">Hak Akses &amp; Izin</h3>
                <span class="material-symbols-outlined text-primary cursor-pointer hover:rotate-180 transition-transform duration-500">verified_user</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div class="p-md rounded-lg bg-surface-container-high border border-outline-variant/20 flex items-start gap-md">
                    <div class="p-xs bg-primary/20 rounded text-primary">
                        <span class="material-symbols-outlined text-[20px]">inventory</span>
                    </div>
                    <div>
                        <p class="font-body-md font-bold text-on-surface">Manajemen Stok</p>
                        <p class="text-label-md text-outline mt-0.5 leading-relaxed">Tambah, Edit, dan Hapus data inventaris alat musik.</p>
                    </div>
                </div>
                <div class="p-md rounded-lg bg-surface-container-high border border-outline-variant/20 flex items-start gap-md">
                    <div class="p-xs bg-primary/20 rounded text-primary">
                        <span class="material-symbols-outlined text-[20px]">assessment</span>
                    </div>
                    <div>
                        <p class="font-body-md font-bold text-on-surface">Laporan Inventaris</p>
                        <p class="text-label-md text-outline mt-0.5 leading-relaxed">Melihat dan mengekspor laporan bulanan persediaan.</p>
                    </div>
                </div>
                <div class="p-md rounded-lg bg-surface-container-high border border-outline-variant/20 flex items-start gap-md opacity-50">
                    <div class="p-xs bg-outline-variant/20 rounded text-outline">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                    </div>
                    <div>
                        <p class="font-body-md font-bold text-on-surface">Manajemen Keuangan</p>
                        <p class="text-label-md text-outline mt-0.5 leading-relaxed">Akses terbatas - Tidak memiliki izin untuk modul ini.</p>
                    </div>
                </div>
                <div class="p-md rounded-lg bg-surface-container-high border border-outline-variant/20 flex items-start gap-md">
                    <div class="p-xs bg-primary/20 rounded text-primary">
                        <span class="material-symbols-outlined text-[20px]">local_shipping</span>
                    </div>
                    <div>
                        <p class="font-body-md font-bold text-on-surface">Vendor &amp; Logistik</p>
                        <p class="text-label-md text-outline mt-0.5 leading-relaxed">Mengatur hubungan vendor dan penerimaan barang baru.</p>
                    </div>
                </div>
            </div>
        </div>

         <!-- Account Info -->
        <div class="bg-surface-container rounded-xl p-xl border border-outline-variant/30 shadow-md">
            <h3 class="font-title-lg text-on-surface mb-lg font-bold">Informasi Akun</h3>
            <div class="space-y-lg">
                <div>
                    <p class="text-label-md text-outline mb-xs">Tanggal Bergabung</p>
                    <p class="text-body-md font-medium text-on-surface">{{ $user->created_at ? $user->created_at->isoFormat('D MMMM YYYY') : '-' }}</p>
                </div>
                <div>
                    <p class="text-label-md text-outline mb-xs">Login Terakhir</p>
                    <p class="text-body-md font-medium text-on-surface">{{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->translatedFormat('l, d M Y H:i') : 'Belum pernah login' }}</p>
                </div>
                <div>
                    <p class="text-label-md text-outline mb-xs">Alamat IP Terakhir</p>
                    <code class="text-mono-sm font-mono-sm bg-surface-container-highest px-sm py-xs rounded text-primary">{{ $user->last_login_ip ?? '-' }}</code>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Delete User Confirmation -->
<div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-md" id="deleteUserModal">
    <div class="bg-surface-container-low border border-outline-variant rounded-2xl w-full max-w-[440px] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300 relative" style="background-color: #222E40;">
        <div class="absolute right-4 top-4">
            <button class="p-xs text-on-surface-variant hover:text-white transition-colors cursor-pointer" onclick="toggleDeleteUserModal(false)">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        
        <div class="p-8 pb-6 flex flex-col items-center text-center">
            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-6" style="background-color: #4A2D33;">
                <span class="material-symbols-outlined text-[32px]" style="color: #FF9B9B;">warning</span>
            </div>
            
            <h3 class="font-headline-sm text-headline-sm text-white mb-2 font-bold">Hapus Pengguna?</h3>
            <p class="font-body-md text-body-md text-[#A8B3CF] mb-8 leading-relaxed">
                Apakah Anda yakin ingin menghapus akun pengguna <span class="font-bold text-white">{{ $user->name }}</span>? Tindakan ini tidak dapat dibatalkan dan semua data terkait akan hilang.
            </p>
            
            <div class="flex gap-3 w-full">
                <button class="flex-1 py-3 px-4 rounded-xl font-label-lg text-label-lg border border-outline-variant hover:bg-white/5 transition-colors cursor-pointer" style="color: #E2E2E2;" onclick="toggleDeleteUserModal(false)">
                    Batal
                </button>
                <form id="delete-user-form" action="{{ route('master.users.destroy', $user->id) }}" method="POST" class="flex-1 contents">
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
    function toggleDeleteUserModal(show) {
        const modal = document.getElementById('deleteUserModal');
        if (show) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            toggleDeleteUserModal(false);
        }
    });
</script>
@endsection
