<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username -->
        <div>
            <label for="username" class="block text-sm font-medium text-gray-300 mb-1.5">Username</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <input id="username" 
                       class="block w-full pl-10 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 
                              focus:outline-none focus:ring-2 focus:ring-tosca-500 focus:border-transparent transition-all duration-200"
                       type="text" name="username" :value="old('username')" required autofocus autocomplete="username" 
                       placeholder="Enter your username" />
            </div>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <label for="password" class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <input id="password"
                       class="block w-full pl-10 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 
                              focus:outline-none focus:ring-2 focus:ring-tosca-500 focus:border-transparent transition-all duration-200"
                       type="password" name="password" required autocomplete="current-password" 
                       placeholder="Enter your password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" 
                       class="rounded bg-white/5 border-white/20 text-tosca-600 shadow-sm focus:ring-tosca-500 focus:ring-offset-0"
                       name="remember">
                <span class="ms-2 text-sm text-gray-400">Remember me</span>
            </label>
        </div>

        <div class="mt-6">
            <button type="submit" 
                    class="w-full flex justify-center py-3 px-4 rounded-xl text-sm font-semibold text-white 
                           bg-tosca-600 hover:bg-tosca-500 focus:outline-none focus:ring-2 focus:ring-tosca-500 focus:ring-offset-2 focus:ring-offset-gray-900
                           transition-all duration-200 shadow-lg shadow-tosca-600/25 hover:shadow-tosca-500/40">
                Sign In
            </button>
        </div>
    </form>
</x-guest-layout>
