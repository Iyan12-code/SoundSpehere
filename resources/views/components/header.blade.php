<header class="fixed top-0 right-0 w-[calc(100%-280px)] h-16 bg-surface border-b border-outline-variant flex justify-end items-center px-xl z-40">
    <div class="flex gap-lg ml-xl">
        <div class="flex items-center ">
            <!-- Notifications Dropdown -->
            <div class="relative" id="notifications-dropdown-container">
                <button id="notifications-btn" class="relative p-3 text-on-surface-variant hover:text-primary transition-colors cursor-pointer rounded-full hover:bg-surface-container-high focus:outline-none" aria-label="Notifikasi">
                    <span class="material-symbols-outlined text-2xl">notifications</span>
                    @if(isset($notifications) && $notifications->count() > 0)
                        <span class="absolute top-0 right-0 w-3 h-3 bg-error rounded-full animate-pulse"></span>
                    @endif
                </button>
                <!-- Dropdown Menu -->
                <div id="notifications-menu" class="hidden absolute right-0 mt-2 flex-col opacity-0 scale-95 bg-surface-container-low border border-outline-variant rounded-sm shadow-xl overflow-hidden transition ease-out duration-200 transform min-w-[260px] py-2" style="display: none;">
                    <div class="p-md border-b border-outline-variant bg-surface-container flex justify-between items-center">
                        <span class="font-bold text-on-surface">Notifikasi</span>
                    @if(isset($notifications) && $notifications->count() > 0)
                        <span class="text-xs bg-primary-container text-on-primary-container px-2 py-1 rounded-full">{{ $notifications->count() }} Baru</span>
                    @endif
                    </div>
                    <div class="max-h-[300px] overflow-y-auto flex flex-col space-y-1">
                        @if(isset($notifications) && $notifications->isNotEmpty())
                            @foreach($notifications as $notif)
                                <a href="{{ $notif->url ?? '#' }}" class="p-2 border-b border-outline-variant hover:bg-surface-container-highest transition-colors flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full {{ $notif->iconBackground ?? 'bg-primary-container/30' }} text-primary flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-sm">{{ $notif->icon ?? 'notifications' }}</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-on-surface">{{ $notif->title ?? 'Notifikasi' }}</p>
                                        <p class="text-xs text-on-surface-variant mt-1">{{ $notif->message ?? '' }}</p>
                                        <p class="text-[10px] text-outline mt-1">{{ $notif->time ?? '' }}</p>
                                    </div>
                                </a>
                            @endforeach
                        @else
                            <p class="p-2 text-center text-on-surface-variant">Tidak ada notifikasi</p>
                        @endif
                    </div>
                    <a href="#" class="p-sm text-center text-primary text-sm font-bold border-t border-outline-variant bg-surface-container hover:bg-surface-container-high transition-colors">
                        Lihat Semua Notifikasi
                    </a>
                </div>
            </div>

            <!-- Help Dropdown -->
            <div class="relative" id="help-dropdown-container">
                <button id="help-btn" class="p-sm text-on-surface-variant hover:text-primary transition-colors cursor-pointer rounded-full hover:bg-surface-container-high">
                    <span class="material-symbols-outlined">help</span>
                </button>
                <!-- Dropdown Menu -->
                <div id="help-menu" class="absolute right-0 mt-2 w-56 bg-surface-container-low border border-outline-variant rounded-xl shadow-xl hidden flex-col overflow-hidden z-50 py-2">
                    <a href="#" class="px-4 py-3 hover:bg-surface-container-highest transition-colors flex items-center gap-3 text-on-surface text-sm">
                        <span class="material-symbols-outlined text-lg text-primary">menu_book</span>
                        Panduan Penggunaan
                    </a>
                    <a href="#" class="px-4 py-3 hover:bg-surface-container-highest transition-colors flex items-center gap-3 text-on-surface text-sm">
                        <span class="material-symbols-outlined text-lg text-tertiary">support_agent</span>
                        Hubungi Support
                    </a>
                    <div class="h-px bg-outline-variant my-1"></div>
                    <a href="#" class="px-4 py-3 hover:bg-surface-container-highest transition-colors flex items-center gap-3 text-on-surface text-sm">
                        <span class="material-symbols-outlined text-lg text-on-surface-variant">info</span>
                        Tentang Sistem
                    </a>
                </div>
            </div>
        </div>
        
        <div class="flex items-center gap-md pl-lg border-l border-outline-variant">
            <div class="text-right hidden xl:block">
                <p class="font-label-md text-label-md text-on-surface">Admin Utama</p>
                <p class="font-mono-sm text-mono-sm text-primary">ID: SS-9921</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center overflow-hidden border-2 border-primary">
                <img alt="User Profile" class="w-full h-full object-cover" 
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuBh7VpN4EAi6ZR8xQ4CwIa008_8jSCBDmdZEjBNChqJy8LQM0yNT-ACxXvU_4R1v2M2SWX--4aFgcrRCBuuMgxz_TDoQn5PbW88pPYrPhJL0RhnN3VUV68DVh-WcRNZR6zn21IbQMj0VPjZlH-jtpe6TmCorKpi_ew-CKmTqBPixO8XH6hQYOPahmI8tbL6XIEk7FuT6GMISkvDMQ_dJo-kDacGGcGi_OOQy_W-Tj5gT0NT2mABrxXsO3rnx2lR2zkMIwNEnJ4otGE">
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notifBtn = document.getElementById('notifications-btn');
        const notifMenu = document.getElementById('notifications-menu');
        
        const helpBtn = document.getElementById('help-btn');
        const helpMenu = document.getElementById('help-menu');
        
        function toggleMenu(menu) {
            if (menu.classList.contains('hidden')) {
                // Hide all menus first
                notifMenu.classList.add('hidden');
                notifMenu.classList.remove('flex');
                helpMenu.classList.add('hidden');
                helpMenu.classList.remove('flex');
                // Show the clicked menu
                menu.classList.remove('hidden');
                menu.classList.add('flex');
            } else {
                menu.classList.add('hidden');
                menu.classList.remove('flex');
            }
        }

        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            // Show menu with animation
            notifMenu.classList.remove('hidden', 'opacity-0', 'scale-95');
            notifMenu.style.display = 'flex';
            // Force reflow for transition
            void notifMenu.offsetWidth;
            notifMenu.classList.add('opacity-100', 'scale-100');
        });

        // Close notification menu when clicking a link
        notifMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                notifMenu.classList.remove('opacity-100', 'scale-100');
                notifMenu.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    notifMenu.classList.add('hidden');
                    notifMenu.style.display = 'none';
                }, 200);
            });
        });

        helpBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleMenu(helpMenu);
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!notifMenu.contains(e.target) && !notifBtn.contains(e.target)) {
                // Hide with animation
                notifMenu.classList.remove('opacity-100', 'scale-100');
                notifMenu.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    notifMenu.classList.add('hidden');
                    notifMenu.style.display = 'none';
                }, 200);
            }
            if (!helpMenu.contains(e.target) && !helpBtn.contains(e.target)) {
                helpMenu.classList.add('hidden');
                helpMenu.classList.remove('flex');
            }
        });
    });
</script>
