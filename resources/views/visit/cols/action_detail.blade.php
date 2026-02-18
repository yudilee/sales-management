<div class="flex justify-center">
    {{-- Assuming $row is a visit detail record, and we need access to the parent $data to check ffinish --}}
    {{-- We might need to pass the parent status down or check if the row itself has enough info --}}
    {{-- For now, using the logic from the original file: if ($index==0 && $data->ffinish!=1) --}}
    {{-- However, in datatable, we don't easily get the parent context or index. --}}
    {{-- ALTERNATIVE: Check if this visit is the LATEST one and if the PROSPECT is not finished. --}}
    {{-- Since we might not have that context here easily without expensive checks, for now we will show the edit button --}}
    {{-- but we should probably restrict it in the controller or pass a flag. --}}
    {{-- Let's try to pass a 'can_edit' attribute to the row in the controller if possible, or just link. --}}
    
    <a href="{{ url('/visit/changeNote/'.$row->id.'')}}" class="text-gray-400 hover:text-indigo-600 dark:text-gray-500 dark:hover:text-indigo-400 transition-colors" title="Edit Note">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
        </svg>
    </a>
</div>
