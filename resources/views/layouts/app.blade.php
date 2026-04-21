<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'NEXUS ITSM' }} — NEXUS ITSM</title>
    <meta name="description" content="Enterprise IT Service Management Platform">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
</head>
<body x-data="{
    sidebarOpen: true,
    sidebarCollapsed: window.innerWidth < 1024,
    notifications: [],
    addNotification(type, message) {
        const id = Date.now();
        this.notifications.push({ id, type, message });
        setTimeout(() => this.removeNotification(id), 5000);
    },
    removeNotification(id) {
        this.notifications = this.notifications.filter(n => n.id !== id);
    }
}" class="min-h-screen bg-sn-bg-secondary">

    {{-- ═══ TOAST NOTIFICATIONS ═══ --}}
    <div class="fixed top-4 right-4 z-[9999] flex flex-col gap-2">
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-4"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 translate-x-4"
             class="sn-toast sn-toast-success">
            <svg class="w-5 h-5 text-sn-success flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div class="flex-1">
                <p class="text-sm font-semibold text-sn-success">Success</p>
                <p class="text-sm text-sn-text-primary">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
            </button>
        </div>
        @endif
        @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)"
             x-transition class="sn-toast sn-toast-error">
            <svg class="w-5 h-5 text-sn-error flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div class="flex-1">
                <p class="text-sm font-semibold text-sn-error">Error</p>
                <p class="text-sm text-sn-text-primary">{{ session('error') }}</p>
            </div>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
            </button>
        </div>
        @endif
    </div>

    {{-- ═══ GLOBAL HEADER BAR ═══ --}}
    <header class="fixed top-0 left-0 right-0 h-header bg-sn-nav-header z-50 flex items-center justify-between px-4">
        {{-- Left: Logo + Sidebar Toggle --}}
        <div class="flex items-center gap-3">
            <button @click="sidebarCollapsed = !sidebarCollapsed"
                    class="text-white/80 hover:text-white p-1.5 rounded-md hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <a href="/dashboard" class="flex items-center gap-2">
                <div class="w-7 h-7 bg-sn-primary rounded-md flex items-center justify-center">
                    <span class="text-white font-bold text-xs">N</span>
                </div>
                <span class="text-white font-semibold text-sm hidden sm:block">NEXUS ITSM</span>
            </a>
        </div>

        {{-- Center: Global Search --}}
        <div class="hidden md:flex flex-1 max-w-lg mx-8">
            <div class="relative w-full">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" placeholder="Search tickets, users, or anything..."
                       class="w-full bg-white/10 border-0 rounded-md text-white text-sm pl-10 pr-4 py-1.5
                              placeholder-gray-400 focus:bg-white/20 focus:ring-1 focus:ring-white/30 transition-colors">
            </div>
        </div>

        {{-- Right: Notifications + User --}}
        <div class="flex items-center gap-2">
            {{-- Notifications --}}
            <button class="relative text-white/80 hover:text-white p-1.5 rounded-md hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-sn-error rounded-full text-[10px] text-white flex items-center justify-center font-bold">3</span>
            </button>

            {{-- User Avatar --}}
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-2 text-white/80 hover:text-white p-1 rounded-md hover:bg-white/10 transition-colors">
                    <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=User&background=0057D9&color=fff&size=32' }}"
                         class="w-7 h-7 rounded-full border border-white/20" alt="Avatar">
                    <span class="text-sm hidden lg:block">{{ auth()->user()->name ?? 'User' }}</span>
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <div x-show="open" @click.away="open = false"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-sn shadow-sn-dropdown border border-sn-border py-1 z-50">
                    <div class="px-4 py-2 border-b border-sn-border">
                        <p class="text-sm font-semibold text-sn-text-primary">{{ auth()->user()->name ?? 'User' }}</p>
                        <p class="text-sn-meta text-sn-text-secondary">{{ auth()->user()->highest_role?->name ?? 'User' }}</p>
                    </div>
                    <a href="#" class="block px-4 py-2 text-sm text-sn-text-primary hover:bg-sn-bg-secondary transition-colors">Profile</a>
                    <a href="#" class="block px-4 py-2 text-sm text-sn-text-primary hover:bg-sn-bg-secondary transition-colors">Settings</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-sn-error hover:bg-sn-error-bg transition-colors">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- ═══ SIDEBAR ═══ --}}
    <aside :class="sidebarCollapsed ? '-translate-x-full' : 'translate-x-0'"
           class="fixed top-header left-0 bottom-0 w-sidebar bg-sn-sidebar z-40 overflow-y-auto
                  transition-transform duration-300 ease-in-out">
        <nav class="py-4">
            @php
                $navigation = $sidebarNavigation ?? [];
            @endphp

            @foreach($navigation as $group => $items)
                <div class="mb-4">
                    <h3 class="px-6 py-1.5 text-[11px] font-semibold text-white/40 uppercase tracking-widest">
                        {{ $group }}
                    </h3>
                    @foreach($items as $item)
                        <a href="{{ $item['route'] }}"
                           class="sn-sidebar-item {{ request()->is(ltrim($item['route'], '/') . '*') ? 'active' : '' }}">
                            @include('components.icons.' . ($item['icon'] ?? 'circle'))
                            <span>{{ $item['label'] }}</span>
                        </a>

                        {{-- Render children if present --}}
                        @if(!empty($item['children']))
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['route'] }}"
                                   class="sn-sidebar-item pl-12 text-sn-meta {{ request()->is(ltrim($child['route'], '/') . '*') ? 'active' : '' }}">
                                    <span>{{ $child['label'] }}</span>
                                </a>
                            @endforeach
                        @endif
                    @endforeach
                </div>
            @endforeach
        </nav>
    </aside>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <main :class="sidebarCollapsed ? 'ml-0' : 'ml-sidebar'"
          class="pt-header min-h-screen transition-[margin] duration-300 ease-in-out">

        {{-- Page Header --}}
        @hasSection('page-header')
        <div class="bg-white border-b border-sn-border px-6 py-3">
            @yield('page-header')
        </div>
        @endif

        {{-- Content Area --}}
        <div class="p-6">
            @yield('content')
        </div>
    </main>

    {{-- Alpine.js notification system --}}
    <template x-for="notification in notifications" :key="notification.id">
        <div :class="{
            'sn-toast sn-toast-success': notification.type === 'success',
            'sn-toast sn-toast-error': notification.type === 'error',
            'sn-toast sn-toast-warning': notification.type === 'warning'
        }">
            <p class="text-sm" x-text="notification.message"></p>
            <button @click="removeNotification(notification.id)" class="text-gray-400 hover:text-gray-600 ml-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
            </button>
        </div>
    </template>

    @stack('scripts')
</body>
</html>
