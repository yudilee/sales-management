<x-guest-layout>
    <div class="mb-4 text-sm text-gray-400">
        {{ __('Please confirm access to your account by entering the authentication code provided by your authenticator application.') }}
    </div>

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf

        <div class="mt-4" x-data="{ recovery: false }">
            <template x-if="!recovery">
                <div>
                    <x-input-label for="code" :value="__('Code')" class="text-gray-300" />
                    <x-text-input id="code" class="block mt-1 w-full bg-white/5 border-white/10 text-white focus:border-tosca-500 focus:ring-tosca-500"
                                    type="text" inputmode="numeric" name="code" autofocus x-ref="code" autocomplete="one-time-code" />
                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                </div>
            </template>

            <template x-if="recovery">
                <div>
                    <x-input-label for="recovery_code" :value="__('Recovery Code')" class="text-gray-300" />
                    <x-text-input id="recovery_code" class="block mt-1 w-full bg-white/5 border-white/10 text-white focus:border-tosca-500 focus:ring-tosca-500"
                                    type="text" name="recovery_code" x-ref="recovery_code" autocomplete="one-time-code" />
                    <x-input-error :messages="$errors->get('recovery_code')" class="mt-2" />
                </div>
            </template>

            <div class="flex items-center justify-end mt-4">
                <button type="button" class="text-sm text-gray-400 hover:text-gray-100 underline cursor-pointer"
                        x-show="!recovery"
                        x-on:click="recovery = true; $nextTick(() => { $refs.recovery_code.focus() })">
                    {{ __('Use a recovery code') }}
                </button>

                <button type="button" class="text-sm text-gray-400 hover:text-gray-100 underline cursor-pointer"
                        x-show="recovery"
                        x-on:click="recovery = false; $nextTick(() => { $refs.code.focus() })">
                    {{ __('Use an authentication code') }}
                </button>

                <x-primary-button class="ml-4 bg-tosca-600 hover:bg-tosca-500">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </div>
    </form>
</x-guest-layout>
