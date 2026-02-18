<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Company Address Change Request') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Data Company Has Been Changed</h3>
                        <div class="space-x-2">
                             @if (Auth::user()->mlevel==4 || Auth::user()->mlevel==9)
                                <a href="{{ url('/company/approveEdit/'.$data->id.'')}}" class="px-3 py-1 bg-green-600 text-white rounded text-sm hover:bg-green-700 inline-block">Approve</a>
                                <a href="{{ url('/company/rejectEdit/'.$data->id.'')}}" class="px-3 py-1 bg-yellow-500 text-white rounded text-sm hover:bg-yellow-600 inline-block">Reject</a>
                            @else
                                <button class="px-3 py-1 bg-gray-400 text-white rounded text-sm cursor-not-allowed" disabled>Approve</button>
                                <button class="px-3 py-1 bg-gray-400 text-white rounded text-sm cursor-not-allowed" disabled>Reject</button>
                            @endif
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                         <table class="w-full border-collapse border border-slate-400 text-sm">
                            <thead>
                                <tr>
                                    <th class="p-2 border border-slate-300 bg-gray-100" colspan="3">ORIGINAL DATA</th>
                                    <th class="p-2 border border-slate-300 bg-gray-100" colspan="3">CHANGE TO</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Common Fields --}}
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold w-32">Company ID</td><td class="p-2 border border-slate-300 text-center w-4">:</td><td class="p-2 border border-slate-300">{{$data->companyid}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold w-32">Company ID</td><td class="p-2 border border-slate-300 text-center w-4">:</td><td class="p-2 border border-slate-300">{{$data->companyid}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Company Name</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->compname}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Company Name</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->compname}}</td>
                                </tr>

                                {{-- Comparison Fields --}}
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Contact Name</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->contname}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Contact Name</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->contname != $data->contname1 ? 'text-red-600 font-bold' : '' }}">{{$data->contname1}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Title</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->conttitle}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Title</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->conttitle != $data->conttitle1 ? 'text-red-600 font-bold' : '' }}">{{$data->conttitle1}}</td>
                                </tr>

                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Address</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->address1}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Address</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->address1 != $data->address11 ? 'text-red-600 font-bold' : '' }}">{{$data->address11}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">&nbsp;</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->address2}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">&nbsp;</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->address2 != $data->address21 ? 'text-red-600 font-bold' : '' }}">{{$data->address21}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">&nbsp;</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->address3}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">&nbsp;</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->address3 != $data->address31 ? 'text-red-600 font-bold' : '' }}">{{$data->address31}}</td>
                                </tr>

                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">City</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->city}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">City</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->city != $data->city1 ? 'text-red-600 font-bold' : '' }}">{{$data->city1}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Postal Code</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->postalcode}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Postal Code</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->postalcode != $data->postalcode1 ? 'text-red-600 font-bold' : '' }}">{{$data->postalcode1}}</td>
                                </tr>

                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Phone</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->workphone}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Phone</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->workphone != $data->workphone1 ? 'text-red-600 font-bold' : '' }}">{{$data->workphone1}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Fax</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->faxphone}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Fax</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->faxphone != $data->faxphone1 ? 'text-red-600 font-bold' : '' }}">{{$data->faxphone1}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">HP Number</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->hpnumber}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">HP Number</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->hpnumber != $data->hpnumber1 ? 'text-red-600 font-bold' : '' }}">{{$data->hpnumber1}}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 border border-slate-300 font-semibold">Email</td><td class="p-2 border border-slate-300 text-center">:</td><td class="p-2 border border-slate-300">{{$data->emailname}}</td>
                                    <td class="p-2 border border-slate-300 font-semibold">Email</td><td class="p-2 border border-slate-300 text-center">:</td>
                                    <td class="p-2 border border-slate-300 {{ $data->emailname != $data->emailname1 ? 'text-red-600 font-bold' : '' }}">{{$data->emailname1}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
