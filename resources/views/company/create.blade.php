<x-app-layout>
    <x-slot name="header">
        Add New Company
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ url('/company/store') }}" enctype="multipart/form-data">
            @csrf
            @method('POST')
            
            {{-- Company Information --}}
            <div class="section-card mb-6">
                <div class="section-header">
                    <div class="w-8 h-8 rounded-lg bg-tosca-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-tosca-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3>Company Information</h3>
                </div>
                <div class="section-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Company ID</label>
                            <input type="text" name="company_id" maxlength="10" value="{{old('company_id')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm uppercase" 
                                   placeholder="e.g. ACME">
                            <x-input-error :messages="$errors->get('company_id')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Upload Photo</label>
                            <label class="flex items-center justify-center w-full h-[42px] px-4 border-2 border-dashed border-gray-200 rounded-lg cursor-pointer hover:border-tosca-400 hover:bg-tosca-50/30 transition-all duration-200">
                                <div class="flex items-center gap-2 text-sm text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Choose photo (jpg, png)</span>
                                </div>
                                <input type="file" name="image" class="hidden">
                            </label>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Company Name</label>
                            <input type="text" name="company_name" maxlength="50" value="{{old('company_name')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm uppercase" 
                                   placeholder="Enter company name">
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Group</label>
                            <input type="text" name="group" maxlength="10" value="{{old('group')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm capitalize" 
                                   placeholder="Enter group">
                            <x-input-error :messages="$errors->get('group')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Business Type</label>
                            <input type="text" name="business_type" maxlength="30" value="{{old('business_type')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm capitalize" 
                                   placeholder="Enter business type">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Information --}}
            <div class="section-card mb-6">
                <div class="section-header">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3>Contact Information</h3>
                </div>
                <div class="section-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Contact Name</label>
                            <input type="text" name="contact_name" maxlength="30" value="{{old('contact_name')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm capitalize" 
                                   placeholder="Enter contact name">
                            <x-input-error :messages="$errors->get('contact_name')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Title</label>
                            <input type="text" name="title" maxlength="20" value="{{old('title')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm capitalize" 
                                   placeholder="e.g. Director, Manager">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Phone</label>
                            <input type="text" name="phone" maxlength="30" value="{{old('phone')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm" 
                                   placeholder="Enter phone number">
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">HP Number</label>
                            <input type="text" name="hp_number" maxlength="15" value="{{old('hp_number')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm" 
                                   placeholder="Enter mobile number">
                            <x-input-error :messages="$errors->get('hp_number')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Fax</label>
                            <input type="text" name="fax" maxlength="15" value="{{old('fax')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm" 
                                   placeholder="Enter fax number">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Email</label>
                            <input type="text" name="email_name" maxlength="50" value="{{old('email_name')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm" 
                                   placeholder="Enter email address">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Address --}}
            <div class="section-card mb-6">
                <div class="section-header">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3>Address</h3>
                </div>
                <div class="section-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Address Line 1</label>
                            <input type="text" name="address1" maxlength="80" value="{{old('address1')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm uppercase" 
                                   placeholder="Street address">
                            <x-input-error :messages="$errors->get('address1')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Address Line 2</label>
                            <input type="text" name="address2" maxlength="50" value="{{old('address2')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm uppercase" 
                                   placeholder="Additional address">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Address Line 3</label>
                            <input type="text" name="address3" maxlength="50" value="{{old('address3')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm uppercase" 
                                   placeholder="Additional address">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">City</label>
                            <input type="text" name="city" maxlength="20" value="{{old('city')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm uppercase" 
                                   placeholder="Enter city">
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Postal Code</label>
                            <input type="text" name="postal_code" maxlength="6" value="{{old('postal_code')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm" 
                                   placeholder="Enter postal code">
                            <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sales & Classification --}}
            <div class="section-card mb-6">
                <div class="section-header">
                    <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <h3>Sales & Classification</h3>
                </div>
                <div class="section-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Category</label>
                            <div class="flex flex-wrap gap-4 mt-1">
                                @php
                                    $categories = [
                                        ['value' => '1', 'label' => 'Hot-Prospect', 'color' => 'tosca'],
                                        ['value' => '2', 'label' => 'Prospect', 'color' => 'blue'],
                                        ['value' => '3', 'label' => 'None', 'color' => 'gray'],
                                        ['value' => '4', 'label' => 'Bad-Customer', 'color' => 'red'],
                                    ];
                                @endphp
                                @foreach($categories as $cat)
                                <label class="relative flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 cursor-pointer hover:border-tosca-400 hover:bg-tosca-50/30 transition-all duration-200 has-[:checked]:border-tosca-500 has-[:checked]:bg-tosca-50 has-[:checked]:ring-1 has-[:checked]:ring-tosca-500">
                                    <input type="radio" class="form-radio text-tosca-600 focus:ring-tosca-500" name="category" value="{{ $cat['value'] }}" {{ $cat['value'] == '1' ? 'checked' : '' }}>
                                    <span class="text-sm font-medium text-gray-700">{{ $cat['label'] }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Sales Name</label>
                            <select name="sales_name" class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm">
                                @foreach ($datau as $dtu)
                                    <option value="{{$dtu->employeeid}}">{{$dtu->employeeid}} - {{$dtu->firstname}} {{$dtu->midname}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Origin</label>
                            <select name="origin" required class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm">
                                <option value="1">Telephone-In</option> 
                                <option value="2">Walk-In</option>
                                <option value="4">Advertisement</option>
                                <option value="6">Database</option>
                                <option value="7">Reference</option>
                                <option value="8">Repeat Order</option>                         
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Reference Description</label>
                            <input type="text" name="reference_description" maxlength="15" value="{{old('reference_description')}}" 
                                   class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm uppercase" 
                                   placeholder="Enter reference description">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1.5">Note</label>
                            <textarea name="note" rows="3" 
                                      class="block w-full rounded-lg border-gray-200 shadow-sm focus:border-tosca-500 focus:ring-tosca-500 text-sm" 
                                      placeholder="Add any additional notes...">{{old('note')}}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ url('/dashboard') }}" 
                   class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 transition-colors duration-200">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-tosca-600 hover:bg-tosca-700 shadow-sm shadow-tosca-600/25 transition-all duration-200">
                    Save Company
                </button>
            </div>
        </form>
    </div>

</x-app-layout>
