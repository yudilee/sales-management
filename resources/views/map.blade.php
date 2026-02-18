<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customer Map') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="mapApp()">
            {{-- Filters & Controls --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg mb-4 p-4">
                <div class="flex items-center justify-between flex-wrap gap-3 mb-3">
                    <div class="flex items-center gap-3">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100">🗺️ Visit Locations</h3>
                        <span id="markerCount" class="text-sm px-2 py-0.5 bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300 rounded-full font-medium">Loading...</span>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="flex items-center gap-1 text-xs text-gray-500"><span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span>Scheduled</span>
                        <span class="flex items-center gap-1 text-xs text-gray-500"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>Completed</span>
                        <span class="flex items-center gap-1 text-xs text-gray-500"><span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>Today</span>
                    </div>
                </div>

                {{-- Filter Row --}}
                <div class="flex items-end gap-3 flex-wrap">
                    {{-- Salesman Filter --}}
                    @if(Auth::user()->mlevel > 4)
                    <div class="flex-1 min-w-[180px]">
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Salesman</label>
                        <select x-model="filters.salesman" @change="reloadMarkers()"
                                class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Salesmen</option>
                            @foreach($salesmen as $s)
                                <option value="{{ $s->employeeid }}">{{ $s->firstname }} {{ $s->midname }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    {{-- Date Range --}}
                    <div class="min-w-[140px]">
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">From</label>
                        <input type="date" x-model="filters.from" @change="reloadMarkers()"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="min-w-[140px]">
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">To</label>
                        <input type="date" x-model="filters.to" @change="reloadMarkers()"
                               class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- View Mode Toggle --}}
                    <div class="flex gap-1 bg-gray-100 dark:bg-gray-700 rounded-lg p-0.5">
                        <button @click="setView('markers')" :class="viewMode === 'markers' ? 'bg-white dark:bg-gray-600 shadow-sm' : ''"
                                class="px-3 py-1.5 text-xs font-medium rounded-md transition-all">
                            📍 Markers
                        </button>
                        <button @click="setView('heat')" :class="viewMode === 'heat' ? 'bg-white dark:bg-gray-600 shadow-sm' : ''"
                                class="px-3 py-1.5 text-xs font-medium rounded-md transition-all">
                            🔥 Heatmap
                        </button>
                    </div>

                    {{-- Reset --}}
                    <button @click="resetFilters()" class="px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        ↺ Reset
                    </button>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-3 text-center">
                    <p class="text-2xl font-bold text-indigo-600" x-text="stats.total">0</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Total Visits</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-3 text-center">
                    <p class="text-2xl font-bold text-emerald-600" x-text="stats.companies">0</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Companies</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-3 text-center">
                    <p class="text-2xl font-bold text-blue-600" x-text="stats.salesmen">0</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Salesmen</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-3 text-center">
                    <p class="text-2xl font-bold text-amber-600" x-text="stats.today">0</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Today</p>
                </div>
            </div>

            {{-- Map --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden relative" style="height: 550px;">
                <div id="map" style="width: 100%; height: 100%;"></div>

                {{-- Route Planner Panel (slides in from right) --}}
                <div x-show="routePanel" x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                     class="absolute top-0 right-0 w-80 h-full bg-white dark:bg-gray-800 border-l border-gray-200 dark:border-gray-700 shadow-xl z-[1000] overflow-y-auto">
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-bold text-gray-800 dark:text-gray-100">📍 Route Planner</h4>
                            <button @click="routePanel = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Click markers on the map to add stops, then open in Google Maps for navigation.</p>

                        <div class="space-y-2 mb-4">
                            <template x-for="(stop, idx) in routeStops" :key="idx">
                                <div class="flex items-center gap-2 p-2 bg-gray-50 dark:bg-gray-700 rounded-lg text-sm">
                                    <span class="w-5 h-5 bg-indigo-500 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0" x-text="idx + 1"></span>
                                    <span class="flex-1 truncate" x-text="stop.company"></span>
                                    <button @click="removeStop(idx)" class="text-red-400 hover:text-red-600 text-xs">✕</button>
                                </div>
                            </template>
                        </div>

                        <template x-if="routeStops.length === 0">
                            <p class="text-sm text-gray-400 text-center py-4">No stops added yet</p>
                        </template>

                        <template x-if="routeStops.length >= 2">
                            <div class="space-y-2">
                                <button @click="openGoogleMapsRoute()" class="w-full py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                    🧭 Open in Google Maps
                                </button>
                                <button @click="routeStops = []" class="w-full py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg text-sm font-medium hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors">
                                    Clear All
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Bottom Actions --}}
            <div class="flex items-center justify-between mt-4">
                <button @click="routePanel = !routePanel" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    Route Planner
                    <span x-show="routeStops.length > 0" class="bg-white text-indigo-600 px-1.5 py-0.5 rounded-full text-xs font-bold" x-text="routeStops.length"></span>
                </button>
                <div class="text-xs text-gray-400 dark:text-gray-500">
                    Data from the last 3 months • <span x-text="lastUpdated"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Leaflet CSS/JS + MarkerCluster --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>

    <style>
        .marker-cluster-small { background-color: rgba(59, 130, 246, 0.3) !important; }
        .marker-cluster-small div { background-color: rgba(59, 130, 246, 0.7) !important; color: white !important; }
        .marker-cluster-medium { background-color: rgba(16, 185, 129, 0.3) !important; }
        .marker-cluster-medium div { background-color: rgba(16, 185, 129, 0.7) !important; color: white !important; }
        .marker-cluster-large { background-color: rgba(245, 158, 11, 0.3) !important; }
        .marker-cluster-large div { background-color: rgba(245, 158, 11, 0.7) !important; color: white !important; }
    </style>

    <script>
        function mapApp() {
            return {
                map: null,
                clusterGroup: null,
                heatLayer: null,
                allData: [],
                viewMode: 'markers',
                routePanel: false,
                routeStops: [],
                lastUpdated: '',
                filters: {
                    salesman: '',
                    from: '',
                    to: ''
                },
                stats: { total: 0, companies: 0, salesmen: 0, today: 0 },

                init() {
                    this.map = L.map('map').setView([-6.2, 106.8], 10);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap',
                        maxZoom: 18
                    }).addTo(this.map);

                    this.clusterGroup = L.markerClusterGroup({
                        maxClusterRadius: 40,
                        spiderfyOnMaxZoom: true,
                        showCoverageOnHover: false
                    });
                    this.map.addLayer(this.clusterGroup);

                    this.loadMarkers();
                },

                loadMarkers() {
                    const params = new URLSearchParams();
                    if (this.filters.salesman) params.set('salesman', this.filters.salesman);
                    if (this.filters.from) params.set('from', this.filters.from);
                    if (this.filters.to) params.set('to', this.filters.to);

                    fetch('/map/data?' + params.toString())
                        .then(r => r.json())
                        .then(data => {
                            this.allData = data;
                            this.renderMarkers();
                            this.updateStats();
                            this.lastUpdated = new Date().toLocaleTimeString();
                        })
                        .catch(err => console.error('Map data error:', err));
                },

                renderMarkers() {
                    this.clusterGroup.clearLayers();
                    if (this.heatLayer) {
                        this.map.removeLayer(this.heatLayer);
                        this.heatLayer = null;
                    }

                    const bounds = [];
                    const today = new Date().toISOString().split('T')[0];
                    const self = this;

                    if (this.viewMode === 'heat') {
                        const heatPoints = [];
                        this.allData.forEach(item => {
                            if (item.lat && item.lng && item.lat != 0 && item.lng != 0) {
                                heatPoints.push([parseFloat(item.lat), parseFloat(item.lng), 0.6]);
                                bounds.push([item.lat, item.lng]);
                            }
                        });
                        if (heatPoints.length > 0) {
                            this.heatLayer = L.heatLayer(heatPoints, {
                                radius: 25,
                                blur: 15,
                                maxZoom: 14,
                                gradient: { 0.2: '#3B82F6', 0.5: '#10B981', 0.8: '#F59E0B', 1: '#EF4444' }
                            }).addTo(this.map);
                        }
                    } else {
                        this.allData.forEach(item => {
                            if (item.lat && item.lng && item.lat != 0 && item.lng != 0) {
                                const isToday = item.date === today;
                                const color = isToday ? '#F59E0B' : (item.type === 'scheduled' ? '#3B82F6' : '#10B981');
                                const size = isToday ? 16 : 12;

                                const icon = L.divIcon({
                                    className: 'custom-marker',
                                    html: `<div style="background:${color};width:${size}px;height:${size}px;border-radius:50%;border:2px solid white;box-shadow:0 2px 6px rgba(0,0,0,0.3);cursor:pointer;${isToday ? 'animation:pulse 2s infinite;' : ''}"></div>`,
                                    iconSize: [size, size],
                                    iconAnchor: [size/2, size/2]
                                });

                                const marker = L.marker([item.lat, item.lng], { icon: icon });
                                marker.bindPopup(`
                                    <div style="min-width:200px;font-family:system-ui;">
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">${item.company}</div>
                                        <div style="font-size:12px;color:#666;margin-bottom:6px;">
                                            📅 ${item.date} &nbsp;|&nbsp; 👤 ${item.salesman}
                                        </div>
                                        ${item.address ? '<div style="font-size:11px;color:#999;margin-bottom:6px;">📍 ' + item.address + '</div>' : ''}
                                        <div style="display:flex;gap:8px;">
                                            <a href="/visit/show/${item.prospect_id}" style="font-size:12px;color:#4F46E5;text-decoration:none;">View Details →</a>
                                            <a href="https://maps.google.com/maps?q=${item.lat},${item.lng}" target="_blank" style="font-size:12px;color:#059669;text-decoration:none;">Google Maps ↗</a>
                                        </div>
                                        <button onclick="window.dispatchEvent(new CustomEvent('add-stop', {detail: {company: '${item.company.replace(/'/g, "\\'")}', lat: ${item.lat}, lng: ${item.lng}}}))"
                                                style="margin-top:8px;width:100%;padding:4px 8px;background:#4F46E5;color:white;border:none;border-radius:6px;font-size:11px;cursor:pointer;">
                                            ➕ Add to Route
                                        </button>
                                    </div>
                                `);

                                this.clusterGroup.addLayer(marker);
                                bounds.push([item.lat, item.lng]);
                            }
                        });
                    }

                    document.getElementById('markerCount').textContent = bounds.length + ' locations';

                    if (bounds.length > 0) {
                        this.map.fitBounds(bounds, { padding: [40, 40] });
                    }

                    // Listen for route stop additions from popup buttons
                    window.addEventListener('add-stop', (e) => {
                        const stop = e.detail;
                        if (!this.routeStops.find(s => s.lat === stop.lat && s.lng === stop.lng)) {
                            this.routeStops.push(stop);
                            this.routePanel = true;
                        }
                    });
                },

                updateStats() {
                    const today = new Date().toISOString().split('T')[0];
                    const companies = new Set();
                    const salesmen = new Set();
                    let todayCount = 0;

                    this.allData.forEach(item => {
                        if (item.lat && item.lng && item.lat != 0 && item.lng != 0) {
                            companies.add(item.company);
                            salesmen.add(item.salesman);
                            if (item.date === today) todayCount++;
                        }
                    });

                    this.stats = {
                        total: this.allData.filter(i => i.lat && i.lng && i.lat != 0 && i.lng != 0).length,
                        companies: companies.size,
                        salesmen: salesmen.size,
                        today: todayCount
                    };
                },

                reloadMarkers() {
                    this.loadMarkers();
                },

                setView(mode) {
                    this.viewMode = mode;
                    this.renderMarkers();
                },

                resetFilters() {
                    this.filters = { salesman: '', from: '', to: '' };
                    this.loadMarkers();
                },

                removeStop(idx) {
                    this.routeStops.splice(idx, 1);
                },

                openGoogleMapsRoute() {
                    if (this.routeStops.length < 2) return;
                    const origin = this.routeStops[0];
                    const dest = this.routeStops[this.routeStops.length - 1];
                    const waypoints = this.routeStops.slice(1, -1).map(s => `${s.lat},${s.lng}`).join('|');

                    let url = `https://www.google.com/maps/dir/?api=1&origin=${origin.lat},${origin.lng}&destination=${dest.lat},${dest.lng}`;
                    if (waypoints) url += `&waypoints=${waypoints}`;
                    url += '&travelmode=driving';

                    window.open(url, '_blank');
                }
            };
        }
    </script>

    <style>
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.3); opacity: 0.8; }
        }
    </style>
</x-app-layout>
