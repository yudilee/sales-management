<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sales Management') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Dark mode: apply immediately to prevent FOUC -->
        <script>
            if (localStorage.getItem('darkMode') === 'true') {
                document.documentElement.classList.add('dark');
            }
        </script>
    </head>
    <body class="font-sans antialiased dark:bg-gray-900">
        <div x-data="{ 
            sidebarOpen: window.innerWidth >= 1024,
            isDesktop: window.innerWidth >= 1024,
            init() {
                window.addEventListener('resize', () => {
                    this.isDesktop = window.innerWidth >= 1024;
                    if (this.isDesktop) {
                        this.sidebarOpen = true;
                    } else {
                        this.sidebarOpen = false;
                    }
                });
            }
        }" class="min-h-screen flex bg-gray-50 dark:bg-gray-900 relative">
            
            {{-- Mobile Overlay --}}
            <div x-show="sidebarOpen" 
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden"
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
            </div>

            {{-- Sidebar --}}
            @include('layouts.navigation')

            {{-- Main Content --}}
            <div class="flex-1 flex flex-col min-h-screen transition-all duration-300"
                 :style="{ marginLeft: (sidebarOpen && isDesktop) ? '16rem' : ((!sidebarOpen && isDesktop) ? '5rem' : '0px') }">
                
                {{-- Header Removed --}}

                {{-- Page Content --}}
                <main class="flex-1 p-6">
                    {{-- Top Control Bar (Search) --}}
                    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 z-30 relative">
                        {{-- Mobile Toggle & Date --}}
                        <div class="md:hidden w-full flex items-center justify-between">
                            <button @click="sidebarOpen = !sidebarOpen" class="p-2 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 text-gray-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </button>
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ date('l, d F Y') }}</span>
                        </div>

                        {{-- Global Search --}}
                        <div class="w-full md:flex-1 max-w-3xl" 
                             x-data="globalSearch()" 
                             @click.outside="showResults = false" 
                             @keydown.escape="showResults = false"
                             @keydown.window.ctrl.k.prevent="$refs.searchInput.focus()">
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 group-focus-within:text-tosca-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       x-ref="searchInput"
                                       x-model="query"
                                       @input.debounce.300ms="search()"
                                       @focus="if(results.length) showResults = true"
                                       @keydown.arrow-down.prevent="moveDown()"
                                       @keydown.arrow-up.prevent="moveUp()"
                                       @keydown.enter.prevent="goToSelected()"
                                       placeholder="Search companies, prospects... (Ctrl+K)"
                                       style="padding-left: 3.5rem"
                                       class="w-full pr-4 py-3 bg-white dark:bg-gray-800 border-0 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700 focus:ring-2 focus:ring-tosca-500 text-base text-gray-900 dark:text-gray-100 transition-all duration-200 placeholder-gray-400 dark:placeholder-gray-500">
                                
                                {{-- Loading --}}
                                <div x-show="loading" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg class="animate-spin w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                </div>

                                {{-- Results Dropdown --}}
                                <div x-show="showResults && results.length > 0"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 -translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 -translate-y-1"
                                     class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 overflow-hidden z-50">
                                    <template x-for="(result, index) in results" :key="index">
                                        <a :href="result.url" 
                                           class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors border-b border-gray-50 dark:border-gray-700/50 last:border-0"
                                           :class="{ 'bg-tosca-50 dark:bg-tosca-900/20': selectedIndex === index }">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                                                 :class="result.icon === 'building' ? 'bg-blue-100 text-blue-600' : 'bg-emerald-100 text-emerald-600'">
                                                {{-- Icons --}}
                                                <template x-if="result.icon === 'building'">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                                </template>
                                                <template x-if="result.icon === 'user'">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                </template>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate" x-text="result.title"></p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate" x-text="result.subtitle"></p>
                                            </div>
                                            <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full"
                                                  :class="result.icon === 'building' ? 'bg-blue-50 text-blue-600' : 'bg-emerald-50 text-emerald-600'"
                                                  x-text="result.type"></span>
                                        </a>
                                    </template>
                                </div>

                                {{-- No results --}}
                                <div x-show="showResults && results.length === 0 && query.length >= 2 && !loading"
                                     class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 p-4 z-50">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center">No results found</p>
                                </div>
                            </div>
                        </div>

                        {{-- Date Display (Desktop) --}}
                        <div class="hidden md:flex items-center gap-3 bg-white dark:bg-gray-800 px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ date('l, d F Y') }}</span>
                             <button class="ml-2 p-1 hover:bg-gray-100 dark:hover:bg-gray-700 rounded text-gray-400" title="Print">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                </svg>
                             </button>
                        </div>
                    </div>
                    {{ $slot }}
                </main>

                {{-- Footer --}}
                <footer class="border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-6 py-3">
                    <p class="text-xs text-gray-400 text-center">© {{ date('Y') }} Sales Management System</p>
                </footer>
            </div>
        </div>
        <script>
            // Detect browser timezone and store in a cookie
            (function() {
                var tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                if (tz && document.cookie.indexOf('timezone=' + tz) === -1) {
                    document.cookie = 'timezone=' + tz + ';path=/;max-age=31536000;SameSite=Lax';
                    // Reload once to apply the timezone on first visit
                    if (!document.cookie.includes('tz_set=1')) {
                        document.cookie = 'tz_set=1;path=/;max-age=31536000;SameSite=Lax';
                        location.reload();
                    }
                }
            })();

            // Global Search
            function globalSearch() {
                return {
                    query: '',
                    results: [],
                    showResults: false,
                    loading: false,
                    selectedIndex: -1,

                    async search() {
                        if (this.query.length < 2) {
                            this.results = [];
                            this.showResults = false;
                            return;
                        }

                        this.loading = true;
                        this.selectedIndex = -1;

                        try {
                            const response = await fetch(`/search?q=${encodeURIComponent(this.query)}`, {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            this.results = await response.json();
                            this.showResults = true;
                        } catch (e) {
                            this.results = [];
                        }
                        this.loading = false;
                    },

                    moveDown() {
                        if (this.selectedIndex < this.results.length - 1) this.selectedIndex++;
                    },

                    moveUp() {
                        if (this.selectedIndex > 0) this.selectedIndex--;
                    },

                    goToSelected() {
                        if (this.selectedIndex >= 0 && this.results[this.selectedIndex]) {
                            window.location.href = this.results[this.selectedIndex].url;
                        }
                    }
                };
            }
        </script>
        <x-toast />
    </body>
</html>
