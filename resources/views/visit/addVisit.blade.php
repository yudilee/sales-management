<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Visit Data') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ url('/visit/updateVisit') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{$data->prospectid}}"/>
                        
                        {{-- GPS Check-in --}}
                        <div class="col-span-1 md:col-span-2 mb-6" x-data="gpsCheckin()">
                            <div class="flex items-center gap-3 p-4 rounded-xl border transition-colors"
                                 :class="status === 'captured' ? 'bg-emerald-50 border-emerald-200 dark:bg-emerald-900/20 dark:border-emerald-800' : status === 'denied' ? 'bg-red-50 border-red-200 dark:bg-red-900/20 dark:border-red-800' : 'bg-amber-50 border-amber-200 dark:bg-amber-900/20 dark:border-amber-800'">
                                {{-- Status Icon --}}
                                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0"
                                     :class="status === 'captured' ? 'bg-emerald-100 dark:bg-emerald-800' : status === 'denied' ? 'bg-red-100 dark:bg-red-800' : 'bg-amber-100 dark:bg-amber-800'">
                                    <template x-if="status === 'captured'">
                                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </template>
                                    <template x-if="status === 'waiting'">
                                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-200 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </template>
                                    <template x-if="status === 'denied'">
                                        <svg class="w-5 h-5 text-red-600 dark:text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        </svg>
                                    </template>
                                </div>

                                {{-- Info --}}
                                <div class="flex-1">
                                    <p class="text-sm font-semibold" :class="status === 'captured' ? 'text-emerald-700 dark:text-emerald-400' : status === 'denied' ? 'text-red-700 dark:text-red-400' : 'text-amber-700 dark:text-amber-400'">
                                        <span x-show="status === 'captured'">📍 Location Captured</span>
                                        <span x-show="status === 'waiting'">⏳ Getting Location...</span>
                                        <span x-show="status === 'denied'">⚠️ Location Unavailable</span>
                                    </p>
                                    <div class="text-xs mt-0.5" :class="status === 'captured' ? 'text-emerald-600 dark:text-emerald-300' : status === 'denied' ? 'text-red-600 dark:text-red-300' : 'text-amber-600 dark:text-amber-300'">
                                        <div x-show="status === 'captured'">
                                            <span x-text="'Lat: ' + lat + ', Lng: ' + lng"></span>
                                            <div x-show="address" class="mt-1 flex items-start gap-1">
                                                <svg class="w-3 h-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                                <span x-text="address"></span>
                                            </div>
                                            <div x-show="loadingAddress" class="mt-1 animate-pulse">Fetching address...</div>
                                        </div>
                                        <span x-show="status === 'waiting'">Requesting GPS permission...</span>
                                        <span x-show="status === 'denied'" x-text="errorMsg"></span>
                                    </div>
                                </div>

                                {{-- Retry Button --}}
                                <button type="button" x-show="status !== 'waiting'" @click="getLocation()" 
                                        class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors"
                                        :class="status === 'captured' ? 'bg-emerald-200 text-emerald-700 hover:bg-emerald-300 dark:bg-emerald-700 dark:text-emerald-100 dark:hover:bg-emerald-600' : 'bg-red-200 text-red-700 hover:bg-red-300 dark:bg-red-700 dark:text-red-100 dark:hover:bg-red-600'">
                                    <span x-show="status === 'captured'">Refresh</span>
                                    <span x-show="status === 'denied'">Retry</span>
                                </button>
                            </div>
                            <input type="hidden" name="latitude" :value="lat">
                            <input type="hidden" name="longitude" :value="lng">
                            <input type="hidden" name="address" :value="address">
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product-ID</label>
                                <select name="id_product" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @foreach ($datad as $d)
                                        <option value="{{$d->productid}}" {{ $data->productid==$d->productid ? 'selected' : '' }}>{{$d->productid}} - {{$d->prodname}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Unit</label>
                                <input type="number" name="unit" value="{{ is_null($data->nunit) ? 1 : $data->nunit }}" {{ is_null($data->nunit) ? '' : 'disabled' }} class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>

                            <div x-data="{
                                    setDate(days) {
                                        let date = new Date();
                                        date.setDate(date.getDate() + days);
                                        let dd = String(date.getDate()).padStart(2, '0');
                                        let mm = String(date.getMonth() + 1).padStart(2, '0'); //January is 0!
                                        let yyyy = date.getFullYear();
                                        $refs.dateInput.value = mm + '/' + dd + '/' + yyyy;
                                    }
                                }">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Visit Date (MM/DD/YYYY)</label>
                                <div class="flex gap-2">
                                    <input x-ref="dateInput" type="text" name="visit_date" value="{{date('m/d/Y',strtotime($visitDate))}}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="MM/DD/YYYY">
                                </div>
                                <div class="flex gap-2 mt-2">
                                    <button type="button" @click="setDate(7)" class="text-xs px-2 py-1 bg-indigo-100 text-indigo-700 rounded hover:bg-indigo-200 dark:bg-indigo-900 dark:text-indigo-300 dark:hover:bg-indigo-800">+1 Week</button>
                                    <button type="button" @click="setDate(30)" class="text-xs px-2 py-1 bg-indigo-100 text-indigo-700 rounded hover:bg-indigo-200 dark:bg-indigo-900 dark:text-indigo-300 dark:hover:bg-indigo-800">+1 Month</button>
                                </div>
                                <x-input-error :messages="$errors->get('visit_date')" class="mt-2" />
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Progress</label>
                                <select name="fprogress" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="1">Sales Inquiry</option> 
                                    <option value="2">Sales Quotation</option>
                                    <option value="3">Sales Order</option>
                                    <option value="4">Credit Confirm</option>
                                    <option value="5">Order Confirm</option>
                                    <option value="6">Car Delivery</option>
                                    <option value="7">Sales Invoice</option>
                                    <option value="8">Last Payment</option>   
                                    <option value="9">Lost Sales</option>  
                                    <option value="10">**</option>   
                                </select>
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Media</label>
                                <select name="fmedia" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="1">By Iphone</option> 
                                    <option value="2">By WA</option>  
                                    <option value="3">By Email</option>     
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Photo 1 (jpg,png,jpeg)</label>
                                <input type="file" name="image1" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800">
                                <x-input-error :messages="$errors->get('image1')" class="mt-2" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload File (pdf max 2MB)</label>
                                <input type="file" name="filepdf" accept=".pdf" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800">
                                <x-input-error :messages="$errors->get('filepdf')" class="mt-2" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Photo 2</label>
                                <input type="file" name="image2" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Photo 3</label>
                                <input type="file" name="image3" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Photo 4</label>
                                <input type="file" name="image4" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Photo 5</label>
                                <input type="file" name="image5" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800">
                            </div>

                            <div class="col-span-1 md:col-span-2" x-data="voiceNote()">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Note</label>
                                {{-- Voice Note Widget --}}
                                <div class="flex items-center gap-2 mt-1 mb-2">
                                    <button type="button" @click="toggleRecording()"
                                            class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium transition-all"
                                            :class="recording ? 'bg-red-500 text-white animate-pulse' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'">
                                        <svg x-show="!recording" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                                        <svg x-show="recording" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/></svg>
                                        <span x-text="recording ? 'Stop (' + timer + 's)' : '🎤 Voice Note'"></span>
                                    </button>
                                    <template x-if="audioUrl">
                                        <div class="flex items-center gap-2">
                                            <audio :src="audioUrl" controls class="h-8"></audio>
                                            <button type="button" @click="transcribe()" class="text-xs px-2 py-1 bg-indigo-100 text-indigo-700 rounded hover:bg-indigo-200 dark:bg-indigo-900 dark:text-indigo-300">
                                                📝 Add to Note
                                            </button>
                                        </div>
                                    </template>
                                </div>
                                <textarea x-ref="noteField" name="note" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter Note or use Voice Note above">{{old('note')}}</textarea>
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Supervisor Note</label>
                                <textarea name="supervisor_note" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter Supervisor Note">{{old('supervisor_note')}}</textarea>
                            </div>
                        </div>

                         @if (!empty($error))
                            <div class="mb-4 p-4 text-red-700 bg-red-100 rounded-lg dark:bg-red-900/50 dark:text-red-300" role="alert">
                                {{ $error }}
                            </div>
                        @endif

                        <div class="flex items-center gap-4">
                            <a href="{{ url('/visit/show/'.$data->prospectid.'') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 dark:bg-gray-600 dark:hover:bg-gray-500">Cancel</a>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-600">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function gpsCheckin() {
            return {
                lat: '',
                lng: '',
                address: '',
                status: 'waiting',
                errorMsg: '',
                loadingAddress: false,
                init() {
                    this.getLocation();
                },
                getLocation() {
                    this.status = 'waiting';
                    this.address = '';
                    if (!navigator.geolocation) {
                        this.status = 'denied';
                        this.errorMsg = 'Geolocation is not supported by your browser';
                        return;
                    }
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.lat = position.coords.latitude.toFixed(6);
                            this.lng = position.coords.longitude.toFixed(6);
                            this.status = 'captured';
                            this.fetchAddress(this.lat, this.lng);
                        },
                        (error) => {
                            this.status = 'denied';
                            switch(error.code) {
                                case error.PERMISSION_DENIED:
                                    this.errorMsg = 'Location permission denied. Please enable location access.';
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    this.errorMsg = 'Location information unavailable.';
                                    break;
                                case error.TIMEOUT:
                                    this.errorMsg = 'Location request timed out. Try again.';
                                    break;
                                default:
                                    this.errorMsg = 'An unknown error occurred.';
                            }
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                },
                async fetchAddress(lat, lng) {
                    this.loadingAddress = true;
                    try {
                        // Using OpenStreetMap Nominatim API
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
                        const data = await response.json();
                        if (data && data.display_name) {
                            // Simplify address by taking first 4 components if too long
                            const parts = data.display_name.split(', ');
                            this.address = parts.slice(0, 4).join(', ');
                        } else {
                            this.address = 'Address not found';
                        }
                    } catch (e) {
                        console.error('Error fetching address:', e);
                        this.address = 'Failed to fetch address';
                    }
                    this.loadingAddress = false;
                }
            }
        }

        function voiceNote() {
            return {
                recording: false,
                mediaRecorder: null,
                audioChunks: [],
                audioUrl: null,
                audioBlob: null,
                timer: 0,
                interval: null,

                async toggleRecording() {
                    if (this.recording) {
                        this.mediaRecorder.stop();
                        this.recording = false;
                        clearInterval(this.interval);
                    } else {
                        try {
                            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                            this.mediaRecorder = new MediaRecorder(stream);
                            this.audioChunks = [];
                            this.timer = 0;

                            this.mediaRecorder.ondataavailable = (e) => {
                                this.audioChunks.push(e.data);
                            };

                            this.mediaRecorder.onstop = () => {
                                this.audioBlob = new Blob(this.audioChunks, { type: 'audio/webm' });
                                this.audioUrl = URL.createObjectURL(this.audioBlob);
                                stream.getTracks().forEach(t => t.stop());
                            };

                            this.mediaRecorder.start();
                            this.recording = true;
                            this.interval = setInterval(() => { this.timer++; }, 1000);
                        } catch (e) {
                            alert('Microphone access denied. Please enable microphone permission.');
                        }
                    }
                },

                transcribe() {
                    // Append a marker to the note field with timestamp
                    const noteField = this.$refs.noteField;
                    const timestamp = new Date().toLocaleTimeString();
                    const existing = noteField.value;
                    noteField.value = (existing ? existing + '\n' : '') + `[🎤 Voice Note recorded at ${timestamp}]`;
                    noteField.dispatchEvent(new Event('input'));
                }
            };
        }
    </script>
</x-app-layout>
