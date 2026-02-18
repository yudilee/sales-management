<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Schedule Next Visit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ url('/visit/updateData') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{$data->prospectid}}"/>
                        
                        <div class="mb-4">
                            <label for="next_visit" class="block text-sm font-medium text-gray-700">Next Visit (DD-MM-YYYY)</label>
                            @if (is_null($data->dnxtvisit))
                                <input type="text" id="next_visit" name="next_visit" maxlength="10" value="{{date('d-m-Y',strtotime($nextvisit))}}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="DD-MM-YYYY">
                            @else
                                <input type="text" id="next_visit" name="next_visit" maxlength="10" value="{{date('d-m-Y',strtotime($data->dnxtvisit))}}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="DD-MM-YYYY">
                            @endif
                        </div>

                        @error('date_error')
                            <div class="mb-4 p-4 text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">
                                {{ $message }}
                            </div>
                        @enderror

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
