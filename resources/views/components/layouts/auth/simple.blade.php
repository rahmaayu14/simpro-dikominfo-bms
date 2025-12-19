<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white antialiased">
        <div class="flex min-h-screen">
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
                <img src="/images/auth-banner.jpg" alt="Banner" class="absolute inset-0 w-full h-full object-cover">

                <div class="absolute inset-0 bg-gradient-to-br from-blue-900/50 via-blue-800/40 to-indigo-900/60"></div>

                <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
                    <div class="flex items-center gap-3">
                        <img src="/images/logo-pemkab.png" alt="Logo Pemkab" class="h-12 w-12 bg-white/10 backdrop-blur-sm rounded-lg p-2" onerror="this.style.display='none'">
                        <img src="/images/logo-dinkominfo.png" alt="Logo Dinkominfo" class="h-12 w-12 bg-white/10 backdrop-blur-sm rounded-lg p-2" onerror="this.style.display='none'">
                    </div>

                </div>
            </div>

            <div class="flex-1 flex items-center justify-center p-8 lg:p-12">
                <div class="w-full max-w-md">
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <img src="/images/logo-banyumas.png" alt="Logo Pemkab" class="h-16 w-16" onerror="this.style.display='none'">
                        <img src="/icon.png" alt="Logo Dinkominfo" class="h-16 w-16" onerror="this.style.display='none'">
                    </div>

                    <div class="flex flex-col gap-6">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
