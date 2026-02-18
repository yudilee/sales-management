<x-app-layout>
    {{-- Remove default header slot --}}
    <x-slot name="header"></x-slot>

    <div class="py-12">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="section-card">
                <div class="section-header justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3>Visit History</h3>
                    </div>
                    {{-- Optional: Back button could go here if needed, but keeping it clean for now --}}
                </div>

                <div class="section-body">
                    <x-datatable
                        :columns="[
                            ['key' => 'datevisit', 'label' => 'Date', 'sortable' => true, 'view' => 'visit.cols.date'],
                            ['key' => 'compname', 'label' => 'Company', 'sortable' => true],
                            ['key' => 'prospectid', 'label' => 'Prospect ID', 'sortable' => true, 'view' => 'visit.cols.prospect'],
                            ['key' => 'fprogress', 'label' => 'Progress', 'sortable' => false, 'view' => 'visit.cols.progress'],
                            ['key' => 'memovisit', 'label' => 'Memo', 'sortable' => false],
                            ['key' => 'salesman', 'label' => 'Salesman', 'sortable' => true],
                            ['key' => 'action', 'label' => 'Action', 'sortable' => false, 'view' => 'visit.cols.actions'],
                        ]"
                        :rows="$visits"
                        :sort-col="request('sort', 'datevisit')"
                        :sort-dir="request('dir', 'desc')"
                        :card="false"
                    />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
