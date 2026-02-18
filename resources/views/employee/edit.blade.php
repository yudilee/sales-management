<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Edit Employee: {{ $employee->username }}</h2>
            <a href="{{ route('employees.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors text-sm font-medium">
                &larr; Back to List
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="username" value="Username" />
                        <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $employee->username)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('username')" />
                    </div>

                    <div>
                        <x-input-label for="emailname" value="Email" />
                        <x-text-input id="emailname" name="emailname" type="email" class="mt-1 block w-full" :value="old('emailname', $employee->emailname)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('emailname')" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="firstname" value="First Name" />
                        <x-text-input id="firstname" name="firstname" type="text" class="mt-1 block w-full" :value="old('firstname', $employee->firstname)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('firstname')" />
                    </div>

                    <div>
                        <x-input-label for="lastname" value="Last Name" />
                        <x-text-input id="lastname" name="lastname" type="text" class="mt-1 block w-full" :value="old('lastname', $employee->lastname)" />
                        <x-input-error class="mt-2" :messages="$errors->get('lastname')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="mlevel" value="Role" />
                    <select id="mlevel" name="mlevel" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-tosca-500 dark:focus:border-tosca-600 focus:ring-tosca-500 dark:focus:ring-tosca-600 rounded-md shadow-sm">
                        <option value="4" {{ old('mlevel', $employee->mlevel) == 4 ? 'selected' : '' }}>Salesman</option>
                        <option value="5" {{ old('mlevel', $employee->mlevel) == 5 ? 'selected' : '' }}>Controller</option>
                        <option value="6" {{ old('mlevel', $employee->mlevel) == 6 ? 'selected' : '' }}>Manager</option>
                        <option value="7" {{ old('mlevel', $employee->mlevel) == 7 ? 'selected' : '' }}>Supervisor</option>
                        <option value="8" {{ old('mlevel', $employee->mlevel) == 8 ? 'selected' : '' }}>Admin</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('mlevel')" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="password" value="New Password (Optional)" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Confirm New Password" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" />
                        <x-input-error class="mt-2" :messages="$errors->get('password_confirmation')" />
                    </div>
                </div>
                
                <div class="flex items-center gap-2">
                     <input type="hidden" name="dnactive" value="0">
                     <input id="dnactive" name="dnactive" type="checkbox" value="1" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-tosca-600 shadow-sm focus:ring-tosca-500 dark:focus:ring-tosca-600" {{ $employee->dnactive ? 'checked' : '' }}>
                     <label for="dnactive" class="text-sm text-gray-700 dark:text-gray-300">Active Status</label>
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>Update Employee</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
