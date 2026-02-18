<div class="flex justify-center">
    @if (!empty($row->latitude) && !empty($row->longitude))
        <a href="https://maps.google.com/maps?q={{$row->latitude}},{{$row->longitude}}" target="_blank" class="text-gray-400 hover:text-green-500 dark:text-gray-500 dark:hover:text-green-400 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </a>
    @endif
</div>
