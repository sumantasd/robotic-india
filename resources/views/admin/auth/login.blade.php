<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset(config('robotic.brand.favicon')) }}">
    <title>Admin Login — ROBOTIC INDIA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#031C3D] text-[#252B35] antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <div class="bg-[#062B59] px-8 py-7 text-white border-b border-[#D6A529]/30">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold tracking-[0.2em] uppercase text-[#F1D477]">Corporate Portal</p>
                    <h1 class="mt-1 text-xl font-bold tracking-tight">Admin Sign In</h1>
                </div>
                <x-frontend::brand-logo variant="dark" size="sm" :linked="false" />
            </div>
            <p class="mt-2 text-sm text-slate-200">Sign in to access the ROBOTIC INDIA administration console.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.store') }}" class="p-8 space-y-5">
            @csrf

            @if ($errors->any())
                <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="email" class="block text-sm font-medium text-[#111318] mb-1.5">Email Address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20"
                    placeholder="admin@roboticindia29.com"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-[#111318] mb-1.5">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-[#111318] focus:border-[#0757A6] focus:outline-none focus:ring-2 focus:ring-[#0757A6]/20"
                    placeholder="••••••••"
                >
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#062B59] focus:ring-[#0757A6]">
                    <span>Remember this device</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#062B59] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#0757A6] transition-colors cursor-pointer"
            >
                <i data-lucide="log-in" class="w-4 h-4"></i>
                <span>Sign In to Admin Panel</span>
            </button>
        </form>
    </div>
</body>
</html>
