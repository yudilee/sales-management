<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Company Dashboard') }}
        </h2>
    </x-slot>

    @php
        if($data->category==1) $cCategory="Hot Prospect";
        elseif($data->category==2) $cCategory="Prospect";
        elseif($data->category==3) $cCategory="None";
        else $cCategory="Bad-Customer";

        if($data->norigin==1) $cOrigin="Telephone-In";
        elseif($data->norigin==2) $cOrigin="Walk-In";
        elseif($data->norigin==3) $cOrigin="Exhibition";
        elseif($data->norigin==4) $cOrigin="Advertisement";
        elseif($data->norigin==5) $cOrigin="Canvassing";
        elseif($data->norigin==6) $cOrigin="Database";
        elseif($data->norigin==7) $cOrigin="Reference";
        else $cOrigin="Repeat Order";
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Data Company</h3>
                        <div class="space-x-2">
                             @if ($data->cdempl==Auth::user()->employeeid || $data->creby==Auth::user()->username)
                                <button class="px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Add Fleet</button>
                                @if ($cekdata==0)
                                    <a href="{{ url('/company/editAddress/'.$data->companyid.'')}}" class="px-3 py-1 bg-pink-600 text-white rounded text-sm hover:bg-pink-700 inline-block">Edit Address</a>
                                @else
                                    <button class="px-3 py-1 bg-gray-400 text-white rounded text-sm cursor-not-allowed" disabled>Edit Address</button>
                                @endif
                            @else
                                <button class="px-3 py-1 bg-gray-400 text-white rounded text-sm cursor-not-allowed" disabled>Add Fleet</button>
                                <button class="px-3 py-1 bg-gray-400 text-white rounded text-sm cursor-not-allowed" disabled>Edit Address</button>
                            @endif

                            @if ((Auth::user()->mlevel==4 && $data->csupv==Auth::user()->employeeid) || (Auth::user()->mlevel==4 && $data->cdempl==Auth::user()->employeeid) || Auth::user()->mlevel==9)
                                @if ($data->category==1|| $data->category==2)
                                     <button class="px-3 py-1 bg-gray-400 text-white rounded text-sm cursor-not-allowed" disabled>Change Category</button>
                                @else
                                     <button class="px-3 py-1 bg-blue-400 text-white rounded text-sm hover:bg-blue-500">Change Category</button>
                                @endif

                                @if ($data->ffinish==1 || ($data->category==2 && empty($data->prospectid)))
                                     <button class="px-3 py-1 bg-green-600 text-white rounded text-sm hover:bg-green-700">Repeat Order</button>
                                @else
                                     <button class="px-3 py-1 bg-gray-400 text-white rounded text-sm cursor-not-allowed" disabled>Repeat Order</button>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                         <table class="w-full border-collapse border border-slate-400 dark:border-gray-600 text-sm">
                            <tbody>
                                <tr><td colspan="6" class="p-2 border border-slate-300 font-bold text-blue-600 text-center text-lg">{{$data->cnmbrc}}</td></tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold w-32">Company ID</td><td class="p-2 border border-slate-300 text-center w-4">:</td><td class="p-2 border border-slate-300">{{$data->companyid}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold w-32">Prospect ID</td><td class="p-2 border border-slate-300 text-center w-4">:</td><td class="p-2 border border-slate-300 font-bold text-red-600">{{$data->prospectid}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Company Name</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->compname}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Group</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->compgroup}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Business Type</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->bustype}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Contact Name</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->contname}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Address</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->address1}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Title</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->conttitle}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">&nbsp;</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->address2}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Category</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$cCategory}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">&nbsp;</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->address3}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Origin</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$cOrigin}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">City</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->city}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Postal Code</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->postalcode}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Phone</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->workphone}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Fax</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->faxphone}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">HP Number</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300">
                                        {{$data->hpnumber}}
                                        @php
                                            $wa_number = preg_replace('/[^0-9]/', '', $data->hpnumber);
                                            if(substr($wa_number, 0, 1) == '0') {
                                                $wa_number = '62' . substr($wa_number, 1);
                                            }
                                            $wa_name = Auth::user()->firstname ?? Auth::user()->username;
                                            $wa_message = "Halo {$data->contname}, saya {$wa_name} from Sales App";
                                            $wa_url = "https://wa.me/{$wa_number}?text=" . urlencode($wa_message);
                                        @endphp
                                        @if(!empty($data->hpnumber) && strlen($wa_number) > 5)
                                            <a href="{{ $wa_url }}" target="_blank" class="ml-2 inline-flex items-center px-2 py-0.5 bg-green-500 text-white rounded text-xs hover:bg-green-600 transition-colors">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.008-.57-.008-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                                WA
                                            </a>
                                        @endif
                                    </td>
                                    <td class="p-2 border border-slate-300 font-semibold">Email Name</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->emailname}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Reference</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->cdref}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Sales Name</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->cdempl}} - {{$data->firstname}} {{$data->midname}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Note</td><td class="p-2 border border-slate-300 text-center">:</td><td colspan="4" class="p-2 border border-slate-300">{{$data->note}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tabs for Prospect, Fleet, History --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg" x-data="{ activeTab: 'prospect' }">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="-mb-px flex">
                        <a href="#" @click.prevent="activeTab = 'prospect'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'prospect', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'prospect'}" class="w-1/5 py-4 px-1 text-center border-b-2 font-medium text-sm">
                            Prospect
                        </a>
                        <a href="#" @click.prevent="activeTab = 'fleet'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'fleet', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'fleet'}" class="w-1/5 py-4 px-1 text-center border-b-2 font-medium text-sm">
                            Fleet
                        </a>
                        <a href="#" @click.prevent="activeTab = 'timeline'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'timeline', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'timeline'}" class="w-1/5 py-4 px-1 text-center border-b-2 font-medium text-sm">
                            📋 Timeline
                        </a>
                        <a href="#" @click.prevent="activeTab = 'history'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'history', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'history'}" class="w-1/5 py-4 px-1 text-center border-b-2 font-medium text-sm">
                            History Salesman
                        </a>
                    </nav>
                </div>

                <div class="p-6">
                    {{-- Prospect Tab --}}
                    <div x-show="activeTab === 'prospect'">
                         <table class="w-full border-collapse border border-slate-400 dark:border-gray-600 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="p-2 border border-slate-300">No</th>
                                    <th class="p-2 border border-slate-300">Prospect ID</th>
                                    <th class="p-2 border border-slate-300">Start Date</th>
                                    <th class="p-2 border border-slate-300">Product ID</th>
                                    <th class="p-2 border border-slate-300">Last Date</th>
                                    <th class="p-2 border border-slate-300">Status</th>
                                    <th class="p-2 border border-slate-300">Salesman</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datap as $index => $dtp)
                                <tr>
                                    <td class="p-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="p-2 border border-slate-300">
                                        @if ($dtp->employeeid==Auth::user()->employeeid || $data->csupv==Auth::user()->employeeid || ((Auth::user()->mlevel==6 || Auth::user()->mlevel==7) && $data->id_brc==Auth::user()->id_brc && substr($dtp->prospectid,0,1)==Auth::user()->id_brc) || Auth::user()->mlevel>7)
                                            <a href="{{ url('/visit/show/'.$dtp->prospectid.'')}}" class="text-blue-600 hover:underline">{{$dtp->prospectid}}</a>
                                        @else
                                            {{$dtp->prospectid}}
                                        @endif
                                    </td>
                                    <td class="p-2 border border-slate-300">{{ $dtp->stdate1 ? date('d-m-Y', strtotime($dtp->stdate1)) : '' }}</td>
                                    <td class="p-2 border border-slate-300">{{$dtp->productid}}</td>
                                    <td class="p-2 border border-slate-300">{{ $dtp->dldat ? date('d-m-Y', strtotime($dtp->dldat)) : '' }}</td>
                                    <td class="p-2 border border-slate-300 font-bold {{ $dtp->status==9 ? 'text-red-500' : ($dtp->status==6 ? 'text-green-500' : 'text-blue-500') }}">
                                        {{ $dtp->status==9 ? 'CANCEL' : ($dtp->status==6 ? 'CLOSE' : 'OPEN') }}
                                    </td>
                                    <td class="p-2 border border-slate-300">{{$dtp->employeeid}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Fleet Tab --}}
                    <div x-show="activeTab === 'fleet'">
                         <table class="w-full border-collapse border border-slate-400 dark:border-gray-600 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="p-2 border border-slate-300">No</th>
                                    <th class="p-2 border border-slate-300">Fleet</th>
                                    <th class="p-2 border border-slate-300">Type</th>
                                    <th class="p-2 border border-slate-300">Year</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datad as $index => $dt)
                                <tr>
                                    <td class="p-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="p-2 border border-slate-300">{{$dt->brand}}</td>
                                    <td class="p-2 border border-slate-300">{{$dt->ctype}}</td>
                                    <td class="p-2 border border-slate-300">{{$dt->yearmad}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- History Tab --}}
                    <div x-show="activeTab === 'history'">
                        <table class="w-full border-collapse border border-slate-400 dark:border-gray-600 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="p-2 border border-slate-300">No</th>
                                    <th class="p-2 border border-slate-300">From Salesman</th>
                                    <th class="p-2 border border-slate-300">To Salesman</th>
                                    <th class="p-2 border border-slate-300">Transfer Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datas as $index => $dts)
                                <tr>
                                    <td class="p-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="p-2 border border-slate-300">{{$dts->emplold}}</td>
                                    <td class="p-2 border border-slate-300">{{$dts->emplnew}}</td>
                                    <td class="p-2 border border-slate-300">
                                        {{ $dts->id_brc==$dts->id_brc_requester ? date('d-m-Y',strtotime($dts->dapprove1)) : date('d-m-Y',strtotime($dts->dapprove2)) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Timeline Tab --}}
                    <div x-show="activeTab === 'timeline'">
                        @if(isset($timeline) && $timeline->count() > 0)
                            <div class="relative border-l-2 border-indigo-200 dark:border-indigo-800 ml-4">
                                @foreach($timeline as $event)
                                    <div class="mb-6 ml-6 relative">
                                        <div class="absolute -left-[33px] top-1 w-4 h-4 rounded-full bg-indigo-500 border-2 border-white dark:border-gray-800"></div>
                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 shadow-sm">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">Visit by {{ $event->salesman_name }}</span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ date('d M Y', strtotime($event->datevisit)) }}</span>
                                            </div>
                                            <div class="flex items-center gap-3 text-xs text-gray-600 dark:text-gray-300">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300">Progress: {{ $event->fprogress }}0%</span>
                                                <a href="/visit/show/{{ $event->prospectid }}" class="text-indigo-600 hover:underline dark:text-indigo-400">View Details →</a>
                                            </div>
                                            @if($event->note)
                                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 italic">"{{ Str::limit($event->note, 120) }}"</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p>No visit history yet</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Back</a>
            </div>
        </div>
    </div>
</x-app-layout>
