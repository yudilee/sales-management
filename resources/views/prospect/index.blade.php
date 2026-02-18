<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    {{-- Filter Summary --}}
                    <div class="mb-4 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            Showing data from <strong>{{ date('d M Y', strtotime($dateFrom)) }}</strong> to <strong>{{ date('d M Y', strtotime($dateTo)) }}</strong>
                        </div>
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors text-sm font-medium">
                            Back to Dashboard
                        </a>
                    </div>

                    {{-- Data Table --}}
                    <div class="overflow-x-auto">
                        <table class="data-table w-full text-left text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                    <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Company Name</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Prospect ID</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Status</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Salesman</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Created Date</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">Delivery Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($prospects as $prospect)
                                @php
                                    $statusLabels = [
                                        '1' => 'Sales Inquiry', '2' => 'Sales Quotation', '3' => 'Sales Order',
                                        '4' => 'Credit Confirm', '5' => 'Order Confirm', '6' => 'Car Delivery',
                                        '7' => 'Sales Invoice', '8' => 'Last Payment', '9' => 'Lost Sales'
                                    ];
                                    $statusColors = [
                                        '1' => 'bg-teal-100 text-teal-800', '2' => 'bg-blue-100 text-blue-800',
                                        '3' => 'bg-indigo-100 text-indigo-800', '4' => 'bg-purple-100 text-purple-800',
                                        '5' => 'bg-violet-100 text-violet-800', '6' => 'bg-emerald-100 text-emerald-800',
                                        '7' => 'bg-green-100 text-green-800', '8' => 'bg-green-100 text-green-800',
                                        '9' => 'bg-red-100 text-red-800'
                                    ];
                                    $pStatus = $statusLabels[$prospect->status] ?? 'Unknown';
                                    $pColor = $statusColors[$prospect->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <td class="px-4 py-3">
                                        <a href="{{ url('/company/show/'.$prospect->codeid) }}" class="font-medium text-tosca-600 hover:text-tosca-500">
                                            {{ $prospect->compname }}
                                        </a>
                                        <div class="text-xs text-gray-500">{{ $prospect->city }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ url('/visit/show/'.$prospect->prospectid) }}" class="text-tosca-600 hover:text-tosca-500">
                                            {{ $prospect->prospectid }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pColor }}">
                                            {{ $pStatus }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $prospect->employeeid }}</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                        {{ $prospect->cretime ? date('d M Y', strtotime($prospect->cretime)) : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                        {{ $prospect->stdate6 ? date('d M Y', strtotime($prospect->stdate6)) : '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        No prospects found for this period.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $prospects->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
