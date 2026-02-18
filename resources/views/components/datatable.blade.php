@props([
    'columns' => [],
    'rows' => [],
    'sortCol' => '',
    'sortDir' => 'asc',
    'searchable' => true,
    'exportable' => false,
    'card' => true,
    'uniqueId' => 'dt_' . md5(request()->fullUrl()),
])

<div x-data="datatable('{{ $uniqueId }}', @js($columns))" x-cloak class="space-y-4">
    
    {{-- Top Toolbar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
        {{-- Search --}}
        @if($searchable)
        <div class="relative max-w-sm w-full">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input type="text" 
                   x-model.debounce.500ms="search" 
                   @input="performSearch"
                   placeholder="Search..." 
                   class="block w-full pl-10 pr-3 py-2 border border-gray-200 dark:border-gray-700 rounded-xl leading-5 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-tosca-500 focus:border-tosca-500 sm:text-sm transition-colors">
        </div>
        @else
        <div></div> {{-- Spacer --}}
        @endif

        <div class="flex items-center gap-2">
            {{-- Column Visibility --}}
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" type="button" class="btn btn-secondary text-sm py-2">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                    </svg>
                    <span>Columns</span>
                </button>

                <div x-show="open" @click.outside="open = false" 
                     class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-xl bg-white dark:bg-gray-800 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none border border-gray-100 dark:border-gray-700"
                     style="display: none;">
                    <div class="p-2 space-y-1">
                        <template x-for="col in config.columns" :key="col.key">
                            <label class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                                <input type="checkbox" x-model="col.visible" @change="saveConfig" class="rounded border-gray-300 text-tosca-600 focus:ring-tosca-500 bg-gray-100 dark:bg-gray-900 dark:border-gray-600">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-200" x-text="col.label"></span>
                            </label>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Slot for extra buttons --}}
            {{ $buttons ?? '' }}
        </div>
    </div>

    {{-- Table --}}
    <div class="{{ $card ? 'bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700' : '' }} overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <template x-for="col in config.columns" :key="col.key">
                            <th x-show="col.visible" 
                                class="px-6 py-4 whitespace-nowrap group select-none relative" 
                                :class="{'cursor-pointer hover:text-white transition-colors': col.sortable}"
                                @click="col.sortable ? sortBy(col.key) : null">
                                <div class="flex items-center gap-1">
                                    <span x-text="col.label"></span>
                                    <template x-if="col.sortable">
                                        <div class="flex flex-col text-[10px] leading-3 opacity-50 group-hover:opacity-100 transition-opacity">
                                            <i class="fas fa-chevron-up" :class="currentSort.col === col.key && currentSort.dir === 'asc' ? 'text-tosca-400' : ''"></i>
                                            <svg class="w-3 h-3 transition-transform duration-200" 
                                                 :class="{
                                                     'text-tosca-400': currentSort.col === col.key,
                                                     'rotate-180': currentSort.col === col.key && currentSort.dir === 'desc',
                                                     'opacity-30': currentSort.col !== col.key
                                                 }"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </template>
                                </div>
                            </th>
                        </template>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            @foreach($columns as $col)
                                <td x-show="config.columns.find(c => c.key === '{{ $col['key'] }}').visible">
                                    @if(isset($col['view']))
                                        @include($col['view'], ['row' => $row])
                                    @elseif(isset($col['component']))
                                        <x-dynamic-component :component="$col['component']" :row="$row" />
                                    @elseif(isset($col['format']))
                                         {{-- Simple formatter --}}
                                         @if($col['format'] === 'currency')
                                            {{ number_format(data_get($row, $col['key']), 0) }}
                                         @elseif($col['format'] === 'date')
                                            {{ data_get($row, $col['key']) ? date('d M Y', strtotime(data_get($row, $col['key']))) : '-' }}
                                         @else
                                            {{ data_get($row, $col['key']) }}
                                         @endif
                                    @else
                                        {{ data_get($row, $col['key']) }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td :colspan="config.columns.filter(c => c.visible).length" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <p>No records found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($rows->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
            {{ $rows->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('datatable', (id, initialColumns) => ({
                id: id,
                search: new URLSearchParams(window.location.search).get('search') || '',
                currentSort: {
                    col: new URLSearchParams(window.location.search).get('sort') || '{{ $sortCol }}',
                    dir: new URLSearchParams(window.location.search).get('dir') || '{{ $sortDir }}'
                },
                config: {
                    columns: initialColumns.map(col => ({
                        ...col,
                        visible: true 
                    }))
                },

                init() {
                    this.loadConfig();
                    
                    // Watch for column visibility changes
                    this.$watch('config.columns', () => {
                        this.saveConfig();
                    });
                },

                loadConfig() {
                    const saved = localStorage.getItem(this.id);
                    if (saved) {
                        try {
                            const parsed = JSON.parse(saved);
                            // Merge saved visibility with current columns
                            this.config.columns = this.config.columns.map(col => {
                                const savedCol = parsed.columns.find(c => c.key === col.key);
                                return savedCol ? { ...col, visible: savedCol.visible } : col;
                            });
                        } catch (e) {
                            console.error('Failed to load table config', e);
                        }
                    }
                },

                saveConfig() {
                    localStorage.setItem(this.id, JSON.stringify({
                        columns: this.config.columns.map(c => ({ key: c.key, visible: c.visible }))
                    }));
                },

                sortBy(key) {
                    if (this.currentSort.col === key) {
                        this.currentSort.dir = this.currentSort.dir === 'asc' ? 'desc' : 'asc';
                    } else {
                        this.currentSort.col = key;
                        this.currentSort.dir = 'asc';
                    }
                    this.updateUrl();
                },

                performSearch() {
                    this.updateUrl();
                },

                updateUrl() {
                    const params = new URLSearchParams(window.location.search);
                    
                    if (this.search) params.set('search', this.search);
                    else params.delete('search');

                    if (this.currentSort.col) {
                        params.set('sort', this.currentSort.col);
                        params.set('dir', this.currentSort.dir);
                    }
                    
                    // Reset pagination when searching
                    if (this.search !== '{{ request('search') }}') {
                        params.delete('page');
                    }

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                }
            }));
        });
    </script>
</div>
