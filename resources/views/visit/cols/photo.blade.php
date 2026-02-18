<div class="flex items-center gap-1 justify-center">
    @for ($i = 1; $i <= 5; $i++)
        @php $photoVar = 'foto_visit'.$i; @endphp
        @if (!empty($row->$photoVar))
            <a data-fslightbox="gallery-{{ $row->id }}" 
               href="{{ url('/visit/viewPhoto/'.$row->$photoVar) }}" 
               class="text-gray-400 hover:text-blue-500 dark:text-gray-500 dark:hover:text-blue-400 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </a>
        @endif
    @endfor
</div>
