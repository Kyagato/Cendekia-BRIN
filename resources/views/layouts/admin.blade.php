<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ mobileMenuOpen: false }"
      :class="{ 'dark': $store.darkMode.on }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-dark-mode" content="{{ auth()->user()->dark_mode ?? '0' }}">
        <meta name="user-authenticated" content="1">
    @endauth

    <title>@yield('title', 'Admin - MojoPedia')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mojopedia.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('styles')
</head>
<body class="font-sans antialiased bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 flex flex-col min-h-screen transition-colors duration-300">

    <!-- Top Navbar (Sticky) -->
    <header class="h-16 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between px-4 sm:px-6 lg:px-8 shrink-0 z-50 sticky top-0 shadow-sm">
        <div class="max-w-7xl mx-auto w-full flex items-center justify-between">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 group shrink-0">
                    <div class="w-10 h-10 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/logo-mojopedia.png') }}" alt="Logo MojoPedia" class="w-full h-full object-contain drop-shadow-sm" />
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-extrabold tracking-tight text-[#0f172a] dark:text-white leading-tight">
                            Mojo<span class="text-[#2563eb]">Pedia</span>
                        </span>
                        <span class="text-[10px] font-semibold tracking-wider text-[#475569] dark:text-slate-400 uppercase">
                            DIGITAL MANAGEMENT SYSTEM
                        </span>
                    </div>
                </a>

                <!-- Navigation Menu (Desktop) -->
                @if(!request()->routeIs('profile.edit'))
                <nav class="hidden md:flex items-center gap-3 lg:gap-4">
                @php
                    $isModerator = auth()->check() && auth()->user()->isModerator();
                    $isKreator  = auth()->check() && auth()->user()->isMember();
                @endphp

                {{-- Statistik: Super Admin, Admin Pusat, Admin --}}
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.statistik') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition
                              {{ request()->routeIs('admin.statistik')
                                  ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400'
                                  : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-slate-100' }}">
                        Statistik
                    </a>
                @endif

                {{-- Menu administrasi untuk Super Admin, Admin Pusat, dan Admin --}}
                @if(auth()->check() && auth()->user()->isAdmin())
                    <div class="relative" x-data="{ managementOpen: false }" @click.outside="managementOpen = false" @keydown.escape.window="managementOpen = false">
                        <button type="button" @click="managementOpen = !managementOpen" :aria-expanded="managementOpen.toString()" aria-controls="management-menu-desktop"
                                class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.users.*', 'validasi.*', 'moderator.forum.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-slate-100' }}">
                            Manajemen
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': managementOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                        <div id="management-menu-desktop" x-show="managementOpen" x-transition @click.outside="managementOpen = false" style="display: none;"
                             class="absolute left-0 top-full mt-1 w-56 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 py-1 shadow-xl z-50">
                            <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif class="block px-4 py-2.5 text-sm font-medium {{ request()->routeIs('admin.users.*') ? 'text-primary-600 bg-primary-50 dark:text-primary-400 dark:bg-slate-700' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Manajemen Pengguna</a>
                            <a href="{{ route('validasi.index') }}" @if(request()->routeIs('validasi.*')) aria-current="page" @endif class="block px-4 py-2.5 text-sm font-medium {{ request()->routeIs('validasi.*') ? 'text-primary-600 bg-primary-50 dark:text-primary-400 dark:bg-slate-700' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Validasi Pengetahuan</a>
                            <a href="{{ route('moderator.forum.approval') }}" @if(request()->routeIs('moderator.forum.*')) aria-current="page" @endif class="block px-4 py-2.5 text-sm font-medium {{ request()->routeIs('moderator.forum.*') ? 'text-primary-600 bg-primary-50 dark:text-primary-400 dark:bg-slate-700' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Atur Forum</a>
                        </div>
                    </div>
                @endif

                {{-- Pengetahuan: semua user login --}}
                @if(auth()->check())
                    <a href="{{ route('knowledge.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition
                              {{ (request()->routeIs('knowledge.*') || request()->routeIs('admin.knowledge.*') || request()->routeIs('admin.categories.*'))
                                  ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400'
                                  : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-slate-100' }}">
                        Pengetahuan
                    </a>

                    <a href="{{ route('dashboard.forum.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition
                              {{ request()->routeIs('dashboard.forum.*')
                                  ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400'
                                  : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-slate-100' }}">
                        Forum Saya
                    </a>
                @endif


                {{-- Validasi: Super Admin, Admin, Analisis Pengetahuan --}}
                @if(auth()->check() && !auth()->user()->isAdmin() && auth()->user()->isAnalyst())
                    <a href="{{ route('validasi.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition
                              {{ request()->routeIs('validasi.*')
                                  ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400'
                                  : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-slate-100' }}">
                        Validasi
                    </a>
                @endif


                {{-- Atur Forum: hanya untuk role moderator/admin --}}
                @if(auth()->check() && !auth()->user()->isAdmin() && auth()->user()->isModerator())
                    <a href="{{ route('moderator.forum.approval') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition
                              {{ request()->routeIs('moderator.forum.*')
                                  ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400'
                                  : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-slate-100' }}">
                        Atur Forum
                    </a>
                @endif

                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.audit.index') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.audit.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-slate-100' }}">Audit Log</a>
                @endif

                {{-- Edit FAQs: Super Admin, Admin Pusat, Admin --}}
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.faq.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition
                              {{ request()->routeIs('admin.faq.*')
                                  ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400'
                                  : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-slate-100' }}">
                        Edit FAQs
                    </a>
                @endif



                </nav>
                @endif
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-3">
                <!-- Mobile menu toggle -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Dark Mode Toggle (same component as public navbar) -->
                @include('components.dark-mode-toggle')

                <!-- Profile Dropdown -->
                <div class="relative py-2" x-data="{ userMenuOpen: false }" @mouseenter="userMenuOpen = true" @mouseleave="userMenuOpen = false" @click.outside="userMenuOpen = false">
                    <button @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:text-primary-600 dark:hover:text-primary-400 transition focus:outline-none cursor-pointer">
                        <span class="hidden">{{ Auth::user()->name }}</span>
                        <div class="w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center font-bold text-xs overflow-hidden shrink-0 ring-2 ring-primary-500/20">
                            @if(Auth::user()->foto_profil)
                                <img src="{{ Storage::url(Auth::user()->foto_profil) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover rounded-full">
                            @else
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            @endif
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="userMenuOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
                         class="absolute right-0 mt-1 w-56 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 py-1 z-50 overflow-hidden origin-top-right transform"
                         style="display: none;">

                        <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700">
                            <p class="text-sm font-medium text-slate-900 dark:text-slate-100 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ auth()->user()->email }}</p>
                            <p class="text-xs font-semibold text-primary-600 dark:text-primary-400 mt-1">{{ auth()->user()->role ?? 'User' }}</p>
                        </div>

                        <a href="{{ route('users.show', auth()->user()->id) }}" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                            <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Profil Saya
                        </a>

                        <a href="{{ route('bookmarks.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                            <svg class="w-4 h-4 text-amber-500 fill-amber-500" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                            Bookmark
                        </a>

                        <a href="{{ url('/') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                            <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            Beranda Utama
                        </a>

                        <div class="border-t border-slate-100 dark:border-slate-700 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition text-left">
                                <svg class="w-4 h-4 text-red-500 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Menu -->
    @if(!request()->routeIs('profile.edit'))
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 absolute top-16 w-full left-0 z-40 px-4 py-3 shadow-md space-y-1"
         style="display: none;">
        @php
            $isModerator = auth()->check() && auth()->user()->isModerator();
            $isKreator   = auth()->check() && auth()->user()->isMember();
        @endphp

        @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.statistik') }}"
           class="block px-3 py-2 rounded-lg text-base font-semibold transition
                  {{ request()->routeIs('admin.statistik') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Statistik</a>
        @endif

        {{-- Menu administrasi untuk Super Admin, Admin Pusat, dan Admin --}}
        @if(auth()->check() && auth()->user()->isAdmin())
        <div x-data="{ managementOpen: false }" @keydown.escape.window="managementOpen = false">
            <button type="button" @click="managementOpen = !managementOpen" :aria-expanded="managementOpen.toString()" aria-controls="management-menu-mobile"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('admin.users.*', 'validasi.*', 'moderator.forum.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                Manajemen
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': managementOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>
            <div id="management-menu-mobile" x-show="managementOpen" x-transition style="display: none;" class="ml-3 border-l border-slate-200 dark:border-slate-700 pl-2 space-y-1">
                <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.users.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Manajemen Pengguna</a>
                <a href="{{ route('validasi.index') }}" @if(request()->routeIs('validasi.*')) aria-current="page" @endif class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('validasi.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Validasi Pengetahuan</a>
                <a href="{{ route('moderator.forum.approval') }}" @if(request()->routeIs('moderator.forum.*')) aria-current="page" @endif class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('moderator.forum.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Atur Forum</a>
            </div>
        </div>
        @endif

        {{-- Pengetahuan & Forum: semua user login --}}
        @if(auth()->check())
        <a href="{{ route('knowledge.index') }}"
           class="block px-3 py-2 rounded-lg text-base font-semibold transition
                  {{ (request()->routeIs('knowledge.*') || request()->routeIs('admin.knowledge.*') || request()->routeIs('admin.categories.*')) ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Pengetahuan</a>
        <a href="{{ route('dashboard.forum.index') }}"
           class="block px-3 py-2 rounded-lg text-base font-semibold transition
                  {{ request()->routeIs('dashboard.forum.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Forum Saya</a>
        @endif


        {{-- Validasi: Super Admin, Admin, Analisis Pengetahuan --}}
        @if(auth()->check() && !auth()->user()->isAdmin() && auth()->user()->isAnalyst())
        <a href="{{ route('validasi.index') }}"
           class="block px-3 py-2 rounded-lg text-base font-semibold transition
                  {{ request()->routeIs('validasi.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Validasi</a>
        @endif


        @if(auth()->check() && !auth()->user()->isAdmin() && auth()->user()->isModerator())
        <a href="{{ route('moderator.forum.approval') }}"
           class="block px-3 py-2 rounded-lg text-base font-semibold transition
                  {{ request()->routeIs('moderator.forum.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Atur Forum</a>
        @endif

        @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.audit.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('admin.audit.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Audit Log</a>
        @endif

        @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.faq.index') }}"
           class="block px-3 py-2 rounded-lg text-base font-semibold transition
                  {{ request()->routeIs('admin.faq.*') ? 'bg-primary-50 dark:bg-slate-700 text-primary-600 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">Edit FAQs</a>
        @endif


    </div>
    @endif

    <!-- Main Page Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <main class="flex-1 p-4 sm:p-6 lg:p-8 bg-slate-50 dark:bg-slate-900">
            <div class="max-w-7xl mx-auto w-full">

                <!-- Breadcrumbs -->
                @if(!View::hasSection('hide_admin_breadcrumbs'))
                <nav class="flex text-sm text-slate-500 dark:text-slate-400 font-medium mb-6">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('home') }}" class="flex items-center hover:text-primary-600 dark:hover:text-primary-400 transition">
                                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                Dashboard
                            </a>
                        </li>
                        @hasSection('breadcrumbs')
                            @yield('breadcrumbs')
                        @elseif(View::hasSection('title'))
                        <li>
                            <svg class="w-4 h-4 text-slate-400 dark:text-slate-600 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </li>
                        <li class="text-slate-800 dark:text-slate-200 font-semibold">@yield('title')</li>
                        @endif
                    </ol>
                </nav>
                @endif

                @if(session('success'))
                @php($successPopup = request()->routeIs('admin.users.index'))
                <div role="status"
                     @if($successPopup)
                     style="display: none"
                     x-data="{ show: false }"
                     x-init="$nextTick(() => { show = true; setTimeout(() => show = false, 3000) })"
                     x-transition:enter="transition ease-out duration-300 motion-reduce:transition-none"
                     x-transition:enter-start="-translate-y-full opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     @else
                     x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3000)"
                     @endif
                     x-show="show"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="{{ $successPopup ? 'fixed inset-x-4 top-4 z-[60] mx-auto w-fit max-w-[calc(100%-2rem)] shadow-lg dark:bg-green-950' : 'mb-6 dark:bg-green-900/30' }} bg-green-50 border border-green-200 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-show="show"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @yield('scripts')
</body>
</html>
