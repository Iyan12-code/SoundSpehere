<aside class="fixed left-0 top-0 h-full w-[280px] bg-surface-container-low border-r border-outline-variant flex flex-col py-lg px-md z-50">
    <div class="mb-xl px-sm">
        <h1 class="font-headline-lg text-headline-lg font-bold text-primary">SoundSphere</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-unit">Inventory Management</p>
    </div>
    
    <nav class="flex-grow space-y-unit overflow-y-auto hide-scrollbar">
        <!-- Dashboard Link -->
        <a class="flex items-center gap-md p-md rounded-lg transition-all {{ request()->routeIs('dashboard') ? 'bg-surface-container-highest text-primary font-bold scale-[0.98]' : 'text-on-surface-variant hover:bg-surface-container-highest' }} group" 
           href="{{ route('dashboard') }}">
            <span class="material-symbols-outlined {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-on-surface-variant group-hover:scale-110' }} transition-transform">dashboard</span>
            <span class="font-label-md text-label-md">Dashboard</span>
        </a>

        <!-- Persediaan Alat Musik Link -->
        <a class="flex items-center gap-md p-md rounded-lg transition-all {{ request()->routeIs('inventory.index') ? 'bg-surface-container-highest text-primary font-bold scale-[0.98]' : 'text-on-surface-variant hover:bg-surface-container-highest' }} group" 
           href="{{ route('inventory.index') }}">
            <span class="material-symbols-outlined {{ request()->routeIs('inventory.index') ? 'text-primary' : 'text-on-surface-variant group-hover:scale-110' }} transition-transform">inventory_2</span>
            <span class="font-label-md text-label-md">Persediaan Alat Musik</span>
        </a>

        <!-- Master Data Collapsible section -->
        @php
            $isMasterActive = request()->is('master*');
        @endphp
        <div class="space-y-unit" x-data="{ open: {{ $isMasterActive ? 'true' : 'false' }} }">
            <button @click="open = !open" 
                    class="w-full flex items-center justify-between p-md rounded-lg transition-all group"
                    :class="open || {{ $isMasterActive ? 'true' : 'false' }} ? 'bg-[#1A2333] text-[#ADC6FF] font-bold' : 'text-on-surface-variant hover:bg-surface-container-highest'">
                <div class="flex items-center gap-md">
                    <span class="material-symbols-outlined" :class="open || {{ $isMasterActive ? 'true' : 'false' }} ? 'text-[#ADC6FF]' : 'text-on-surface-variant group-hover:scale-110' ">database</span>
                    <span class="font-label-md text-label-md" :class="open || {{ $isMasterActive ? 'true' : 'false' }} ? 'text-white' : ''">Master Data</span>
                </div>
                <span class="material-symbols-outlined chevron-icon transition-transform duration-200" :class="{ 'rotate-180': open }">expand_more</span>
            </button>
            
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 transform -translate-y-2"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="pl-[44px] space-y-unit mt-unit"
                 style="{{ $isMasterActive ? '' : 'display: none;' }}">
                
                <a class="block p-sm rounded-lg transition-colors {{ request()->routeIs('master.categories*') ? 'text-primary font-bold bg-[#1A2333] border-l-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}" 
                   href="{{ route('master.categories.index') }}">
                    <span class="font-label-md text-label-md">Kategori Alat Musik</span>
                </a>

                <a class="block p-sm rounded-lg transition-colors {{ request()->routeIs('master.instruments*') ? 'text-primary font-bold bg-[#1A2333] border-l-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}" 
                   href="{{ route('master.instruments.index') }}">
                    <span class="font-label-md text-label-md">Daftar Alat Musik</span>
                </a>
                
                <a class="block p-sm rounded-lg transition-colors {{ request()->routeIs('master.users*') ? 'text-primary font-bold bg-[#1A2333] border-l-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}" 
                   href="{{ route('master.users.index') }}">
                    <span class="font-label-md text-label-md">Manajemen Pengguna</span>
                </a>
            </div>
        </div>

        <!-- Laporan Link -->
        <a class="flex items-center gap-md p-md rounded-lg transition-all {{ request()->routeIs('reports') ? 'bg-surface-container-highest text-primary font-bold scale-[0.98]' : 'text-on-surface-variant hover:bg-surface-container-highest' }} group" 
           href="{{ route('reports') }}">
            <span class="material-symbols-outlined {{ request()->routeIs('reports') ? 'text-primary' : 'text-on-surface-variant group-hover:scale-110' }} transition-transform">assessment</span>
            <span class="font-label-md text-label-md">Laporan</span>
        </a>
    </nav>
    
    <div class="mt-auto border-t border-outline-variant pt-lg space-y-unit">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
        <a class="flex items-center gap-md p-md rounded-lg text-error hover:bg-error-container/10 transition-colors cursor-pointer" onclick="if(confirm('Apakah Anda yakin ingin keluar dari sistem?')) { document.getElementById('logout-form').submit(); }">
            <span class="material-symbols-outlined">logout</span>
            <span class="font-label-md text-label-md">Logout</span>
        </a>
    </div>
</aside>

<!-- AlpineJS script for sidebar toggle (if not loaded globally) -->
<script>
    if (typeof Alpine === 'undefined') {
        // Fallback simple toggle logic in case AlpineJS is not loaded
        document.addEventListener('DOMContentLoaded', () => {
            const masterBtn = document.querySelector('[x-data] button');
            const masterDropdown = document.querySelector('[x-data] div[x-show]');
            const chevron = masterBtn ? masterBtn.querySelector('.chevron-icon') : null;
            if (masterBtn && masterDropdown) {
                masterBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const isHidden = masterDropdown.style.display === 'none';
                    masterDropdown.style.display = isHidden ? 'block' : 'none';
                    
                    if (isHidden) {
                        masterBtn.classList.add('bg-[#1A2333]', 'text-[#ADC6FF]', 'font-bold');
                        masterBtn.classList.remove('text-on-surface-variant');
                        const textSpan = masterBtn.querySelector('.font-label-md');
                        if(textSpan) textSpan.classList.add('text-white');
                        const iconSpan = masterBtn.querySelector('.material-symbols-outlined:not(.chevron-icon)');
                        if(iconSpan) iconSpan.classList.add('text-[#ADC6FF]');
                    } else {
                        masterBtn.classList.remove('bg-[#1A2333]', 'text-[#ADC6FF]', 'font-bold');
                        masterBtn.classList.add('text-on-surface-variant');
                        const textSpan = masterBtn.querySelector('.font-label-md');
                        if(textSpan) textSpan.classList.remove('text-white');
                        const iconSpan = masterBtn.querySelector('.material-symbols-outlined:not(.chevron-icon)');
                        if(iconSpan) iconSpan.classList.remove('text-[#ADC6FF]');
                    }

                    if (chevron) {
                        chevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
                    }
                });
            }
        });
    }
</script>
