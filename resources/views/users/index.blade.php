@extends('layouts.app')
@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'SoundSphere - Manajemen Pengguna')

@section('content')
<!-- Header & Action Row -->
<div class="flex justify-between items-end mb-xl">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">Manajemen Pengguna</h2>
        <p class="text-on-surface-variant">Kelola akses dan perizinan personil SoundSphere</p>
    </div>
    <a href="{{ route('master.users.create') }}" class="bg-primary text-on-primary px-lg py-sm rounded-lg font-label-md text-label-md flex items-center gap-sm hover:opacity-90 active:scale-95 transition-all shadow-lg shadow-primary/20 cursor-pointer">
        <span class="material-symbols-outlined">add</span>
        TAMBAH PENGGUNA
    </a>
</div>

<!-- Unified Table Content -->
<div class="bg-surface-container-low border border-outline-variant rounded-xl overflow-hidden shadow-2xl">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-surface-container border-b border-outline-variant">
                <th class="px-xl py-md font-label-md text-label-md text-on-surface-variant">PROFIL</th>
                <th class="px-xl py-md font-label-md text-label-md text-on-surface-variant">NAMA LENGKAP</th>
                <th class="px-xl py-md font-label-md text-label-md text-on-surface-variant">ROLE / JABATAN</th>
                <th class="px-xl py-md font-label-md text-label-md text-on-surface-variant">EMAIL</th>
                <th class="px-xl py-md font-label-md text-label-md text-on-surface-variant">STATUS</th>
                <th class="px-xl py-md font-label-md text-label-md text-on-surface-variant text-right">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/30 text-on-surface">
            @forelse($users as $user)
            <tr class="hover:bg-surface-container-highest/30 transition-all group">
                <td class="px-xl py-md">
                    <div class="w-10 h-10 rounded-lg overflow-hidden border border-outline-variant flex items-center justify-center bg-surface-container-highest">
                        @if($user->profile_image)
                            <img alt="{{ $user->name }}" class="w-full h-full object-cover" src="{{ Storage::url($user->profile_image) }}">
                        @else
                            <span class="material-symbols-outlined text-outline">person</span>
                        @endif
                    </div>
                </td>
                <td class="px-xl py-md font-bold text-on-surface">
                    <a href="{{ route('master.users.show', $user->id) }}" class="hover:text-primary">{{ $user->name }}</a>
                </td>
                <td class="px-xl py-md">
                    <span class="px-sm py-xs bg-surface-container-highest text-on-surface-variant rounded font-mono-sm text-mono-sm">{{ $user->role ?? 'USER' }}</span>
                </td>
                <td class="px-xl py-md text-on-surface-variant font-mono-sm">{{ $user->email }}</td>
                <td class="px-xl py-md">
                    <div class="flex items-center gap-xs {{ $user->status == 'Aktif' ? 'text-tertiary' : 'text-outline' }}">
                        <span class="w-2 h-2 rounded-full {{ $user->status == 'Aktif' ? 'bg-tertiary' : 'bg-outline' }}"></span>
                        <span class="font-label-md text-label-md">{{ $user->status ?? 'Aktif' }}</span>
                    </div>
                </td>
                <td class="px-xl py-md text-right">
                    <div class="flex justify-end gap-sm opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('master.users.edit', $user->id) }}" class="p-xs text-on-surface-variant hover:text-primary" title="Edit"><span class="material-symbols-outlined text-[20px]">edit</span></a>
                        <button onclick="confirmDeleteUser('{{ $user->id }}', '{{ addslashes($user->name) }}')" class="p-xs text-on-surface-variant hover:text-error cursor-pointer" title="Delete"><span class="material-symbols-outlined text-[20px]">delete</span></button>
                        <a href="{{ route('master.users.show', $user->id) }}" class="p-xs text-on-surface-variant hover:text-primary" title="View"><span class="material-symbols-outlined text-[20px]">visibility</span></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-xl py-xl text-center text-on-surface-variant">Belum ada pengguna.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="flex justify-between items-center mt-lg text-on-surface-variant">
    <p class="font-label-md text-label-md">Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} entries</p>
    <div class="flex gap-xs">
        @if ($users->onFirstPage())
            <button disabled class="p-sm rounded-lg opacity-50 cursor-not-allowed text-outline"><span class="material-symbols-outlined text-[20px]">chevron_left</span></button>
        @else
            <a href="{{ $users->previousPageUrl() }}" class="p-sm hover:bg-surface-container rounded-lg cursor-pointer flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">chevron_left</span></a>
        @endif

        @foreach ($users->getUrlRange(max(1, $users->currentPage() - 1), min($users->lastPage(), $users->currentPage() + 1)) as $page => $url)
            @if ($page == $users->currentPage())
                <button class="w-8 h-8 bg-primary text-on-primary rounded-lg font-bold flex items-center justify-center">{{ $page }}</button>
            @else
                <a href="{{ $url }}" class="w-8 h-8 hover:bg-surface-container rounded-lg cursor-pointer flex items-center justify-center">{{ $page }}</a>
            @endif
        @endforeach

        @if ($users->hasMorePages())
            <a href="{{ $users->nextPageUrl() }}" class="p-sm hover:bg-surface-container rounded-lg cursor-pointer flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">chevron_right</span></a>
        @else
            <button disabled class="p-sm rounded-lg opacity-50 cursor-not-allowed text-outline"><span class="material-symbols-outlined text-[20px]">chevron_right</span></button>
        @endif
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
                Apakah Anda yakin ingin menghapus akun pengguna <span id="delete-user-name" class="font-bold text-white"></span>? Tindakan ini tidak dapat dibatalkan dan semua data terkait akan hilang.
            </p>
            
            <div class="flex gap-3 w-full">
                <button class="flex-1 py-3 px-4 rounded-xl font-label-lg text-label-lg border border-outline-variant hover:bg-white/5 transition-colors cursor-pointer" style="color: #E2E2E2;" onclick="toggleDeleteUserModal(false)">
                    Batal
                </button>
                <form id="delete-user-form" action="" method="POST" class="flex-1 contents">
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
    function toggleUserModal(show) {
        const modal = document.getElementById('userModal');
        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }
    }

    function toggleDeleteUserModal(show) {
        const modal = document.getElementById('deleteUserModal');
        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }
    }

    function confirmDeleteUser(id, name) {
        document.getElementById('delete-user-name').textContent = name;
        document.getElementById('delete-user-form').action = "{{ route('master.users.index') }}/" + id;
        toggleDeleteUserModal(true);
    }

    // Escape key closes modals
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            toggleUserModal(false);
            toggleDeleteUserModal(false);
        }
    });
</script>
@endsection
