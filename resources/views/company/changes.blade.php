<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Company Data Changes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4 flex justify-between items-center">
                         <div class="text-sm text-gray-500 dark:text-gray-400">
                            Modifications pending review
                        </div>
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors text-sm font-medium">
                            Back to Dashboard
                        </a>
                    </div>

                    <x-datatable
                        :columns="[
                            ['key' => 'companyid', 'label' => 'Company ID', 'sortable' => true, 'view' => 'company.changes.cols.id'],
                            ['key' => 'compname', 'label' => 'Company Name', 'sortable' => true],
                            ['key' => 'salesman', 'label' => 'Sales Name', 'sortable' => true, 'view' => 'company.changes.cols.salesman'],
                            ['key' => 'changed_by', 'label' => 'Changed By', 'sortable' => true, 'view' => 'company.changes.cols.changed_by'],
                            ['key' => 'action', 'label' => 'Action', 'sortable' => false, 'view' => 'company.changes.cols.actions'],
                        ]"
                        :rows="$changes"
                        :sort-col="request('sort', 'id')"
                        :sort-dir="request('dir', 'desc')"
                    />
                    {{-- Pagination handled by component --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
