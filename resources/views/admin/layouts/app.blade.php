@props([
    'title' => 'Admin Panel — ROBOTIC INDIA',
    'heading' => 'Dashboard',
    'breadcrumbs' => [],
])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset(config('robotic.brand.favicon')) }}">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F8FA] text-[#252B35] antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-[#031C3D]/60 backdrop-blur-xs lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-[#031C3D] text-slate-200 border-r border-[#D6A529]/25 flex flex-col transition-transform duration-200"
        >
            <div class="h-16 px-5 border-b border-white/10 flex items-center justify-between">
                <x-frontend::brand-logo variant="dark" size="sm" :linked="false" />
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white cursor-pointer" aria-label="Close sidebar">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm" aria-label="Admin Navigation">
                @php $user = auth()->user(); @endphp

                @if ($user->hasPermission('dashboard.view'))
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="gauge" class="w-4 h-4 shrink-0"></i>
                        <span>Dashboard</span>
                    </a>
                @endif

                @if ($user->hasPermission('products.manage'))
                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="wind" class="w-4 h-4 shrink-0"></i>
                        <span>Products</span>
                    </a>
                @endif

                @if ($user->hasPermission('categories.manage'))
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="layers" class="w-4 h-4 shrink-0"></i>
                        <span>Categories</span>
                    </a>
                @endif

                @if ($user->hasPermission('enquiries.manage') || $user->hasPermission('dealer_crm.manage'))
                    <a href="{{ route('admin.enquiries.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.enquiries.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="handshake" class="w-4 h-4 shrink-0"></i>
                        <span>Enquiry CRM</span>
                    </a>
                @endif

                @if ($user->hasPermission('homepage.manage') || $user->hasPermission('settings.manage'))
                    <a href="{{ route('admin.cms.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.cms.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 shrink-0"></i>
                        <span>Homepage &amp; CMS</span>
                    </a>
                @endif

                @if ($user->hasPermission('seo.manage'))
                    <a href="{{ route('admin.seo.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.seo.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i>
                        <span>SEO Management</span>
                    </a>
                @endif

                @if ($user->hasPermission('settings.manage'))
                    <a href="{{ route('admin.email-settings.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.email-settings.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="send" class="w-4 h-4 shrink-0"></i>
                        <span>Email Settings</span>
                    </a>
                @endif

                @if ($user->hasPermission('media.manage'))
                    <a href="{{ route('admin.media.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.media.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="sparkles" class="w-4 h-4 shrink-0"></i>
                        <span>Media Library</span>
                    </a>
                @endif

                @if ($user->hasPermission('testimonials.manage'))
                    <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.testimonials.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="message-square-quote" class="w-4 h-4 shrink-0"></i>
                        <span>Testimonials</span>
                    </a>
                @endif

                @if ($user->hasPermission('enquiries.manage') || $user->hasPermission('settings.manage'))
                    <a href="{{ route('admin.newsletter.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.newsletter.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="mail" class="w-4 h-4 shrink-0"></i>
                        <span>Newsletter</span>
                    </a>
                @endif

                @if ($user->hasPermission('users.manage'))
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
                        <span>Users &amp; Roles</span>
                    </a>
                @endif

                @if ($user->hasPermission('activity_logs.view'))
                    <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center gap-3 rounded-[4px] px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.activity-logs.*') ? 'bg-[#062B59] text-[#F1D477] border-l-2 border-[#D6A529]' : 'hover:bg-white/5 text-slate-300' }}">
                        <i data-lucide="file-badge" class="w-4 h-4 shrink-0"></i>
                        <span>Activity Logs</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10 text-xs space-y-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between rounded-[4px] bg-white/5 hover:bg-white/10 px-3 py-2 text-slate-200 transition-colors">
                    <span>View Public Site</span>
                    <i data-lucide="external-link" class="w-3.5 h-3.5 text-[#D6A529]"></i>
                </a>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-[4px] border border-slate-200 text-[#062B59] cursor-pointer" aria-label="Open menu">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-bold text-[#111318] truncate">{{ $heading }}</h1>
                        @if (!empty($breadcrumbs))
                            <nav class="hidden sm:flex items-center gap-1.5 text-xs text-slate-500">
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#062B59]">Admin</a>
                                @foreach ($breadcrumbs as $crumb)
                                    <span>/</span>
                                    @if (!empty($crumb['url']))
                                        <a href="{{ $crumb['url'] }}" class="hover:text-[#062B59]">{{ $crumb['label'] }}</a>
                                    @else
                                        <span class="text-[#062B59] font-medium">{{ $crumb['label'] }}</span>
                                    @endif
                                @endforeach
                            </nav>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-xs font-bold text-[#111318]">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-500">{{ auth()->user()->roles->pluck('name')->join(', ') }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-[4px] border border-slate-200 hover:border-[#062B59] px-3 py-1.5 text-xs font-semibold text-[#062B59] transition-colors cursor-pointer">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span class="hidden sm:inline">Sign Out</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
                @if (session('success'))
                    <div class="rounded-[4px] bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-[4px] bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-[4px] bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
