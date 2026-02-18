<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Pending Transfers
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4 flex justify-between items-center">
                         <div class="text-sm text-gray-500 dark:text-gray-400">
                            Pending approval requests
                        </div>
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors text-sm font-medium">
                            Back to Dashboard
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm border-collapse">
                            <thead>
                                <tr class="bg-gray-900 text-gray-100 uppercase text-xs tracking-wider">
                                    <th class="px-4 py-3 rounded-tl-lg">Company ID</th>
                                    <th class="px-4 py-3">Company Name</th>
                                    <th class="px-4 py-3">Prospect ID</th>
                                    <th class="px-4 py-3">From</th>
                                    <th class="px-4 py-3">To</th>
                                    <th class="px-4 py-3">Requester</th>
                                    <th class="px-4 py-3">Reason</th>
                                    <th class="px-4 py-3 rounded-tr-lg text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700 bg-gray-800">
                                @forelse ($transfers as $transfer)
                                <tr class="hover:bg-gray-700/50 transition-colors">
                                    <td class="px-4 py-3 text-tosca-400 font-medium">
                                        <a href="{{ url('/company/show/'.$transfer->companyid) }}" class="hover:underline">{{ $transfer->companyid }}</a>
                                    </td>
                                    <td class="px-4 py-3 text-gray-300">{{ $transfer->compname }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 bg-tosca-900/30 text-tosca-300 rounded text-xs border border-tosca-700/50">
                                            {{ $transfer->prospectid }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-400">{{ $transfer->emplold }}</td>
                                    <td class="px-4 py-3 text-gray-400">{{ $transfer->emplnew }}</td>
                                    <td class="px-4 py-3 text-gray-400">{{ $transfer->requester }}</td>
                                    <td class="px-4 py-3 text-gray-400 italic">"{{ $transfer->ctype }}"</td>
                                    <td class="px-4 py-3 text-right space-x-2">
                                        @if(Auth::user()->mlevel == 7)
                                            <a href="{{ url('company/approveTransfer/'.$transfer->id) }}" onclick="return confirm('Are you sure you want to approve this transfer?')" class="inline-flex items-center px-3 py-1.5 bg-gray-200 text-gray-800 text-xs font-medium rounded hover:bg-gray-300 transition-colors">
                                                Approve
                                            </a>
                                        @elseif(Auth::user()->mlevel == 8)
                                            @if($transfer->approval1 == "")
                                                <a href="{{ url('company/approveTransfer1/'.$transfer->id) }}" onclick="return confirm('Are you sure you want to approve (Step 1)?')" class="inline-flex items-center px-3 py-1.5 bg-gray-200 text-gray-800 text-xs font-medium rounded hover:bg-gray-300 transition-colors">
                                                    Approve 1
                                                </a>
                                            @else
                                                <a href="{{ url('company/approveTransfer2/'.$transfer->id) }}" onclick="return confirm('Are you sure you want to final approve?')" class="inline-flex items-center px-3 py-1.5 bg-tosca-600 text-white text-xs font-medium rounded hover:bg-tosca-700 transition-colors shadow-lg shadow-tosca-600/20">
                                                    ✓ Approve 2
                                                </a>
                                            @endif
                                        @endif
                                        <a href="{{ url('company/rejectTransfer/'.$transfer->id) }}" onclick="return confirm('Are you sure you want to reject this transfer?')" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 transition-colors shadow-lg shadow-red-600/20">
                                            × Reject
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                        No pending transfers found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $transfers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
