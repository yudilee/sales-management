<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="py-12">
        <div class="px-4 sm:px-6 lg:px-8 space-y-6">
            
            {{-- Header & Actions --}}
            <div class="flex flex-col sm:flex-row sm:items-end justify-start gap-4 sm:gap-8">
                <div>
                     <nav class="flex mb-1" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="{{ route('dashboard') }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                                </a>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                    <a href="{{ route('visits.index') }}" class="ml-1 text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 md:ml-2">Visits</a>
                                </div>
                            </li>
                            <li aria-current="page">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Details</span>
                                </div>
                            </li>
                        </ol>
                    </nav>

                    <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                        {{ $data->compname }}
                    </h2>
                    <p class="text-sm font-mono text-gray-500 dark:text-gray-400 mt-1">ID: {{ $data->prospectid }}</p>
                </div>
                
                <div class="flex items-center gap-2 pb-1">
                     @if ($data->ffinish==1 || $data->status==9)
                        <button class="btn btn-secondary cursor-not-allowed opacity-50" disabled>Change Data</button>
                        <button class="btn btn-secondary cursor-not-allowed opacity-50" disabled>Add Visit</button>
                     @else
                        <a href="{{ url('/visit/changeData/'.$data->prospectid.'')}}" class="btn btn-secondary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Change Data
                        </a>
                        @if ($data->employeeid==Auth::user()->employeeid || Auth::user()->mlevel==9)
                            <a href="{{ url('/visit/addVisit/'.$data->prospectid.'')}}" class="btn btn-primary">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Add Visit
                            </a>
                        @else
                            <button class="btn btn-secondary cursor-not-allowed opacity-50" disabled>Add Visit</button>
                        @endif
                     @endif
                </div>
            </div>

            {{-- Main Info Card --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Left Column: Details --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="section-card h-full">
                        <div class="section-header">
                            <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <h3>Salesman Activity</h3>
                            <div class="ml-auto">
                                <span class="badge {{ $data->status==9 ? 'badge-danger' : ($data->status==6 ? 'badge-success' : 'badge-tosca') }}">
                                    {{ $data->fprogress }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Company Details --}}
                                <div>
                                    <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Company Information</h4>
                                    <div class="space-y-3">
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Company Name</p>
                                            <p class="font-medium text-gray-900 dark:text-gray-100">{{ $data->compname }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Address</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100">{{ $data->address1 }}, {{ $data->city }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Contact</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100">
                                                Phone: {{ $data->workphone }}<br>
                                                @if(!empty($data->hpnumber))
                                                    Mobile: {{ $data->hpnumber }}
                                                    @php
                                                        $wa_number = preg_replace('/[^0-9]/', '', $data->hpnumber);
                                                        if(substr($wa_number, 0, 1) == '0') $wa_number = '62' . substr($wa_number, 1);
                                                        $wa_name = Auth::user()->firstname ?? Auth::user()->username;
                                                        $wa_message = "Halo {$data->contname}, saya {$wa_name} from Sales App";
                                                        $wa_url = "https://wa.me/{$wa_number}?text=" . urlencode($wa_message);
                                                    @endphp
                                                    @if(strlen($wa_number) > 5)
                                                        <a href="{{ $wa_url }}" target="_blank" class="align-middle inline-flex ml-1 text-green-500 hover:text-green-600">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.008-.57-.008-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                                        </a>
                                                    @endif
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Product & Note --}}
                                <div>
                                    <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Sales Details</h4>
                                    <div class="space-y-3">
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Product</p>
                                            <p class="font-medium text-gray-900 dark:text-gray-100">{{ $data->prodname }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Progress Note</p>
                                            <div class="text-sm text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg border border-gray-100 dark:border-gray-700">
                                                {!! nl2br(e($data->progress)) !!}
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Next Visit</p>
                                            <p class="font-medium text-tosca-600">{{ $data->dnxtvisit ? date('d M Y', strtotime($data->dnxtvisit)) : '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Timeline --}}
                <div class="lg:col-span-1">
                    <div class="section-card h-full">
                        <div class="section-header">
                            <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3>Milestones</h3>
                        </div>
                        <div class="p-6">
                            <div class="relative pl-4 border-l-2 border-gray-200 dark:border-gray-700 space-y-6">
                                @php
                                    $milestones = [
                                        ['label' => 'Sales Inquiry', 'date' => $data->stdate1],
                                        ['label' => 'Sales Quotation', 'date' => $data->stdate2],
                                        ['label' => 'Sales Order', 'date' => $data->stdate3],
                                        ['label' => 'Credit Confirm', 'date' => $data->stdate4],
                                        ['label' => 'Order Confirm', 'date' => $data->stdate5],
                                        ['label' => 'Car Delivery', 'date' => $data->stdate6],
                                        ['label' => 'Sales Invoice', 'date' => $data->stdate7],
                                        ['label' => 'Last Payment', 'date' => $data->stdate8],
                                        ['label' => 'Lost Sales', 'date' => $data->stdate9, 'is_lost' => true],
                                    ];
                                @endphp

                                @foreach ($milestones as $ms)
                                    @if($ms['date'])
                                        <div class="relative">
                                            <div class="absolute -left-[21px] top-1 w-3 h-3 rounded-full {{ isset($ms['is_lost']) ? 'bg-red-500' : 'bg-tosca-500' }} ring-4 ring-white dark:ring-gray-800"></div>
                                            <p class="text-xs font-semibold {{ isset($ms['is_lost']) ? 'text-red-600' : 'text-tosca-600' }} uppercase tracking-wider mb-0.5">{{ $ms['label'] }}</p>
                                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ date('d M Y', strtotime($ms['date'])) }}</p>
                                        </div>
                                    @endif
                                @endforeach

                                @if(collect($milestones)->every(fn($m) => !$m['date']))
                                    <p class="text-sm text-gray-500 italic">No milestones recorded yet.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Visit History List --}}
            <div class="section-card">
                <div class="section-header">
                     <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <h3>Visit History</h3>
                </div>
                <div class="section-body">
                    <x-datatable
                        :columns="[
                            ['key' => 'datevisit', 'label' => 'Visit Date', 'sortable' => true, 'format' => 'date'],
                            ['key' => 'fprogress', 'label' => 'Progress', 'sortable' => true],
                            ['key' => 'memovisit', 'label' => 'Note', 'sortable' => false],
                            ['key' => 'memosupv', 'label' => 'Supervisor Note', 'sortable' => false],
                            ['key' => 'media', 'label' => 'Media', 'sortable' => false, 'view' => 'visit.cols.media'],
                            ['key' => 'photo', 'label' => 'Photo', 'sortable' => false, 'view' => 'visit.cols.photo'],
                            ['key' => 'pdf', 'label' => 'PDF', 'sortable' => false, 'view' => 'visit.cols.pdf'],
                            ['key' => 'location', 'label' => 'Location', 'sortable' => false, 'view' => 'visit.cols.location'],
                            ['key' => 'action', 'label' => 'Action', 'sortable' => false, 'view' => 'visit.cols.action_detail'],
                        ]"
                        :rows="$datad"
                        :sort-col="'datevisit'"
                        :sort-dir="'desc'"
                        :searchable="true"
                        :card="false" 
                    />
                </div>
            </div>

        </div>
    </div>
    <script src="{{ asset('js/fslightbox.js') }}"></script>
</x-app-layout>
