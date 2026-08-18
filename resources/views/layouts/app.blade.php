<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'iTrack QR')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-900">

<header class="bg-slate-950 text-white shadow-lg">
    <div class="max-w-6xl mx-auto px-6">

        <div class="h-16 flex items-center justify-between">

            <a
                href="{{ route('generator.index') }}"
                class="text-xl font-bold tracking-tight"
            >
                iTrack <span class="text-slate-400">QR</span>
            </a>

            <nav class="flex items-center gap-2">

                <a
                    href="{{ route('generator.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium
                           {{ request()->routeIs('generator.*')
                                ? 'bg-white/10 text-white'
                                : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                >
                    Generate QR
                </a>

                <a
                    href="{{ route('companies.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium
                           {{ request()->routeIs('companies.*')
                                ? 'bg-white/10 text-white'
                                : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                >
                    Companies
                </a>

                <a
                    href="{{ route('contacts.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium
                           {{ request()->routeIs('contacts.*')
                                ? 'bg-white/10 text-white'
                                : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                >
                    Users
                </a>

            </nav>

        </div>

    </div>
</header>

    <main class="max-w-7xl mx-auto px-6 py-8">

        @if(session('success'))
            <div class="mb-6 rounded-xl bg-green-100 border border-green-200
                        text-green-800 px-5 py-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl bg-red-100 border border-red-200
                        text-red-800 px-5 py-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>