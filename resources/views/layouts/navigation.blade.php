{{-- Sidebar Navigation --}}
<aside class="fixed inset-y-0 left-0 z-40 bg-gray-900 text-white transition-all duration-300 flex flex-col transform lg:transform-none"
       :class="sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0 lg:w-20'"
       :style="{ visibility: (sidebarOpen || isDesktop) ? 'visible' : 'hidden' }">
    
    {{-- Logo & Notifications Area --}}
    <div class="flex flex-col gap-4 px-5 py-5 border-b border-gray-800 transition-all duration-300"
         :class="sidebarOpen ? 'items-start' : 'items-center px-2'">
        
        <div class="flex items-center gap-3 w-full" :class="sidebarOpen ? 'justify-between' : 'justify-center'">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-tosca-600 flex items-center justify-center flex-shrink-0 shadow-lg shadow-tosca-600/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div x-show="sidebarOpen" x-transition class="overflow-hidden">
                    <h2 class="text-base font-bold text-white leading-tight">Sales</h2>
                    <p class="text-xs text-gray-400">Management</p>
                </div>
            </div>

            {{-- Notifications (Sidebar) --}}
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="p-2 rounded-lg hover:bg-gray-800 text-gray-400 hover:text-white transition-colors relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-gray-900"></span>
                    @endif
                </button>

                {{-- Notification Dropdown --}}
                <div x-show="open" 
                     @click.outside="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2"
                     class="absolute left-0 top-full mt-2 w-72 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden z-50 origin-top-left">
                    
                    <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 dark:text-gray-100 text-sm">Notifications</h3>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="text-xs text-tosca-600 font-medium bg-tosca-50 dark:bg-tosca-900/30 px-2 py-0.5 rounded-full">{{ auth()->user()->unreadNotifications->count() }} new</span>
                        @endif
                    </div>

                    <div class="max-h-80 overflow-y-auto">
                        @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notification)
                            <a href="{{ $notification->data['url'] ?? '#' }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors border-b border-gray-50 dark:border-gray-700 last:border-0 {{ $notification->read_at ? '' : 'bg-blue-50/50 dark:bg-blue-900/10' }}">
                                <p class="text-xs font-medium text-gray-900 dark:text-gray-100">{{ $notification->data['message'] ?? 'New Notification' }}</p>
                                <p class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $notification->created_at->diffForHumans() }}</p>
                            </a>
                        @empty
                            <div class="px-4 py-8 text-center text-gray-500 dark:text-gray-400 text-xs">
                                No new notifications
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 px-4 py-6 overflow-y-auto">
        <p x-show="sidebarOpen" class="px-4 mb-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Menu</p>
        
        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('dashboard') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Dashboard</span>
        </a>

        <div class="px-4 mt-10 mb-3 text-xs font-bold text-gray-500 uppercase tracking-wider" x-show="sidebarOpen">
            Master Data
        </div>

        {{-- Master Branch --}}
        <a href="{{ route('branches.index') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('branches.*') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Master Branch</span>
        </a>

        {{-- Employee --}}
        <a href="{{ route('employees.index') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('employees.*') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Employee</span>
        </a>

        {{-- Product --}}
        <a href="{{ route('products.index') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('products.*') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Product</span>
        </a>

        <div class="px-4 mt-10 mb-3 text-xs font-bold text-gray-500 uppercase tracking-wider" x-show="sidebarOpen">
            Operations
        </div>

        {{-- Companies --}}
        <a href="{{ url('/company/create') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->is('company/*') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Add Company</span>
        </a>

        {{-- Visits --}}
        <a href="{{ route('visits.index') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->is('visit/*') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Visits</span>
        </a>

        {{-- Rejected Report --}}
        <a href="{{ route('report.rejected') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('report.rejected') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Company Rejected</span>
        </a>

        {{-- Transferable Report --}}
        <a href="{{ route('report.transferable') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('report.transferable') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Can Be Transfer</span>
        </a>

        {{-- Calendar --}}
        <a href="{{ route('calendar') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->is('calendar*') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Calendar</span>
        </a>

        {{-- Customer Map --}}
        <a href="{{ route('map') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->is('map*') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Map</span>
        </a>

        {{-- Manager Insights (mlevel >= 5) --}}
        @if(Auth::user()->mlevel >= 5)
        <a href="{{ route('manager.dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('manager.dashboard') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Insights</span>
        </a>
        @endif

        {{-- Help Center --}}
        <a href="{{ route('help') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('help') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Help & Support</span>
        </a>

        <div class="my-4 border-t border-gray-800"></div>
        <p x-show="sidebarOpen" class="px-4 mb-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Account</p>

        {{-- Sessions (supervisor+) --}}
        @if(Auth::user()->mlevel >= 7)
        <a href="{{ route('admin.sessions') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.sessions') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Sessions</span>
        </a>

        {{-- Activity Log --}}
        <a href="{{ route('admin.activity') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.activity') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Activity Log</span>
        </a>
        @endif

        {{-- Profile --}}
        <a href="{{ route('profile.edit') }}" 
           class="flex items-center gap-3 px-4 py-3 mb-1 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('profile.edit') ? 'bg-tosca-600 text-white shadow-lg shadow-tosca-600/20' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium">Profile</span>
        </a>
    </nav>

    {{-- Dark Mode Toggle --}}
    <div class="px-3 pb-2" x-data="{
        dark: localStorage.getItem('darkMode') === 'true',
        toggle() {
            this.dark = !this.dark;
            localStorage.setItem('darkMode', this.dark);
            document.documentElement.classList.toggle('dark', this.dark);
        }
    }">
        <button @click="toggle()" 
                class="flex items-center gap-3 w-full px-3 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-all duration-200"
                :title="dark ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
            {{-- Sun icon (shown in dark mode) --}}
            <svg x-show="dark" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 rotate-90 scale-50" x-transition:enter-end="opacity-100 rotate-0 scale-100" class="w-5 h-5 flex-shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            {{-- Moon icon (shown in light mode) --}}
            <svg x-show="!dark" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -rotate-90 scale-50" x-transition:enter-end="opacity-100 rotate-0 scale-100" class="w-5 h-5 flex-shrink-0 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm font-medium" x-text="dark ? 'Light Mode' : 'Dark Mode'"></span>
        </button>
    </div>

    {{-- User Section --}}
    <div class="border-t border-gray-800 px-3 py-4">
        <div class="flex items-center gap-3 px-2">
            <div class="w-9 h-9 rounded-full bg-tosca-600 flex items-center justify-center flex-shrink-0">
                <span class="text-sm font-semibold text-white">{{ strtoupper(substr(Auth::user()->username ?? 'U', 0, 1)) }}</span>
            </div>
            <div x-show="sidebarOpen" class="overflow-hidden">
                <p class="text-sm font-medium text-white truncate">{{ Auth::user()->firstname ?? Auth::user()->username }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->username }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" 
                    class="flex items-center gap-3 w-full px-3 py-2 rounded-lg text-gray-400 hover:bg-red-500/10 hover:text-red-400 transition-all duration-200">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span x-show="sidebarOpen" class="text-sm font-medium">Log Out</span>
            </button>
        </form>
    </div>
</aside>
