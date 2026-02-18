<x-app-layout>
    <div class="space-y-6">
        <x-datatable
            :columns="[
                ['key' => 'code', 'label' => 'Code', 'sortable' => true],
                ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'category', 'label' => 'Category', 'sortable' => false],
                ['key' => 'price', 'label' => 'Price', 'sortable' => false, 'view' => 'product.cols.price'],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true, 'view' => 'product.cols.status'],
                ['key' => 'actions', 'label' => 'Actions', 'sortable' => false, 'view' => 'product.cols.actions'],
            ]"
            :rows="$products"
            :sort-col="request('sort', 'name')"
            :sort-dir="request('dir', 'asc')"
        >
            <x-slot name="buttons">
                <a href="{{ route('products.create') }}" class="btn btn-approve">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Product
                </a>
            </x-slot>
        </x-datatable>
    </div>
</x-app-layout>
