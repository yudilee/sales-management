<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Two-Factor Authentication') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Add additional security to your account using two-factor authentication.') }}
        </p>
    </header>

    <div class="mt-6">
        @if ($enabled)
            <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                You have enabled two-factor authentication.
            </div>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                When two-factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone's Google Authenticator application.
            </p>

            @if (session('two_factor_recovery_codes'))
                <div class="mt-4">
                    <p class="font-semibold text-sm text-gray-900 dark:text-gray-100">
                        Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two-factor authentication device is lost.
                    </p>

                    <div class="grid gap-1 max-w-xl mt-4 px-4 py-4 font-mono text-sm bg-gray-100 dark:bg-gray-900 rounded-lg">
                        @foreach (session('two_factor_recovery_codes') as $code)
                            <div class="text-gray-900 dark:text-gray-100">{{ $code }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-5">
                <form method="POST" action="{{ route('two-factor.disable') }}">
                    @csrf
                    
                    <x-danger-button
                        x-data=""
                        type="button"
                        x-on:click.prevent="$dispatch('open-modal', 'confirm-2fa-disable')"
                    >
                        {{ __('Disable 2FA') }}
                    </x-danger-button>

                    <x-modal name="confirm-2fa-disable" :show="$errors->has('password')" focusable>
                        <div class="p-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Are you sure you want to disable 2FA?') }}
                            </h2>
                
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __('Please enter your password to confirm you would like to disable two-factor authentication.') }}
                            </p>
                
                            <div class="mt-6">
                                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                
                                <x-text-input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="mt-1 block w-3/4"
                                    placeholder="{{ __('Password') }}"
                                />
                
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>
                
                            <div class="mt-6 flex justify-end">
                                <x-secondary-button x-on:click="$dispatch('close')">
                                    {{ __('Cancel') }}
                                </x-secondary-button>
                
                                <x-danger-button class="ms-3" type="submit">
                                    {{ __('Disable') }}
                                </x-danger-button>
                            </div>
                        </div>
                    </x-modal>
                </form>
            </div>
        @else
            <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                You have not enabled two-factor authentication.
            </div>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                When two-factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone's Google Authenticator application.
            </p>

            <div class="mt-4">
                <div class="mb-4 font-medium text-sm text-gray-900 dark:text-gray-100">
                    To enable two-factor authentication, scan the following QR code using your phone's authenticator application.
                </div>

                <div class="mt-4 p-2 inline-block bg-white rounded-lg">
                    {!! $qrCode !!}
                </div>

                <div class="mt-4 max-w-xl text-sm text-gray-600 dark:text-gray-400">
                    <p class="font-semibold">Setup Key: <span class="select-all font-mono bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded">{{ $secret }}</span></p>
                </div>

                <div class="mt-4">
                    <form method="POST" action="{{ route('two-factor.enable') }}">
                        @csrf
                        <div>
                            <x-input-label for="code" :value="__('Verification Code')" />
                            <x-text-input id="code" name="code" type="text" class="mt-1 block w-1/2" inputmode="numeric" autofocus autocomplete="one-time-code" />
                            <x-input-error class="mt-2" :messages="$errors->get('code')" />
                        </div>

                        <div class="mt-4">
                            <x-primary-button>
                                {{ __('Enable') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</section>
