<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Edit Product: {{ $product->name }}</h2>
            <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors text-sm font-medium">
                &larr; Back to List
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="code" value="Product Code" />
                    <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code', $product->code)" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('code')" />
                </div>

                <div>
                    <x-input-label for="name" value="Product Name" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $product->name)" required />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="category" value="Category" />
                        <x-text-input id="category" name="category" type="text" class="mt-1 block w-full" :value="old('category', $product->category)" />
                        <x-input-error class="mt-2" :messages="$errors->get('category')" />
                    </div>

                    <div>
                        <x-input-label for="price" value="Price" />
                        <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 block w-full" :value="old('price', $product->price)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('price')" />
                    </div>
                </div>
                
                <div class="flex items-center gap-2">
                     <input type="hidden" name="is_active" value="0">
                     <input id="is_active" name="is_active" type="checkbox" value="1" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-tosca-600 shadow-sm focus:ring-tosca-500 dark:focus:ring-tosca-600" {{ $product->is_active ? 'checked' : '' }}>
                     <label for="is_active" class="text-sm text-gray-700 dark:text-gray-300">Active Status</label>
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>Update Product</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
