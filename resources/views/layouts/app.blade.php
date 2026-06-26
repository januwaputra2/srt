<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="themeSwitcher()" :class="{ 'dark': isDark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Simple Pos App')</title>

    <!-- Tailwind JS CDN -->
    <script src="/js/tailwindcss.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine JS -->
    <script defer src="/js/alpine.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="m-0 bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200 antialiased transition-colors duration-200 min-h-screen flex flex-col relative overflow-x-hidden">

    <!-- Monochrome App Background -->
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_10%,rgba(15,23,42,0.06),transparent_35%),radial-gradient(circle_at_80%_15%,rgba(17,24,39,0.05),transparent_32%),radial-gradient(circle_at_50%_90%,rgba(31,41,55,0.04),transparent_36%)] dark:bg-[radial-gradient(circle_at_20%_10%,rgba(148,163,184,0.08),transparent_35%),radial-gradient(circle_at_80%_15%,rgba(100,116,139,0.08),transparent_32%),radial-gradient(circle_at_50%_90%,rgba(71,85,105,0.08),transparent_36%)]"></div>
        <div class="absolute inset-0 opacity-30 dark:opacity-20 [background-image:linear-gradient(to_right,rgba(100,116,139,0.16)_1px,transparent_1px),linear-gradient(to_bottom,rgba(100,116,139,0.16)_1px,transparent_1px)] [background-size:30px_30px]"></div>
    </div>

    <!-- Global Page Loader -->
    <div id="page-loader" class="fixed inset-0 z-[100] bg-gray-50 dark:bg-gray-900 flex items-center justify-center transition-opacity duration-300">
        <div class="flex flex-col items-center gap-4">
            <div class="relative w-20 h-20 flex items-center justify-center">
                <div class="absolute inset-0 border-4 border-[#e9d5ff] dark:border-primary/20 rounded-full"></div>
                <div class="absolute inset-0 border-4 border-[#a855f7] dark:border-primary border-t-transparent rounded-full animate-spin"></div>
                <svg class="w-8 h-8 text-[#a855f7] dark:text-primary absolute animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <p class="text-[13px] font-semibold text-gray-400 animate-pulse tracking-wide uppercase">Memuat...</p>
        </div>
    </div>

    <!-- Navbar Wrapper (x-data for mobile menu) -->
    <div x-data="{ mobileMenuOpen: false }" class="relative z-30">
        <nav class="bg-white/95 dark:bg-gray-900/95 backdrop-blur border-b border-gray-100 dark:border-gray-800 fixed top-0 inset-x-0 z-30">
            <div class="w-full px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16 gap-4">

                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary to-purple-700 flex items-center justify-center shadow-md shadow-primary/30">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div class="hidden sm:block">
                            <p class="text-[15px] font-bold text-gray-900 dark:text-white leading-none">SRT</p>
                            <p class="text-[10px] text-gray-400 font-medium tracking-wide uppercase">Sistem Pengadaan</p>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="hidden sm:block h-8 w-px bg-gray-200 dark:bg-gray-700"></div>

                    <!-- Desktop Menu -->
                    <div class="hidden sm:flex sm:items-center sm:gap-1 flex-1">
                        <a href="/rencana-kegiatan" class="{{ request()->is('rencana-kegiatan') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300' }} inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm transition-all duration-150">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Proses Pengadaan
                        </a>
                        <a href="/kegiatan" class="{{ request()->is('kegiatan') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300' }} inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm transition-all duration-150">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            Daftar Kegiatan
                        </a>
                        <a href="/serahterima" class="{{ request()->is('serahterima') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300' }} inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm transition-all duration-150">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Serah Terima
                        </a>
                        <a href="/arsip-pekerjaan" class="{{ request()->is('arsip-pekerjaan') || request()->is('arsip-pekerjaan/*') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300' }} inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm transition-all duration-150">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Arsip Pekerjaan
                        </a>
                        <a href="/penyedia" class="{{ request()->is('penyedia') || request()->is('skoring-vendor') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300' }} inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm transition-all duration-150">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Penyedia & Skoring
                        </a>
                        <a href="/master-pejabat" class="{{ request()->is('master-pejabat') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300' }} inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm transition-all duration-150">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            List Pejabat
                        </a>
                    </div>

                    <!-- Right Menu: Actions -->
                    <div class="flex items-center gap-1.5">

                        <!-- Fullscreen Toggle -->
                        <button @click="toggleFullscreen" class="p-2 rounded-xl text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 transition" title="Toggle Fullscreen">
                            <svg x-show="!isFullscreen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                            <svg x-show="isFullscreen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 14h6m0 0v6m0-6l-7 7m17-11h-6m0 0V4m0 6l7-7M4 10h6m0 0V4m0 6l-7-7m17 11h-6m0 0v6m0-6l7 7"></path></svg>
                        </button>

                        <!-- Dark Mode Toggle -->
                        <button @click="toggleTheme" class="p-2 rounded-xl text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 transition" title="Toggle Dark Mode">
                            <svg x-show="!isDark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                            <svg x-show="isDark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </button>

                        <!-- Divider -->
                        <div class="hidden sm:block h-8 w-px bg-gray-200 dark:bg-gray-700 mx-1"></div>

                        <!-- Profile dropdown -->
                        <div class="relative flex-shrink-0 z-40" x-data="{ userMenu: false }">
                            <button @click="userMenu = !userMenu" @click.away="userMenu = false" class="flex items-center gap-2.5 pl-1 pr-3 py-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition focus:outline-none">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-purple-700 flex items-center justify-center shadow-sm">
                                    <span class="text-xs font-bold text-white">JD</span>
                                </div>
                                <div class="hidden sm:block text-left">
                                    <p class="text-[13px] font-semibold text-gray-800 dark:text-gray-200 leading-none">John Doe</p>
                                    <p class="text-[10px] text-gray-400 font-medium mt-0.5">Administrator</p>
                                </div>
                                <svg class="w-3.5 h-3.5 text-gray-400 hidden sm:block transition-transform" :class="userMenu ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="userMenu" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-cloak class="origin-top-right absolute right-0 mt-2 w-52 rounded-xl shadow-lg py-1.5 bg-white dark:bg-gray-800 ring-1 ring-black/5 dark:ring-white/10 z-50">
                                <div class="px-4 py-2.5 border-b border-gray-100 dark:border-gray-700 mb-1.5">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">John Doe</p>
                                    <p class="text-xs text-gray-400">john@pengadaan.go.id</p>
                                </div>
                                <a href="#" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    Profile
                                </a>
                                <a href="#" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Pengaturan
                                </a>
                                <div class="border-t border-gray-100 dark:border-gray-700 my-1.5"></div>
                                <a href="/logout" class="flex items-center gap-2.5 px-4 py-2 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Logout
                                </a>
                            </div>
                        </div>

                        <!-- Mobile menu button -->
                        <div class="flex items-center sm:hidden ml-1">
                            <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu content -->
            <div x-show="mobileMenuOpen" x-transition x-cloak class="sm:hidden border-t border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900">
                <div class="p-3 space-y-1">
                    <a href="/rencana-kegiatan" class="{{ request()->is('rencana-kegiatan') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-[15px] font-medium transition">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Proses Pengadaan
                    </a>
                    <a href="/kegiatan" class="{{ request()->is('kegiatan') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-[15px] font-medium transition">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Daftar Kegiatan
                    </a>
                    <a href="/serahterima" class="{{ request()->is('serahterima') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-[15px] font-medium transition">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Serah Terima
                    </a>
                    <a href="/arsip-pekerjaan" class="{{ request()->is('arsip-pekerjaan') || request()->is('arsip-pekerjaan/*') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-[15px] font-medium transition">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Arsip Pekerjaan
                    </a>
                    <a href="/penyedia" class="{{ request()->is('penyedia') || request()->is('skoring-vendor') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-[15px] font-medium transition">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        Penyedia & Skoring
                    </a>
                    <a href="/master-pejabat" class="{{ request()->is('master-pejabat') ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }} flex items-center gap-3 px-4 py-2.5 rounded-xl text-[15px] font-medium transition">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Pejabat
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="flex-1 w-full px-4 sm:px-6 lg:px-8 pt-24 pb-8">
        @yield('content')
    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('themeSwitcher', () => ({
                isDark: localStorage.getItem('theme') === 'dark',
                isFullscreen: false,
                
                init() {
                    // Watch for changes in fullscreen state
                    document.addEventListener('fullscreenchange', () => {
                        this.isFullscreen = !!document.fullscreenElement;
                    });
                },

                toggleTheme() {
                    this.isDark = !this.isDark;
                    localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                },

                toggleFullscreen() {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen().catch(err => {
                            console.log(`Error attempting to enable fullscreen: ${err.message}`);
                        });
                    } else {
                        if (document.exitFullscreen) {
                            document.exitFullscreen();
                        }
                    }
                }
            }))
        })

        // Page Transition Loader Logic
        const hideLoader = () => {
            const loader = document.getElementById('page-loader');
            if(loader) {
                loader.style.opacity = '0';
                setTimeout(() => { loader.style.display = 'none'; }, 300);
            }
        };

        window.addEventListener('load', hideLoader);
        
        // Hide loader when navigating back via browser history (bfcache)
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                hideLoader();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('a').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    if (this.hostname === window.location.hostname && !this.hasAttribute('target') && !this.getAttribute('href').startsWith('#') && !this.hasAttribute('x-data') && !this.hasAttribute('@click')) {
                        const loader = document.getElementById('page-loader');
                        if(loader) {
                            loader.style.display = 'flex';
                            setTimeout(() => { loader.style.opacity = '1'; }, 10);
                        }
                    }
                });
            });

            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', () => {
                    const loader = document.getElementById('page-loader');
                    if(loader) {
                        loader.style.display = 'flex';
                        setTimeout(() => { loader.style.opacity = '1'; }, 10);
                    }
                });
            });
        });
    </script>
</body>
</html>
