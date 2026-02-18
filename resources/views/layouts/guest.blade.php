<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sales Management') }} - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex" style="background: linear-gradient(135deg, #0d1117 0%, #0a2e2c 40%, #003332 70%, #0d1117 100%);">
            
            {{-- Left Panel - Branding --}}
            <div class="hidden lg:flex lg:w-1/2 flex-col justify-center items-center px-16 relative overflow-hidden">
                {{-- Decorative circles --}}
                <div class="absolute -top-20 -left-20 w-80 h-80 rounded-full bg-tosca-600/10 blur-3xl"></div>
                <div class="absolute bottom-10 right-10 w-60 h-60 rounded-full bg-tosca-500/5 blur-2xl"></div>
                
                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 rounded-2xl bg-tosca-600 flex items-center justify-center mx-auto mb-8 shadow-2xl shadow-tosca-600/30">
                        <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold text-white mb-3">Sales Management</h1>
                    <p class="text-lg text-gray-400 max-w-md">Track your prospects, manage visits, and grow your business with powerful tools.</p>
                    
                    <div class="flex justify-center gap-8 mt-12">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-tosca-400">500+</p>
                            <p class="text-xs text-gray-500 mt-1">Companies</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-tosca-400">1.2K</p>
                            <p class="text-xs text-gray-500 mt-1">Visits</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-tosca-400">50+</p>
                            <p class="text-xs text-gray-500 mt-1">Salesmen</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Panel - Login Form --}}
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center px-8 lg:px-16">
                <div class="w-full max-w-md">
                    
                    {{-- Mobile branding --}}
                    <div class="lg:hidden text-center mb-8">
                        <div class="w-16 h-16 rounded-xl bg-tosca-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-tosca-600/30">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <h1 class="text-2xl font-bold text-white">Sales Management</h1>
                    </div>

                    <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-8 shadow-2xl">
                        <h2 class="text-2xl font-bold text-white mb-1">Welcome back</h2>
                        <p class="text-gray-400 text-sm mb-8">Sign in to your account to continue</p>

                        {{ $slot }}
                    </div>

                    <p class="text-center text-xs text-gray-600 mt-6">© {{ date('Y') }} Sales Management System</p>
                </div>
            </div>
        </div>
        <script>
            (function() {
                var tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                if (tz && document.cookie.indexOf('timezone=' + tz) === -1) {
                    document.cookie = 'timezone=' + tz + ';path=/;max-age=31536000;SameSite=Lax';
                }
            })();
        </script>
    </body>
</html>
