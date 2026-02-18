<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Companies Transferable</h2>
            <p class="text-sm text-gray-500">Companies with no visits in the last 3 months.</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <x-datatable
                    :columns="[
                        ['key' => 'companyid', 'label' => 'Company ID', 'sortable' => true],
                        ['key' => 'compname', 'label' => 'Company Name', 'sortable' => true],
                        ['key' => 'city', 'label' => 'City', 'sortable' => true],
                        ['key' => 'salesman', 'label' => 'Current Salesman', 'sortable' => true],
                        ['key' => 'actions', 'label' => 'Actions', 'sortable' => false, 'view' => 'report.transferable.cols.actions'],
                    ]"
                    :rows="$companies"
                    :sort-col="request('sort', 'compname')"
                    :sort-dir="request('dir', 'asc')"
                />
            {{-- Pagination handled by component --}}
        </div>
    </div>
</x-app-layout>
