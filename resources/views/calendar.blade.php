<x-app-layout>
    <x-slot name="header">
        Calendar
    </x-slot>

    {{-- Legend --}}
    <div class="section-card mb-4">
        <div class="px-5 py-3 flex items-center gap-6 text-sm">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                <span class="text-gray-600 dark:text-gray-300">Scheduled Visit</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <span class="text-gray-600 dark:text-gray-300">Completed Visit</span>
            </div>
            <div class="ml-auto flex items-center gap-4">
                <div class="text-xs text-gray-400">Click an event to view details</div>
                @if(Auth::user()->calendar_token)
                    <a href="{{ route('calendar.feed', Auth::user()->calendar_token) }}" 
                       class="flex items-center gap-2 px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-medium hover:bg-indigo-100 dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50 transition-colors"
                       target="_blank">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Subscribe to Calendar
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Calendar Container --}}
    <div class="section-card">
        <div id="calendar" class="p-4"></div>
    </div>

    {{-- FullCalendar CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

    <style>
        /* Calendar theme overrides */
        .fc {
            --fc-border-color: #e5e7eb;
            --fc-button-bg-color: #0A665D;
            --fc-button-border-color: #0A665D;
            --fc-button-hover-bg-color: #058173;
            --fc-button-hover-border-color: #058173;
            --fc-button-active-bg-color: #05c8ad;
            --fc-button-active-border-color: #05c8ad;
            --fc-today-bg-color: #f0fdfa;
            font-family: 'Inter', sans-serif;
        }
        .fc .fc-toolbar-title {
            font-size: 1.2rem;
            font-weight: 600;
        }
        .fc .fc-daygrid-day-number {
            font-size: 0.8rem;
            padding: 4px 8px;
        }
        .fc .fc-event {
            border-radius: 6px;
            padding: 2px 6px;
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
        }
        .fc .fc-event:hover {
            opacity: 0.85;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .fc .fc-col-header-cell {
            background: #f9fafb;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 8px 0;
        }
        .fc .fc-button {
            border-radius: 8px !important;
            font-size: 0.8rem;
            font-weight: 500;
            padding: 6px 14px;
        }
        .fc .fc-button-group > .fc-button {
            border-radius: 0 !important;
        }
        .fc .fc-button-group > .fc-button:first-child {
            border-radius: 8px 0 0 8px !important;
        }
        .fc .fc-button-group > .fc-button:last-child {
            border-radius: 0 8px 8px 0 !important;
        }

        /* Dark mode */
        .dark .fc {
            --fc-border-color: #374151;
            --fc-page-bg-color: #1f2937;
            --fc-neutral-bg-color: #111827;
            --fc-today-bg-color: rgba(5, 200, 173, 0.1);
        }
        .dark .fc .fc-col-header-cell {
            background: #111827;
            color: #9ca3af;
        }
        .dark .fc .fc-daygrid-day-number {
            color: #d1d5db;
        }
        .dark .fc .fc-toolbar-title {
            color: #f3f4f6;
        }
        .cursor-move {
            cursor: move !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                events: {
                    url: '/calendar/events',
                    failure: function() {
                        alert('Failed to load events');
                    }
                },
                eventClick: function(info) {
                    if (info.event.url) {
                        info.jsEvent.preventDefault();
                        window.location.href = info.event.url;
                    }
                },
                dateClick: function(info) {
                    // Could navigate to add visit form with pre-filled date
                },
                eventDrop: function(info) {
                    if (!confirm("Reschedule '" + info.event.title + "' to " + info.event.start.toLocaleDateString() + "?")) {
                        info.revert();
                        return;
                    }

                    fetch('/calendar/update', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            id: info.event.id,
                            start: info.event.startStr
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            // Optional: Show toast
                            console.log('Event updated');
                        } else {
                            alert('Update failed');
                            info.revert();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        info.revert();
                    });
                },
                eventClassNames: function(arg) {
                    if (arg.event.extendedProps.type === 'scheduled') {
                        return ['cursor-move']; // Add cursor hint
                    }
                    return [];
                },
                editable: false, // Default false, verify per event
                eventAllow: function(dropInfo, draggedEvent) {
                    // Only allow dragging scheduled events
                    return draggedEvent.extendedProps.type === 'scheduled';
                },
                height: 'auto',
                dayMaxEvents: 3,
                eventDisplay: 'block',
                nowIndicator: true,
                navLinks: true,
                selectable: false,
            });
            calendar.render();
        });
    </script>
</x-app-layout>
