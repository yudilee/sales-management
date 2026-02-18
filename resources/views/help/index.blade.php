<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Guide & Documentation') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ activeSection: 'overview' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">
                
                {{-- Navigation Sidebar --}}
                <div class="lg:w-64 flex-shrink-0">
                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4 sticky top-24">
                        <h3 class="font-bold text-gray-900 dark:text-white mb-4 uppercase text-xs tracking-wider">Guide Contents</h3>
                        <nav class="space-y-1">
                            <a href="#overview" @click.prevent="activeSection = 'overview'; document.getElementById('overview').scrollIntoView({behavior: 'smooth'})" 
                               :class="{ 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300': activeSection === 'overview' }"
                               class="block px-3 py-2 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                Getting Started
                            </a>
                            <div class="pt-4 pb-2">
                                <span class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Daily Workflow</span>
                            </div>
                            <a href="#dashboard" @click.prevent="activeSection = 'dashboard'; document.getElementById('dashboard').scrollIntoView({behavior: 'smooth'})"
                               :class="{ 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300': activeSection === 'dashboard' }"
                               class="block px-3 py-2 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Dashboard & KPIs
                            </a>
                            <a href="#prospecting" @click.prevent="activeSection = 'prospecting'; document.getElementById('prospecting').scrollIntoView({behavior: 'smooth'})"
                               :class="{ 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300': activeSection === 'prospecting' }"
                               class="block px-3 py-2 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Adding Prospects
                            </a>
                            <a href="#logging" @click.prevent="activeSection = 'logging'; document.getElementById('logging').scrollIntoView({behavior: 'smooth'})"
                               :class="{ 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300': activeSection === 'logging' }"
                               class="block px-3 py-2 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Logging Visits
                            </a>
                            
                            <div class="pt-4 pb-2">
                                <span class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Features</span>
                            </div>
                            <a href="#map" @click.prevent="activeSection = 'map'; document.getElementById('map').scrollIntoView({behavior: 'smooth'})"
                               :class="{ 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300': activeSection === 'map' }"
                               class="block px-3 py-2 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Smart Map
                            </a>
                            <a href="#calendar" @click.prevent="activeSection = 'calendar'; document.getElementById('calendar').scrollIntoView({behavior: 'smooth'})"
                               :class="{ 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300': activeSection === 'calendar' }"
                               class="block px-3 py-2 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Calendar Sync
                            </a>
                            
                            @if(Auth::user()->mlevel >= 5)
                            <div class="pt-4 pb-2">
                                <span class="px-3 text-xs font-semibold text-purple-500 uppercase tracking-wider">Manager Only</span>
                            </div>
                            <a href="#insights" @click.prevent="activeSection = 'insights'; document.getElementById('insights').scrollIntoView({behavior: 'smooth'})"
                               :class="{ 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300': activeSection === 'insights' }"
                               class="block px-3 py-2 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Team Insights
                            </a>
                            <a href="#transfers" @click.prevent="activeSection = 'transfers'; document.getElementById('transfers').scrollIntoView({behavior: 'smooth'})"
                               :class="{ 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300': activeSection === 'transfers' }"
                               class="block px-3 py-2 rounded-md text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Transfers
                            </a>
                            @endif
                        </nav>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="flex-1 space-y-12">
                    
                    {{-- Overview --}}
                    <div id="overview" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8">
                        <div class="max-w-3xl">
                             <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Welcome to Sales App</h3>
                            <p class="text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                                This application is your complete toolkit for territory management, visit tracking, and sales performance. 
                                This guide covers everything from your daily routine to advanced features like route optimization and calendar synchronization.
                            </p>
                        </div>
                    </div>

                    {{-- SECTION: Daily Workflow --}}
                    
                    {{-- Dashboard --}}
                    <div id="dashboard" class="scroll-mt-24 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 md:p-8 border-b border-gray-100 dark:border-gray-700">
                            <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Your Command Center</h4>
                            <p class="text-gray-600 dark:text-gray-400">Understanding your personal dashboard.</p>
                        </div>
                        <div class="p-6 md:p-8">
                            <img src="{{ asset('images/help/dashboard_standard.png') }}" class="w-full rounded-lg shadow-lg mb-8 border border-gray-100 dark:border-gray-700" alt="Salesman Dashboard">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h5 class="font-bold text-gray-900 dark:text-white mb-2">Key Metrics</h5>
                                    <ul class="list-disc list-inside space-y-1 text-gray-600 dark:text-gray-300 text-sm">
                                        <li><strong>Deals Won</strong>: Your total successful closures.</li>
                                        <li><strong>Win Rate</strong>: Percentage of qualified prospects converted.</li>
                                        <li><strong>New Leads</strong>: Fresh prospects assigned or created this month.</li>
                                    </ul>
                                </div>
                                 <div>
                                    <h5 class="font-bold text-gray-900 dark:text-white mb-2">Advantage</h5>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">
                                        Check this screen daily to see pending tasks (like incoming transfers) and track your progress against monthly targets.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Adding Prospects --}}
                     <div id="prospecting" class="scroll-mt-24 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 md:p-8 border-b border-gray-100 dark:border-gray-700">
                            <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Growing Your Pipeline</h4>
                            <p class="text-gray-600 dark:text-gray-400">How to add new companies and prospects.</p>
                        </div>
                        <div class="p-6 md:p-8">
                             <div class="flex flex-col md:flex-row gap-8 items-start">
                                <div class="flex-1">
                                    <p class="text-gray-600 dark:text-gray-300 mb-4">
                                        Found a new opportunity? Add it immediately to start tracking.
                                    </p>
                                    <ol class="list-decimal list-inside space-y-3 text-gray-700 dark:text-gray-300 font-medium">
                                        <li>Click <strong>Add Company</strong> in the sidebar.</li>
                                        <li>Fill in the <strong>Company Name</strong> and verified <strong>Address</strong>.</li>
                                        <li>Add a primary <strong>Contact Person</strong> (crucial for follow-ups).</li>
                                        <li>Save to create the record.</li>
                                    </ol>
                                    <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                                        <p class="text-sm text-blue-800 dark:text-blue-200">
                                            <strong>Pro Tip:</strong> Ensure unique phone numbers to avoid duplicate records.
                                        </p>
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2">
                                     <img src="{{ asset('images/help/add_company.png') }}" class="w-full rounded-lg shadow-lg border border-gray-100 dark:border-gray-700" alt="Add Company Form">
                                </div>
                             </div>
                        </div>
                    </div>

                    {{-- Logging Visits --}}
                     <div id="logging" class="scroll-mt-24 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 md:p-8 border-b border-gray-100 dark:border-gray-700">
                            <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Logging Your Activity</h4>
                            <p class="text-gray-600 dark:text-gray-400">Use Voice Notes for faster reporting.</p>
                        </div>
                        <div class="p-6 md:p-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <img src="{{ asset('images/help/add_visit.png') }}" class="w-full rounded-lg shadow-lg mb-4 border border-gray-100 dark:border-gray-700" alt="Visit Form">
                                    <p class="text-sm text-center text-gray-500">Standard Visit Form</p>
                                </div>
                                <div>
                                     <img src="{{ asset('images/help/voice_note.png') }}" class="w-full rounded-lg shadow-lg mb-4 border border-gray-100 dark:border-gray-700" alt="Voice Note">
                                     <p class="text-sm text-center text-gray-500">Voice Note Widget</p>
                                </div>
                            </div>
                            <div class="mt-8">
                                <h5 class="font-bold text-gray-900 dark:text-white mb-2">The Workflow</h5>
                                <p class="text-gray-600 dark:text-gray-300 mb-4">
                                    After every meeting, open <strong>Add Visit</strong>. You have two ways to input data:
                                </p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="border border-gray-200 dark:border-gray-700 p-4 rounded-lg">
                                        <span class="font-bold text-gray-900 dark:text-white block mb-1">Manual Entry</span>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Type your notes and select the progress stage (e.g., "Presentation", "Negotiation").</span>
                                    </div>
                                    <div class="border border-red-200 dark:border-red-900/50 bg-red-50 dark:bg-red-900/10 p-4 rounded-lg">
                                        <span class="font-bold text-red-700 dark:text-red-400 block mb-1">Voice Entry 🎙️</span>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Tap the mic, speak your summary, and verify the transcription. Saves time on the road.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION: Features --}}

                    {{-- Map --}}
                    <div id="map" class="scroll-mt-24 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 md:p-8 border-b border-gray-100 dark:border-gray-700">
                            <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Smart Customer Map</h4>
                            <p class="text-gray-600 dark:text-gray-400">Plan your route and visualize your territory.</p>
                        </div>
                        <div class="p-6 md:p-8">
                            <img src="{{ asset('images/help/map_view.png') }}" class="w-full rounded-lg shadow-lg mb-6 border border-gray-100 dark:border-gray-700" alt="Map View">
                            <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300">
                                <p>
                                    The map isn't just for looking. Use it to <strong>plan your day</strong>:
                                </p>
                                <ul class="grid grid-cols-1 md:grid-cols-3 gap-4 list-none pl-0">
                                    <li class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                                        <strong>1. Filter</strong>
                                        <br> Select "My Visits" to see where you've been in the last 90 days.
                                    </li>
                                    <li class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                                        <strong>2. Cluster</strong>
                                        <br> Zoom out to identify "hotspots" of client density.
                                    </li>
                                    <li class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                                        <strong>3. Navigate</strong>
                                        <br> Click any pin to open turn-by-turn navigation in Google Maps.
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Calendar --}}
                    <div id="calendar" class="scroll-mt-24 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 md:p-8 border-b border-gray-100 dark:border-gray-700">
                            <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Advanced Calendar</h4>
                            <p class="text-gray-600 dark:text-gray-400">Sync with your life.</p>
                        </div>
                        <div class="p-6 md:p-8 flex flex-col md:flex-row gap-8">
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-900 dark:text-white mb-3">Key Features</h5>
                                <ul class="space-y-4 text-gray-600 dark:text-gray-300">
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-indigo-500 mr-2 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <div>
                                            <strong>Drag & Drop Rescheduling</strong>
                                            <p class="text-sm">Change of plans? Just drag any blue event to a new day. Changes save automatically.</p>
                                        </div>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-indigo-500 mr-2 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <div>
                                            <strong>Google Calendar Sync</strong>
                                            <p class="text-sm mb-2">Never miss a meeting. Subscribe to your personal feed to see sales visits on your phone's native calendar.</p>
                                            <img src="{{ asset('images/help/calendar_subscribe.png') }}" class="h-8 w-auto rounded border border-gray-200">
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="w-full md:w-3/5">
                                <img src="{{ asset('images/help/calendar_view.png') }}" class="w-full rounded-lg shadow-lg border border-gray-100 dark:border-gray-700" alt="Calendar">
                            </div>
                        </div>
                    </div>

                    {{-- SECTION: Manager Only --}}
                    @if(Auth::user()->mlevel >= 5)
                    
                    {{-- Insights --}}
                    <div id="insights" class="scroll-mt-24 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg ring-2 ring-purple-100 dark:ring-purple-900">
                        <div class="p-6 md:p-8 border-b border-gray-100 dark:border-gray-700 bg-purple-50 dark:bg-purple-900/20">
                            <h4 class="text-2xl font-bold text-purple-900 dark:text-purple-100 mb-2">Team Insights Analysis</h4>
                            <p class="text-purple-700 dark:text-purple-300">Exclusive for Supervisors & Managers.</p>
                        </div>
                        <div class="p-6 md:p-8">
                            <img src="{{ asset('images/help/manager_dashboard.png') }}" class="w-full rounded-lg shadow-lg mb-8 border border-gray-100 dark:border-gray-700" alt="Manager Dashboard">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <h5 class="font-bold text-gray-900 dark:text-white mb-2">Trends</h5>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">
                                        Identify dips in activity. The curve shows visit volume daily. Look for patterns (e.g., low activity on Fridays).
                                    </p>
                                </div>
                                <div>
                                    <h5 class="font-bold text-gray-900 dark:text-white mb-2">Leaderboard</h5>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">
                                        Recognize top performers. Medals (🥇) are awarded based on unique companies visited, ensuring breadth of coverage.
                                    </p>
                                </div>
                                <div>
                                    <h5 class="font-bold text-gray-900 dark:text-white mb-2">Real-time Feed</h5>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">
                                        Monitor field notes as they come in. Great for giving immediate feedback on visit quality.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Transfers --}}
                    <div id="transfers" class="scroll-mt-24 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 md:p-8 border-b border-gray-100 dark:border-gray-700">
                            <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Territory Management</h4>
                            <p class="text-gray-600 dark:text-gray-400">Reassigning prospects.</p>
                        </div>
                        <div class="p-6 md:p-8 flex flex-col md:flex-row gap-8 items-center">
                            <div class="flex-1">
                                <p class="text-gray-600 dark:text-gray-300 mb-4">
                                    When a salesman leaves or territories are restructured, use the <strong>Transfers</strong> tool to move bulk accounts safely.
                                </p>
                                <ol class="list-decimal list-inside space-y-2 text-gray-700 dark:text-gray-300">
                                    <li>Navigate to <strong>Transfers</strong> in the sidebar.</li>
                                    <li>Filter specifically for the old salesman's accounts.</li>
                                    <li>Check the boxes for prospects to move.</li>
                                    <li>Select the <strong>New Owner</strong> from the dropdown.</li>
                                    <li>Confirm transfer. History remains intact.</li>
                                </ol>
                            </div>
                            <div class="w-full md:w-1/2">
                                <img src="{{ asset('images/help/transfer_prospect.png') }}" class="w-full rounded-lg shadow-lg border border-gray-100 dark:border-gray-700" alt="Transfer Tool">
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
