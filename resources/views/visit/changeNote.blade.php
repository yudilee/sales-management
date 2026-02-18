<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Change Visit Note') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ url('/visit/updateNote') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{$data->id}}"/>
                        <input type="hidden" name="prospectid" value="{{$data->prospectid}}"/>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Prospect ID</label>
                                <input type="text" value="{{$data->prospectid}}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Product ID</label>
                                <input type="text" value="{{$data->prodname}}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Unit</label>
                                <input type="number" name="unit" value="{{$data->nunit}}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Visit Date</label>
                                <input type="text" name="visit_date" value="{{date('d-m-Y',strtotime($data->datevisit))}}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Progress</label>
                                <select name="fprogress" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm">
                                    @php
                                        $statuses = [
                                            1 => 'Sales Inquiry', 2 => 'Sales Quotation', 3 => 'Sales Order',
                                            4 => 'Credit Confirm', 5 => 'Order Confirm', 6 => 'Car Delivery',
                                            7 => 'Sales Invoice', 8 => 'Last Payment', 9 => 'Lost Sales', 10 => '**'
                                        ];
                                    @endphp
                                    @foreach($statuses as $key => $label)
                                        <option value="{{$key}}" {{ $data->fprogress == $key ? 'selected' : '' }}>{{$label}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Note</label>
                            @if (Auth::user()->mlevel<=3 || Auth::user()->mlevel==9)
                                <textarea name="note" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter Note">{{$data->memovisit}}</textarea>
                            @else
                                <textarea rows="3" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm">{{$data->memovisit}}</textarea>
                                <input type="hidden" name="note" value="{{$data->memovisit}}"/>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Supervisor Note</label>
                            @if (Auth::user()->mlevel==4 || Auth::user()->mlevel==9)
                                <textarea name="supervisor_note" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter Supervisor Note">{{$data->memosupv}}</textarea>
                            @else
                                <textarea rows="3" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm">{{$data->memosupv}}</textarea>
                                <input type="hidden" name="supervisor_note" value="{{$data->memosupv}}"/>
                            @endif
                        </div>

                        <div class="flex items-center gap-4">
                            <a href="{{ url('/visit/show/'.$data->prospectid.'') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Cancel</a>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
