<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Employee Management</h2>
            <a href="{{ route('employees.create') }}" class="px-4 py-2 bg-tosca-600 text-white rounded-xl hover:bg-tosca-700 transition-colors text-sm font-medium">
                Add Employee
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <x-datatable
                    :columns="[
                        ['key' => 'username', 'label' => 'Username', 'sortable' => true],
                        ['key' => 'firstname', 'label' => 'Name', 'sortable' => true, 'view' => null, 'format' => 'fullname'], 
                        ['key' => 'emailname', 'label' => 'Email', 'sortable' => true],
                        ['key' => 'role', 'label' => 'Role', 'sortable' => true, 'view' => 'employee.cols.role'],
                        ['key' => 'status', 'label' => 'Status', 'sortable' => true, 'view' => 'employee.cols.status'],
                        ['key' => 'actions', 'label' => 'Actions', 'sortable' => false, 'view' => 'employee.cols.actions'],
                    ]"
                    :rows="$employees"
                    :sort-col="request('sort', 'username')"
                    :sort-dir="request('dir', 'asc')"
                >
                    <x-slot name="buttons">
                        <a href="{{ route('employees.create') }}" class="btn btn-approve">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Employee
                        </a>
                    </x-slot>
                    
                    {{-- Custom override for fullname if not using view --}}
                    {{-- But let's use a simpler access or define a fullname accessor. 
                         For now, the component iterates. 'firstname' only shows first name. 
                         Let's add a fullname accessor to User model or just pass 'firstname' and name label. 
                         Actually, let's use a view for name/username combination or just simple fields. 
                         Let's just use 'firstname' for now or create a view for Name. --}}
                </x-datatable>
            </div>
        </div>
    </div>
</x-app-layout>
