<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Import Companies') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Instructions</h3>
                        <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                            <li>Download the template file first.</li>
                            <li>Fill in the company details. Column headers must remain unchanged.</li>
                            <li><b>Company ID</b> is optional. If left blank, it will be auto-generated later (not recommended for bulk consistency).</li>
                            <li><b>Company Name, Address, City</b> are required.</li>
                            <li>Re-upload the filled file here.</li>
                        </ul>
                        <div class="mt-3">
                            <a href="{{ route('import.template') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Download Template (CSV)
                            </a>
                        </div>
                    </div>

                    <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label for="file" class="block text-sm font-medium text-gray-700">Choose Excel/CSV File</label>
                            <input type="file" name="file" id="file" required accept=".csv, .xlsx, .xls" class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <p class="mt-1 text-sm text-gray-500">Supported formats: .xlsx, .xls, .csv</p>
                            @error('file')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-tosca-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-tosca-700 active:bg-tosca-900 focus:outline-none focus:border-tosca-900 focus:ring ring-tosca-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Import Companies
                            </button>
                            <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Cancel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
