<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Edit Branch: {{ $branch->name }}</h2>
            <a href="{{ route('branches.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors text-sm font-medium">
                &larr; Back to List
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <form action="{{ route('branches.update', $branch) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" value="Branch Name" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $branch->name)" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="city" value="City" />
                    <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $branch->city)" />
                    <x-input-error class="mt-2" :messages="$errors->get('city')" />
                </div>

                <div>
                    <x-input-label for="phone" value="Phone Number" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $branch->phone)" />
                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                </div>

                <div>
                    <x-input-label for="address" value="Address" />
                    <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-tosca-500 dark:focus:border-tosca-600 focus:ring-tosca-500 dark:focus:ring-tosca-600 rounded-md shadow-sm">{{ old('address', $branch->address) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>
                
                <div class="flex items-center gap-2">
                     <input type="hidden" name="is_active" value="0">
                     <input id="is_active" name="is_active" type="checkbox" value="1" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-tosca-600 shadow-sm focus:ring-tosca-500 dark:focus:ring-tosca-600" {{ $branch->is_active ? 'checked' : '' }}>
                     <label for="is_active" class="text-sm text-gray-700 dark:text-gray-300">Active Status</label>
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>Update Branch</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
