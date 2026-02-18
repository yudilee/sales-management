<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Approve Change Data') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Approve Change Data for : {{$data->companyid}} - {{$data->compname}}</h3>
                    
                    <form method="POST" action="{{ url('/company/updateApproveEdit') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{$data->id}}"/>

                        <div class="mb-4">
                            <label for="reason_approve" class="block text-sm font-medium text-gray-700">Reason Approve</label>
                            <textarea id="reason_approve" name="reason_approve" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter Reason Approve">{{ old('reason_approve') }}</textarea>
                            @error('reason_approve')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Cancel</a>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
