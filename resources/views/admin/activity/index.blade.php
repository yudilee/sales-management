<x-app-layout>
    <x-slot name="header">Activity Logs</x-slot>

    {{-- Filters --}}
    <div class="section-card mb-6">
        <div class="section-header">
            <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
            </div>
            <h3>Filters</h3>
        </div>
        <div class="section-body">
            <form method="GET" action="{{ route('admin.activity') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Action</label>
                    <select name="action" class="w-full rounded-lg border-gray-300 text-sm focus:ring-tosca-500 focus:border-tosca-500">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Model Type</label>
                    <select name="type" class="w-full rounded-lg border-gray-300 text-sm focus:ring-tosca-500 focus:border-tosca-500">
                        <option value="">All Types</option>
                        @foreach($modelTypes as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">User</label>
                    <input type="text" name="user" value="{{ request('user') }}" placeholder="Search user..." class="w-full rounded-lg border-gray-300 text-sm focus:ring-tosca-500 focus:border-tosca-500">
                </div>
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Date</label>
                    <input type="date" name="date" value="{{ request('date') }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-tosca-500 focus:border-tosca-500">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-tosca-600 text-white rounded-lg text-sm hover:bg-tosca-700 transition">Filter</button>
                    <a href="{{ route('admin.activity') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Activity Log Table --}}
    <div class="section-card">
        <div class="section-header">
            <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h3>Activity Log</h3>
            <span class="text-xs text-gray-400 ml-auto">{{ $logs->total() }} entries</span>
        </div>
        <div class="section-body overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="whitespace-nowrap text-xs text-gray-500">{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td class="font-medium">{{ $log->user_name }}</td>
                        <td>
                            @php
                                $colors = [
                                    'created' => 'bg-green-100 text-green-700',
                                    'updated' => 'bg-blue-100 text-blue-700',
                                    'deleted' => 'bg-red-100 text-red-700',
                                    'approved' => 'bg-emerald-100 text-emerald-700',
                                    'rejected' => 'bg-rose-100 text-rose-700',
                                    'login' => 'bg-cyan-100 text-cyan-700',
                                    'logout' => 'bg-gray-100 text-gray-700',
                                    'terminated' => 'bg-orange-100 text-orange-700',
                                ];
                                $color = $colors[$log->action] ?? 'bg-gray-100 text-gray-600';
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                {{ ucfirst($log->action) }}
                            </span>
                        </td>
                        <td class="text-sm text-gray-600">{{ $log->model_type ?? '—' }}</td>
                        <td class="text-sm max-w-xs truncate" title="{{ $log->description }}">{{ $log->description ?? '—' }}</td>
                        <td class="text-xs text-gray-400 font-mono">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-400 py-8">No activity logs yet</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $logs->withQueryString()->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
