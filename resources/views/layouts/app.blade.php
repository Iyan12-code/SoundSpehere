<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SoundSphere - Inventory System')</title>

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Vite Styles and Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen">

    <!-- Sidebar component -->
    <x-sidebar />

    <!-- Main Content Area -->
    <div class="ml-[280px] min-h-screen flex flex-col">
        <!-- Header component -->
        <x-header />

        <!-- Page Content -->
        <main class="mt-16 p-xl flex-grow overflow-y-auto">
            <div class="max-w-[1440px] mx-auto">
                @if(session('success'))
                    <div class="mb-lg p-md rounded-xl bg-primary-container/20 border border-primary/50 text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined">check_circle</span>
                        <p class="font-bold">{{ session('success') }}</p>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-lg p-md rounded-xl bg-error-container/20 border border-error/50 text-error flex items-center gap-2">
                        <span class="material-symbols-outlined">error</span>
                        <p class="font-bold">{{ session('error') }}</p>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-lg p-md rounded-xl bg-error-container/20 border border-error/50 text-error">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="material-symbols-outlined">warning</span>
                            <p class="font-bold">Terdapat kesalahan pada input Anda:</p>
                        </div>
                        <ul class="list-disc list-inside ml-6">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Search bar focus effect
        const searchInput = document.querySelector('header input[type="text"]');
        if (searchInput) {
            const searchContainer = searchInput.parentElement;
            searchInput.addEventListener('focus', () => {
                searchContainer.classList.add('border-primary', 'scale-[1.01]');
                searchContainer.classList.remove('border-outline-variant/30');
            });
            searchInput.addEventListener('blur', () => {
                searchContainer.classList.remove('border-primary', 'scale-[1.01]');
                searchContainer.classList.add('border-outline-variant/30');
            });
        }

        // mengaktifkan interaksi untuk burron Active 
        document.querySelectorAll('.active\\:scale-\\[0\\.98\\]').forEach(button => {
            button.addEventListener('mousedown', () => {
                button.style.transform = 'scale(0.96)';
            });
            button.addEventListener('mouseup', () => {
                button.style.transform = 'scale(1)';
            });
            button.addEventListener('mouseleave', () => {
                button.style.transform = 'scale(1)';
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
