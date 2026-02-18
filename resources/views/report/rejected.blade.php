<x-app-layout>
    <div class="space-y-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Company Rejected Report</h2>

        <!-- Rejected Transfers -->
        <div class="space-y-4">
            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200">Rejected Transfers</h3>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 font-medium border-b border-gray-100 dark:border-gray-700">
                            <tr>
                                <th class="px-6 py-4">Company</th>
                                <th class="px-6 py-4">Target Salesman</th>
                                <th class="px-6 py-4">Rejection Date</th>
                                <th class="px-6 py-4">Reason</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($rejectedTransfers as $transfer)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $transfer->compname }}</td>
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $transfer->new_salesman }}</td>
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $transfer->dapprove1 }}</td>
                                    <td class="px-6 py-4 text-red-600">Rejected</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">No rejected transfers found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Rejected Edits -->
        <div class="space-y-4">
            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200">Rejected Data Changes</h3>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 font-medium border-b border-gray-100 dark:border-gray-700">
                            <tr>
                                <th class="px-6 py-4">Company</th>
                                <th class="px-6 py-4">Rejection Date</th>
                                <th class="px-6 py-4">Reason</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($rejectedEdits as $edit)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $edit->compname }}</td>
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $edit->modtime }}</td>
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $edit->creason }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-gray-500">No rejected edits found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
