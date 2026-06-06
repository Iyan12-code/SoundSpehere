<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoundSphere | Secure Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=JetBrains+Mono&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-background min-h-screen flex items-center justify-center relative overflow-hidden">
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-primary/10 blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-tertiary/10 blur-[120px]"></div>
    </div>
    
    <!-- Form Login -->
    <main class="relative z-10 w-full max-w-[440px] px-md">
        <div class="text-center mb-md">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-surface-container-high mb-sm border border-outline-variant shadow-lg">
                <span class="material-symbols-outlined text-primary text-[28px]" style="font-variation-settings: 'FILL' 1;">piano</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface mb-xs tracking-tight">SoundSphere</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">Inventory Management System</p>
        </div>
        
        <!-- Login Card -->
        <div class="glass-panel p-md sm:p-lg rounded-xl shadow-2xl">
            <!-- popup pemberitahuan ketika salah password -->
            @if($errors->any())
            <div class="mb-lg p-md bg-error/10 border border-error/30 rounded-lg flex items-center gap-md">
                <span class="material-symbols-outlined text-error">error</span>
                <p class="font-body-md text-error font-bold">{{ $errors->first() }}</p>
            </div>
            @endif
            <form class="space-y-md" action="{{ route('login.post') }}" method="POST">
                @csrf
                <!-- Email -->
                <div class="space-y-1">
                    <label class="font-label-md text-label-md text-on-surface-variant block ml-1 uppercase" for="email">Work Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">mail</span>
                        </div>
                        <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg py-2.5 pl-11 pr-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary transition-all placeholder:text-outline/50 outline-none" id="email" name="email" placeholder="name@company.com" required="" type="email" value="{{ old('email') }}">
                    </div>
                </div>
                <!-- Password -->
                <div class="space-y-1">
                    <label class="font-label-md text-label-md text-on-surface-variant block ml-1 uppercase" for="password">Secure Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">lock</span>
                        </div>
                        <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg py-2.5 pl-11 pr-md text-on-surface font-body-md focus:ring-1 focus:ring-primary focus:border-primary transition-all placeholder:text-outline/50 outline-none" id="password" name="password" placeholder="••••••••" required="" type="password">
                    </div>
                </div>
                <!-- Submit Button -->
                <button class="w-full bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2.5 px-md rounded-lg flex items-center justify-center gap-sm transition-all active:scale-[0.98] shadow-lg shadow-primary/20 cursor-pointer" type="submit">
                    <span>Sign In</span>
                    <span class="material-symbols-outlined text-[18px]">login</span>
                </button>
            </form>
            <!-- Secondary Actions -->
            <div class="mt-lg pt-md border-t border-outline-variant/30 text-center">
                <p class="font-body-md text-[11px] text-on-surface-variant">
                    Internal Access Only. 
                    <a class="text-secondary font-semibold hover:underline" href="#">Request Support</a>
                </p>
            </div>
        </div>
        
    </main>
</body>
</html>
