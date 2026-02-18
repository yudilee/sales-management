<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    @php
        $valueDate = isset($dateTo) ? substr($dateTo, 5,2).'/'.substr($dateTo,8,2).'/'.substr($dateTo,0,4) : date('m/d/Y');    
        $fprogress1="";
        $fprogress2=""; 
        
        $pendingTransfers = isset($datag) && is_iterable($datag) ? count($datag) : 0;
        $changedCompanies = isset($dataAdd) ? count($dataAdd) : 0;
        $upcomingVisits = isset($datan) ? count($datan) : 0;
        $followUps = isset($dataf) ? count($dataf) : 0;
    @endphp

    {{-- Date Range Filter --}}
    <div class="section-card mb-6" x-data="dateFilter()">
        <div class="px-5 py-3 flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="font-medium">Filter:</span>
            </div>
            <input type="date" x-model="from" class="text-sm border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-tosca-500 focus:border-transparent dark:bg-gray-700 dark:text-gray-100">
            <span class="text-gray-400 text-sm">to</span>
            <input type="date" x-model="to" class="text-sm border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-tosca-500 focus:border-transparent dark:bg-gray-700 dark:text-gray-100">
            <button @click="applyFilter()" class="btn btn-approve text-xs">Apply</button>
            <div class="flex gap-1.5 ml-auto">
                <button @click="setPreset('today')" class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors"
                        :class="preset === 'today' ? 'bg-tosca-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'">Today</button>
                <button @click="setPreset('week')" class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors"
                        :class="preset === 'week' ? 'bg-tosca-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'">This Week</button>
                <button @click="setPreset('month')" class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors"
                        :class="preset === 'month' ? 'bg-tosca-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'">This Month</button>

                {{-- Export Dropdown --}}
                <div x-data="{ exportOpen: false }" class="relative ml-2">
                    {{-- Import Button --}}
                    <a href="{{ route('import.index') }}" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition-colors ml-2">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Import
                    </a>
                    
                    <button @click="exportOpen = !exportOpen" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg bg-tosca-700 text-white hover:bg-tosca-800 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="exportOpen" @click.outside="exportOpen = false" x-transition
                         class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 z-50 py-2">
                        <div class="px-3 py-1.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Excel (.xlsx)</div>
                        <a :href="`/export/companies/xlsx?from=${from}&to=${to}`" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-tosca-50 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Companies
                        </a>
                        <a :href="`/export/prospects/xlsx?from=${from}&to=${to}`" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-tosca-50 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Prospects
                        </a>
                        <a :href="`/export/visits/xlsx?from=${from}&to=${to}`" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-tosca-50 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Visits
                        </a>
                        <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                        <div class="px-3 py-1.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">PDF Report</div>
                        <a :href="`/export/companies/pdf?from=${from}&to=${to}`" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-red-50 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Companies
                        </a>
                        <a :href="`/export/prospects/pdf?from=${from}&to=${to}`" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-red-50 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Prospects
                        </a>
                        <a :href="`/export/visits/pdf?from=${from}&to=${to}`" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-red-50 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Visits
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI Cards (Perfomance) --}}
    <div x-data="dashStats()" x-init="startPolling()">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Deals Won --}}
        <a href="{{ route('prospects.index', ['type' => 'won', 'from' => $dateFrom, 'to' => $dateTo]) }}" class="block">
            <div class="stat-card relative overflow-hidden transition-transform hover:scale-105" :class="flash === 'kpiWon' && 'ring-2 ring-yellow-300 ring-opacity-50'">
                <div class="flex items-center justify-between relative z-10">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Deals Won</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.kpiWon">{{ $kpiWon ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-yellow-50 dark:bg-yellow-900/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Closed in period</p>
            </div>
        </a>

        {{-- Win Rate --}}
        <a href="{{ route('prospects.index', ['type' => 'win_rate', 'from' => $dateFrom, 'to' => $dateTo]) }}" class="block">
            <div class="stat-card transition-transform hover:scale-105" :class="flash === 'winRate' && 'ring-2 ring-indigo-300 ring-opacity-50'">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Win Rate</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1"><span x-text="stats.winRate">{{ $winRate ?? 0 }}</span>%</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Won / (Won + Lost)</p>
            </div>
        </a>

        {{-- New Leads --}}
        <a href="{{ route('prospects.index', ['type' => 'new', 'from' => $dateFrom, 'to' => $dateTo]) }}" class="block">
            <div class="stat-card transition-transform hover:scale-105" :class="flash === 'kpiNew' && 'ring-2 ring-emerald-300 ring-opacity-50'">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">New Leads</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.kpiNew">{{ $kpiNew ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Created in period</p>
            </div>
        </a>

        {{-- Active Pipeline --}}
        <a href="{{ route('prospects.index', ['type' => 'pipeline']) }}" class="block">
            <div class="stat-card transition-transform hover:scale-105" :class="flash === 'kpiPipe' && 'ring-2 ring-purple-300 ring-opacity-50'">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Active Pipeline</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.kpiPipe">{{ $kpiPipe ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Total open opportunities</p>
            </div>
        </a>
    </div>
    {{-- Stat Cards (auto-refresh every 30s) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @if (Auth::user()->mlevel>=7)
        <a href="{{ route('transfers.index') }}" class="block">
            <div class="stat-card transition-transform hover:scale-105" :class="flash === 'pendingTransfers' && 'ring-2 ring-amber-300 ring-opacity-50'">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Pending Transfers</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.pendingTransfers">{{ $pendingTransfers }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Awaiting approval</p>
            </div>
        </a>
        @endif

        @if (Auth::user()->mlevel==4 || Auth::user()->mlevel==9)
        <a href="{{ route('company.changes') }}" class="block">
            <div class="stat-card transition-transform hover:scale-105" :class="flash === 'changedCompanies' && 'ring-2 ring-tosca-300 ring-opacity-50'">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Changed Companies</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.changedCompanies">{{ $changedCompanies }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-tosca-50 dark:bg-teal-900/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-tosca-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Data modifications pending review</p>
            </div>
        </a>
        
        <a href="{{ route('prospects.index', ['type' => 'visits', 'to' => $dateTo]) }}" class="block">
            <div class="stat-card transition-transform hover:scale-105" :class="flash === 'upcomingVisits' && 'ring-2 ring-blue-300 ring-opacity-50'">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Upcoming Visits</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.upcomingVisits">{{ $upcomingVisits }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Scheduled for today</p>
            </div>
        </a>
        @endif

        @if (Auth::user()->mlevel>=6)
        <a href="{{ route('prospects.index', ['type' => 'followups', 'dhari' => $dhari]) }}" class="block">
            <div class="stat-card transition-transform hover:scale-105" :class="flash === 'followUps' && 'ring-2 ring-rose-300 ring-opacity-50'">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Follow-Ups</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.followUps">{{ $followUps }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Customers need attention</p>
            </div>
        </a>
        @endif

        {{-- Auto-refresh indicator --}}
        <div class="col-span-full flex items-center gap-2 text-xs text-gray-400">
            <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
            <span>Auto-refresh every 30s</span>
            <span x-show="stats.timestamp">· Last: <span x-text="stats.timestamp"></span></span>
        </div>
    </div>
    </div>

    {{-- Company Transfer Need Approval --}}
    @if (Auth::user()->mlevel>=7)
    <div class="section-card mb-6">
        <div class="section-header">
            <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/20 flex items-center justify-center">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
            </div>
            <h3>Company Transfer Need Approval</h3>
        </div>
        <div class="section-body overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company ID</th>
                        <th>Company Name</th>
                        <th>Prospect ID</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Requester</th>
                        <th>Reason</th>
                        <th colspan="3" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @if(isset($datag) && is_iterable($datag))
                @foreach ($datag as $dtg)                
                <tr>
                    <td><a href="{{ url('/company/show/'.$dtg->companyid.'')}}" class="text-tosca-600 hover:text-tosca-800 font-medium">{{$dtg->companyid}}</a></td>
                    <td class="font-medium">{{$dtg->compname}}</td>
                    <td><span class="badge badge-tosca">{{$dtg->prospectid}}</span></td>
                    <td>{{$dtg->emplold}}</td>
                    <td>{{$dtg->emplnew}}</td>
                    <td>{{$dtg->requester}}</td>
                    <td><span class="text-xs text-gray-500">{{$dtg->ctype}}</span></td>
                    @if ($dtg->id_brc==$dtg->id_brc_requester)
                      <td><a href="{{ url('/company/approveTransfer/'.$dtg->id.'')}}"><button type="button" class="btn btn-approve">✓ Approve</button></a></td>
                      <td><a href="{{ url('/company/rejectTransfer/'.$dtg->id.'')}}"><button type="button" class="btn btn-reject">✕ Reject</button></a></td>
                      <td></td>
                    @else
                      @if (is_null($dtg->approval1))
                        <td><a href="{{ url('/company/approveTransfer1/'.$dtg->id.'')}}"><button type="button" class="btn btn-approve">✓ Approve 1</button></a></td>
                        <td><button type="button" class="btn btn-disabled" disabled>Approve 2</button></td>
                      @else
                        <td><button type="button" class="btn btn-disabled" disabled>Approve 1</button></td>
                        <td><a href="{{ url('/company/approveTransfer2/'.$dtg->id.'')}}"><button type="button" class="btn btn-approve">✓ Approve 2</button></a></td>
                      @endif
                      <td><a href="{{ url('/company/rejectTransfer/'.$dtg->id.'')}}"><button type="button" class="btn btn-reject">✕ Reject</button></a></td>
                    @endif
                </tr>
                @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if (Auth::user()->mlevel!=8)

    {{-- List Company - Data Has Been Changed --}}
    @if (Auth::user()->mlevel==4 || Auth::user()->mlevel==9)
    <div class="section-card mb-6">
        <div class="section-header">
            <div class="w-8 h-8 rounded-lg bg-tosca-100 dark:bg-teal-900/20 flex items-center justify-center">
                <svg class="w-4 h-4 text-tosca-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <h3>Company Data Changes</h3>
        </div>
        <div class="section-body overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company ID</th>
                        <th>Company Name</th>
                        <th>Sales Name</th>
                        <th>Changed By</th>
                    </tr>
                </thead>
                <tbody>
                @if(isset($dataAdd))
                @foreach ($dataAdd as $dta)                
                <tr>
                    <td><a href="{{ url('/company/showAddress/'.$dta->id.'')}}" class="text-tosca-600 hover:text-tosca-800 font-medium">{{$dta->companyid}}</a></td>
                    <td class="font-medium">{{$dta->compname}}</td>
                    <td>{{$dta->cdempl}} - {{$dta->firstname}} {{$dta->midname}}</td>
                    <td><span class="badge badge-tosca">{{$dta->creby}}</span></td>
                </tr>
                @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Next Visit Salesman --}}
    @if (Auth::user()->mlevel==4 || Auth::user()->mlevel==9)
    <div class="section-card mb-6">
        <div class="section-header justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3>Next Visit Salesman</h3>
            </div>
            <form class="flex items-center gap-2" role="form" action="{{ url('/')}}" method="GET">
                <input type="text" class="text-sm border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-1.5 focus:ring-tosca-500 focus:border-tosca-500 dark:bg-gray-700 dark:text-gray-100" id="datepicker" name="datepicker" value="{{$valueDate}}">
                <button type="submit" class="btn btn-approve">Refresh</button>
            </form>
        </div>
        <div class="section-body overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company ID</th>
                        <th>Company Name</th>
                        <th>Prospect ID</th>
                        <th>Progress</th>
                        <th>Next Visit</th>
                        <th>Salesman</th>
                    </tr>
                </thead>
                <tbody>
                @if(isset($datan))
                @foreach ($datan as $dtn)
                @php
                    if($dtn->status=="1") $fprogress1 = "Sales Inquiry";
                    elseif ($dtn->status=="2") $fprogress1 = "Sales Quotation";
                    elseif ($dtn->status=="3") $fprogress1 = "Sales Order";
                    elseif ($dtn->status=="4") $fprogress1 = "Credit Confirm";
                    elseif ($dtn->status=="5") $fprogress1 = "Order Confirm";
                    elseif ($dtn->status=="6") $fprogress1 = "Car Delivery";
                    elseif ($dtn->status=="7") $fprogress1 = "Sales Invoice";
                    elseif ($dtn->status=="8") $fprogress1 = "Last Payment";
                    else $fprogress1 = "Lost Sales";

                    $progressColors = [
                        'Sales Inquiry' => 'badge-tosca',
                        'Sales Quotation' => 'bg-blue-100 text-blue-800',
                        'Sales Order' => 'bg-indigo-100 text-indigo-800',
                        'Credit Confirm' => 'bg-purple-100 text-purple-800',
                        'Order Confirm' => 'bg-violet-100 text-violet-800',
                        'Car Delivery' => 'bg-emerald-100 text-emerald-800',
                        'Sales Invoice' => 'badge-success',
                        'Last Payment' => 'bg-green-100 text-green-800',
                        'Lost Sales' => 'badge-danger',
                    ];
                @endphp
                  <tr>
                    <td class="font-medium text-gray-600">{{$dtn->codeid}}</td>
                    <td>{{$dtn->compname}}</td>
                    <td>
                        @if ($dtn->employeeid==Auth::user()->employeeid)
                            <a href="{{ url('/visit/show/'.$dtn->prospectid.'')}}" class="text-tosca-600 hover:text-tosca-800 font-medium">{{$dtn->prospectid}}</a>
                        @else
                            {{$dtn->prospectid}}
                        @endif
                    </td>
                    <td><span class="badge {{ $progressColors[$fprogress1] ?? 'badge-tosca' }}">{{$fprogress1}}</span></td>
                    <td class="text-gray-500">{{ is_null($dtn->dnxtvisit) ? '—' : date('d M Y', strtotime($dtn->dnxtvisit)) }}</td>
                    <td><span class="text-sm text-gray-600">{{$dtn->employeeid}}</span></td>
                  </tr>
                @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Customer Need Follow Up --}}
    @if (Auth::user()->mlevel>=6)
    <div class="section-card mb-6">
        <div class="section-header">
            <div class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/20 flex items-center justify-center">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3>Customer Need Follow Up</h3>
        </div>
        <div class="section-body overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company ID</th>
                        <th>Company Name</th>
                        <th>Prospect ID</th>
                        <th>Progress</th>
                        <th>Start Date</th>
                        <th>Last Date</th>
                        <th>Salesman</th>
                    </tr>
                </thead>
                <tbody>
                @if(isset($dataf))
                @foreach ($dataf as $dtf)
                @php
                    if($dtf->status=="1") $fprogress2="Sales Inquiry";
                    elseif($dtf->status=="2") $fprogress2="Sales Quotation";
                    elseif($dtf->status=="3") $fprogress2="Sales Order";
                    elseif($dtf->status=="4") $fprogress2="Credit Confirm";
                    elseif($dtf->status=="5") $fprogress2="Order Confirm";
                    elseif($dtf->status=="6") $fprogress2="Car Delivery";
                    elseif($dtf->status=="7") $fprogress2="Sales Invoice";
                    elseif($dtf->status=="8") $fprogress2="Last Payment";
                    elseif($dtf->status=="9") $fprogress2="Lost Sales";
                    else $fprogress2="";

                    $progressColors2 = [
                        'Sales Inquiry' => 'badge-tosca',
                        'Sales Quotation' => 'bg-blue-100 text-blue-800',
                        'Sales Order' => 'bg-indigo-100 text-indigo-800',
                        'Credit Confirm' => 'bg-purple-100 text-purple-800',
                        'Order Confirm' => 'bg-violet-100 text-violet-800',
                        'Car Delivery' => 'bg-emerald-100 text-emerald-800',
                        'Sales Invoice' => 'badge-success',
                        'Last Payment' => 'bg-green-100 text-green-800',
                        'Lost Sales' => 'badge-danger',
                    ];
                @endphp
                    <tr>
                      <td>
                          @if ($dtf->employeeid==Auth::user()->employeeid)
                            <a href="{{ url('/visit/show/'.$dtf->prospectid.'')}}" class="text-tosca-600 hover:text-tosca-800 font-medium">{{$dtf->codeid}}</a>
                          @else
                            <span class="font-medium text-gray-600">{{$dtf->codeid}}</span>
                          @endif
                      </td>
                      <td>
                        @if ($dtf->employeeid==Auth::user()->employeeid)
                            <a href="{{ url('/visit/show/'.$dtf->prospectid.'')}}" class="text-tosca-600 hover:text-tosca-800">{{$dtf->compname}}</a>
                        @else
                            {{$dtf->compname}}
                        @endif
                      </td>
                      <td>
                        @if ($dtf->employeeid==Auth::user()->employeeid)
                            <a href="{{ url('/visit/show/'.$dtf->prospectid.'')}}" class="text-tosca-600 hover:text-tosca-800 font-medium">{{$dtf->prospectid}}</a>
                        @else
                            {{$dtf->prospectid}}
                        @endif
                      </td>
                      <td><span class="badge {{ $progressColors2[$fprogress2] ?? 'badge-tosca' }}">{{$fprogress2}}</span></td>
                      <td class="text-gray-500">{{ is_null($dtf->dfdate) ? '—' : date('d M Y', strtotime($dtf->dfdate)) }}</td>
                      <td class="text-gray-500">{{ is_null($dtf->dldat) ? '—' : date('d M Y', strtotime($dtf->dldat)) }}</td>
                      <td><span class="text-sm text-gray-600">{{$dtf->employeeid}}</span></td>
                    </tr>
                @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
    @endif
    @endif

    <script>
    function dateFilter() {
        const params = new URLSearchParams(window.location.search);
        return {
            from: params.get('from') || '{{ $dateFrom ?? now()->subDays(30)->format("Y-m-d") }}',
            to: params.get('to') || '{{ $dateTo ?? now()->format("Y-m-d") }}',
            preset: '',

            setPreset(type) {
                const today = new Date();
                this.to = today.toISOString().split('T')[0];
                this.preset = type;

                if (type === 'today') {
                    this.from = this.to;
                } else if (type === 'week') {
                    const weekAgo = new Date(today);
                    weekAgo.setDate(today.getDate() - today.getDay());
                    this.from = weekAgo.toISOString().split('T')[0];
                } else if (type === 'month') {
                    this.from = today.toISOString().split('T')[0].slice(0, 8) + '01';
                }
                this.applyFilter();
            },

            applyFilter() {
                window.location.href = `/dashboard?from=${this.from}&to=${this.to}`;
            }
        };
    }

    function dashStats() {
        return {
            stats: {
                pendingTransfers: {{ $pendingTransfers }},
                changedCompanies: {{ $changedCompanies }},
                upcomingVisits: {{ $upcomingVisits ?? 0 }},
                followUps: {{ $followUps ?? 0 }},
                timestamp: null,
                kpiWon: {{ $kpiWon ?? 0 }},
                winRate: {{ $winRate ?? 0 }},
                kpiNew: {{ $kpiNew ?? 0 }},
                kpiPipe: {{ $kpiPipe ?? 0 }}
            },
            flash: null,
            interval: null,

            startPolling() {
                this.interval = setInterval(() => this.fetchStats(), 30000);
            },

            async fetchStats() {
                try {
                    const params = new URLSearchParams(window.location.search);
                    const res = await fetch(`/dashboard/stats?${params.toString()}`, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();

                    // Flash changed cards
                    for (const key of ['pendingTransfers', 'changedCompanies', 'upcomingVisits', 'followUps', 'kpiWon', 'winRate', 'kpiNew', 'kpiPipe']) {
                        if (data[key] !== this.stats[key]) {
                            this.flash = key;
                            setTimeout(() => { this.flash = null; }, 2000);
                        }
                    }

                    this.stats = data;
                } catch (e) {
                    console.warn('Dashboard polling error:', e);
                }
            },

            destroy() {
                if (this.interval) clearInterval(this.interval);
            }
        };
    }
    </script>

</x-app-layout>

