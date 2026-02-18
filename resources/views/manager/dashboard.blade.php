<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manager Insights') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Visits -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 relative overflow-hidden group">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 dark:bg-blue-900/20 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative">
                        <div class="text-blue-500 font-medium text-sm tracking-wider uppercase mb-1">Total Visits</div>
                        <div class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $trendData ? array_sum(array_column($trendData, 'count')) : 0 }}</div>
                        <div class="flex items-center mt-2 text-xs font-semibold text-green-500 bg-green-50 dark:bg-green-900/30 w-fit px-2 py-1 rounded-full">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            Last {{ $days }} Days
                        </div>
                    </div>
                </div>

                <!-- Active Companies -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 relative overflow-hidden group">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-teal-50 dark:bg-teal-900/20 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative">
                        <div class="text-teal-500 font-medium text-sm tracking-wider uppercase mb-1">Active Companies</div>
                        <div class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $topSalesmen->sum('unique_companies') }}</div>
                        <div class="flex items-center mt-2 text-xs font-semibold text-teal-600 bg-teal-50 dark:bg-teal-900/30 w-fit px-2 py-1 rounded-full">
                             Visited recently
                        </div>
                    </div>
                </div>
                
                 <!-- Active Salesmen -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 relative overflow-hidden group">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-purple-50 dark:bg-purple-900/20 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                     <div class="relative">
                        <div class="text-purple-500 font-medium text-sm tracking-wider uppercase mb-1">Active Salesmen</div>
                        <div class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $topSalesmen->count() }}</div>
                         <div class="flex items-center mt-2 text-xs font-semibold text-purple-600 bg-purple-50 dark:bg-purple-900/30 w-fit px-2 py-1 rounded-full">
                            Contributors
                        </div>
                    </div>
                </div>

                 <!-- Avg Visits/Day (Calculated) -->
                 <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 relative overflow-hidden group">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-orange-50 dark:bg-orange-900/20 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                     <div class="relative">
                        <div class="text-orange-500 font-medium text-sm tracking-wider uppercase mb-1">Avg. Daily Visits</div>
                        <div class="text-3xl font-extrabold text-gray-900 dark:text-white">
                            {{ $days > 0 ? round(($trendData ? array_sum(array_column($trendData, 'count')) : 0) / $days, 1) : 0 }}
                        </div>
                         <div class="flex items-center mt-2 text-xs font-semibold text-orange-600 bg-orange-50 dark:bg-orange-900/30 w-fit px-2 py-1 rounded-full">
                            Per Day
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Main Chart --}}
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-6">
                         <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <span class="p-1.5 bg-indigo-100 text-indigo-600 rounded-lg dark:bg-indigo-900/50 dark:text-indigo-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                            </span>
                            Visit Trends
                        </h3>
                         <div class="flex gap-2">
                             {{-- Time range buttons could go here --}}
                         </div>
                    </div>
                    <div class="relative h-80 w-full">
                        <canvas id="visitChart"></canvas>
                    </div>
                </div>

                {{-- Top Performers --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="p-1.5 bg-yellow-100 text-yellow-600 rounded-lg dark:bg-yellow-900/50 dark:text-yellow-400">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                        </span>
                        Top Performers
                    </h3>
                    <ul class="space-y-6">
                        @foreach($topSalesmen as $index => $salesman)
                        <li class="relative">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm mr-4 
                                        {{ $index == 0 ? 'bg-yellow-100 text-yellow-700 ring-2 ring-yellow-400' : 
                                          ($index == 1 ? 'bg-gray-100 text-gray-700 ring-2 ring-gray-300' : 
                                          ($index == 2 ? 'bg-orange-100 text-orange-800 ring-2 ring-orange-300' : 
                                          'bg-slate-50 text-slate-500 border border-slate-200')) }}">
                                        @if($index == 0) 👑 @elseif($index == 1) 🥈 @elseif($index == 2) 🥉 @else {{ $index + 1 }} @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $salesman->firstname }} {{ $salesman->midname }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">{{ $salesman->unique_companies }} Active Companies</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-gray-900 dark:text-white">{{ $salesman->total_visits }}</span>
                                    <span class="text-xs text-gray-500 block">visits</span>
                                </div>
                            </div>
                            {{-- Simple bar to show relative scale (assuming top is 100% or close) --}}
                             @php $percent = $topSalesmen->max('total_visits') > 0 ? ($salesman->total_visits / $topSalesmen->max('total_visits')) * 100 : 0; @endphp
                            <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-1.5">
                                <div class="bg-indigo-500 h-1.5 rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Recent Activity Feed --}}
            <div class="mt-8 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                 <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <span class="p-1.5 bg-rose-100 text-rose-600 rounded-lg dark:bg-rose-900/50 dark:text-rose-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </span>
                    Recent Activity
                </h3>
                <div class="flow-root">
                    <ul class="-mb-8">
                        @foreach($recentActivities as $activity)
                        <li>
                            <div class="relative pb-8">
                                @if(!$loop->last)
                                <span class="absolute top-5 left-5 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700" aria-hidden="true"></span>
                                @endif
                                <div class="relative flex space-x-3">
                                    <div class="relative">
                                        <span class="h-10 w-10 rounded-full bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center ring-4 ring-white dark:ring-gray-800">
                                            <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400">
                                                {{ substr($activity->firstname, 0, 1) }}{{ substr($activity->midname, 0, 1) }}
                                            </span>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1 pt-1.5">
                                        <div class="flex justify-between items-start">
                                            <div class="text-sm text-gray-500 dark:text-gray-300">
                                                <span class="font-bold text-gray-900 dark:text-white">{{ $activity->firstname }}</span> 
                                                visited 
                                                <a href="#" class="font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">{{ $activity->compname }}</a>
                                            </div>
                                            <div class="text-right text-xs text-gray-400 whitespace-nowrap ml-4">
                                                {{ \Carbon\Carbon::parse($activity->datevisit)->diffForHumans() }}
                                            </div>
                                        </div>
                                        @if($activity->note)
                                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg border border-gray-100 dark:border-gray-700 italic relative">
                                            <span class="text-gray-300 absolute top-1 left-2 text-xl">"</span>
                                            <span class="ml-2">{{ Str::limit($activity->note, 120) }}</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('visitChart').getContext('2d');
            const data = @json($trendData);
            
            // Gradient
            let gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(79, 70, 229, 0.4)'); // Indigo
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

            // Chart Colors for Dark Mode Support
            const isDarkMode = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const gridColor = isDarkMode ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.05)';
            const textColor = isDarkMode ? '#9CA3AF' : '#6B7280';

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.map(d => d.date),
                    datasets: [{
                        label: 'Visits',
                        data: data.map(d => d.count),
                        borderColor: '#6366F1', // Indigo 500
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#6366F1',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.4, // Curve
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            padding: 10,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' Visits';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: gridColor,
                                borderDash: [2, 4]
                            },
                             ticks: { color: textColor, font: {family: "'Inter', sans-serif"} },
                             border: { display: false }
                        },
                         x: {
                            grid: { display: false },
                            ticks: { color: textColor, font: {family: "'Inter', sans-serif"} },
                            border: { display: false }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                }
            });
        });
    </script>
</x-app-layout>
