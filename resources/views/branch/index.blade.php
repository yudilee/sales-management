<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Master Branches</h2>
            <a href="{{ route('branches.create') }}" class="px-4 py-2 bg-tosca-600 text-white rounded-xl hover:bg-tosca-700 transition-colors text-sm font-medium">
                Add Branch
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <x-datatable
                    :columns="[
                        ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                        ['key' => 'city', 'label' => 'City', 'sortable' => true],
                        ['key' => 'phone', 'label' => 'Phone', 'sortable' => false],
                        ['key' => 'status', 'label' => 'Status', 'sortable' => true, 'view' => 'branch.cols.status'],
                        ['key' => 'actions', 'label' => 'Actions', 'sortable' => false, 'view' => 'branch.cols.actions'],
                    ]"
                    :rows="$branches"
                    :sort-col="request('sort', 'name')"
                    :sort-dir="request('dir', 'asc')"
                >
                    <x-slot name="buttons">
                        <a href="{{ route('branches.create') }}" class="btn btn-approve">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Branch
                        </a>
                    </x-slot>
                </x-datatable>
            </div>
        </div>
    </div>
</x-app-layout>
