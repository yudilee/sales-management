<div class="flex items-center justify-end gap-2">
    <a href="{{ route('employees.edit', $row) }}" class="p-1.5 text-gray-400 hover:text-tosca-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
    </a>
    <form action="{{ route('employees.destroy', $row) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 transition-colors" {{ $row->id === auth()->id() ? 'disabled style=opacity:0.5' : '' }}>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </button>
    </form>
</div>
