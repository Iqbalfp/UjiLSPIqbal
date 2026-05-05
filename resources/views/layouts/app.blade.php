<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>@yield('title', config('app.name', 'Inventory App'))</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        </style>
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <div class="min-h-screen flex flex-col">
            <header class="bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-16">
                        <div>
                            <a href="{{ url('/') }}" class="text-lg font-semibold text-slate-900">{{ config('app.name', 'Inventory App') }}</a>
                        </div>
                        <nav class="flex items-center gap-3 text-sm text-slate-700">
                            @auth
                                <a href="{{ route('web.dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100">Dashboard</a>
                                <a href="{{ route('web.logout') }}" class="px-3 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Logout</a>
                            @else
                                <a href="{{ route('web.login') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100">Login</a>
                                <a href="{{ route('web.register') }}" class="px-3 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Register</a>
                            @endauth
                        </nav>
                    </div>
                </div>
            </header>

            <main class="flex-1">
                <div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
                    @if (session('success'))
                        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
                            {{ session('error') }}
                        </div>
                    @endif
                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
