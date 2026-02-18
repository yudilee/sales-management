<x-app-layout>
    <x-slot name="header">
        Session Management
    </x-slot>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
        {{ session('error') }}
    </div>
    @endif

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Online Now</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $onlineNow }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <div class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse"></div>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Active in last 5 minutes</p>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Logins Today</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $todayLogins }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Sessions started today</p>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Active Users</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $activeUsersToday }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-tosca-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-tosca-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Unique users today</p>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Sessions</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalSessions }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">All tracked sessions</p>
        </div>
    </div>

    {{-- Device Breakdown --}}
    <div class="section-card mb-6">
        <div class="section-header">
            <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3>Device Breakdown</h3>
        </div>
        <div class="section-body">
            <div class="grid grid-cols-3 gap-4">
                <div class="text-center p-4 rounded-lg bg-gray-50">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-2xl font-bold text-gray-900">{{ $deviceBreakdown['desktop'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Desktop</p>
                </div>
                <div class="text-center p-4 rounded-lg bg-gray-50">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-2xl font-bold text-gray-900">{{ $deviceBreakdown['mobile'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Mobile</p>
                </div>
                <div class="text-center p-4 rounded-lg bg-gray-50">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-2xl font-bold text-gray-900">{{ $deviceBreakdown['tablet'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Tablet</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Sessions Table --}}
    <div class="section-card mb-6">
        <div class="section-header justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-tosca-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-tosca-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h3>Active Sessions</h3>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ url('/admin/sessions/terminate-all-others') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-reject" onclick="return confirm('Terminate all other sessions?')">
                        Terminate All Others
                    </button>
                </form>
            </div>
        </div>
        <div class="section-body overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Device</th>
                        <th>Browser</th>
                        <th>IP Address</th>
                        <th>Login At</th>
                        <th>Last Active</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sessions as $s)
                    @php
                        $isCurrent = $s->session_id === session()->getId();
                        $minutesAgo = $s->last_active_at ? $s->last_active_at->diffInMinutes(now()) : 999;
                        
                        if ($isCurrent) {
                            $status = 'Current';
                            $statusClass = 'bg-tosca-100 text-tosca-800';
                        } elseif ($minutesAgo <= 5) {
                            $status = 'Online';
                            $statusClass = 'bg-emerald-100 text-emerald-800';
                        } elseif ($minutesAgo <= 30) {
                            $status = 'Idle';
                            $statusClass = 'bg-amber-100 text-amber-800';
                        } else {
                            $status = 'Inactive';
                            $statusClass = 'bg-gray-100 text-gray-600';
                        }

                        $deviceIcon = match($s->device_type) {
                            'mobile' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
                            'tablet' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
                            default => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-tosca-600 flex items-center justify-center flex-shrink-0">
                                    <span class="text-xs font-semibold text-white">{{ strtoupper(substr($s->user->username ?? 'U', 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $s->user->firstname ?? $s->user->username ?? 'Unknown' }}</p>
                                    <p class="text-xs text-gray-500">{{ $s->user->username ?? '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $deviceIcon !!}</svg>
                                <span class="text-sm capitalize">{{ $s->device_type }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="text-sm text-gray-700">{{ $s->browser ?? '—' }}</span>
                            <span class="text-xs text-gray-400 block">{{ $s->platform ?? '' }}</span>
                        </td>
                        <td class="text-sm text-gray-600 font-mono">{{ $s->ip_address ?? '—' }}</td>
                        <td class="text-sm text-gray-500">{{ $s->login_at ? $s->login_at->format('d M Y H:i') : '—' }}</td>
                        <td class="text-sm text-gray-500">{{ $s->last_active_at ? $s->last_active_at->diffForHumans() : '—' }}</td>
                        <td>
                            <span class="badge {{ $statusClass }}">{{ $status }}</span>
                        </td>
                        <td>
                            @if(!$isCurrent)
                            <form method="POST" action="{{ url('/admin/sessions/terminate/' . $s->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-reject" onclick="return confirm('Terminate this session?')">
                                    ✕ Kill
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-gray-400 italic">Current</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-gray-400 py-8">No active sessions</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Cleanup --}}
    <div class="section-card mb-6">
        <div class="section-header">
            <div class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3>Cleanup Inactive Sessions</h3>
        </div>
        <div class="section-body">
            <form method="POST" action="{{ url('/admin/sessions/cleanup') }}" class="flex items-center gap-4">
                @csrf
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Remove sessions inactive for more than</label>
                    <input type="number" name="days" value="7" min="1" max="365"
                           class="w-20 rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm text-center">
                    <span class="text-sm text-gray-600">days</span>
                </div>
                <button type="submit" class="btn btn-approve" onclick="return confirm('Clean up inactive sessions?')">
                    Run Cleanup
                </button>
            </form>
        </div>
    </div>

</x-app-layout>
