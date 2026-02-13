<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Lightspeed Inventory')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">
    <!-- Top Navbar -->
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-[1400px] mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-9 w-9 rounded-xl bg-slate-900"></div>
                <div>
                    <div class="text-sm font-semibold leading-tight">Inventory Management</div>
                    <div class="text-xs text-slate-500 leading-tight">UI Demo (Dummy Data)</div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-sm text-slate-600 hidden sm:block">
                    {{ auth()->check() ? auth()->user()->name : 'Guest' }}
                </div>

                @if (auth()->check())
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="px-3 py-1.5 text-sm rounded-lg border border-slate-300 bg-white hover:bg-slate-50">
                            Logout
                        </button>
                    </form>
                @else
                    <a class="px-3 py-1.5 text-sm rounded-lg bg-slate-900 text-white hover:bg-slate-800" href="{{ route('login') }}">
                        Login
                    </a>
                @endif
            </div>
        </div>
    </header>

    <div class="max-w-[1400px] mx-auto px-4 py-6 grid grid-cols-12 gap-6">
        <!-- Sidebar -->
        <aside class="col-span-12 md:col-span-3 lg:col-span-2">
            <nav class="bg-white border border-slate-200 rounded-2xl p-3 shadow-sm" style="display: flex; flex-direction: column; height: 100%;">
                <div class="text-xs font-semibold text-slate-500 px-2 pb-2">Navigation</div>

                <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-nav-link>

                <x-nav-link href="{{ route('inventory.index') }}" :active="request()->routeIs('inventory.*')">
                    Inventory
                </x-nav-link>

                <x-nav-link href="{{ route('forecast.index') }}" :active="request()->routeIs('forecast.*')">
                    Forecast
                </x-nav-link>
                
                <x-nav-link href="{{ route('po.index') }}" :active="request()->routeIs('po.*')">
                    Purchase Orders
                </x-nav-link>

                <x-nav-link href="{{ route('branches.index') }}" :active="request()->routeIs('branches.*')">
                    Branches
                </x-nav-link>

                <x-nav-link href="{{ route('alerts.index') }}" :active="request()->routeIs('alerts.*')">
                    Alerts
                </x-nav-link>

                <x-nav-link href="{{ route('sync.index') }}" :active="request()->routeIs('sync.*')">
                    Sync Status
                </x-nav-link>

                @if(auth()->user()?->isSuperAdmin())
                    <x-nav-link href="{{ route('settings.index') }}" :active="request()->routeIs('settings.*')">
                        Settings
                    </x-nav-link>
                @endif

                <div class="mt-3 pt-3 border-t border-slate-200 text-xs text-slate-500 px-2">
                    Later: Lightspeed OAuth + Sync Jobs
                </div>
            </nav>
        </aside>

        <!-- Content -->
        <main class="col-span-12 md:col-span-9 lg:col-span-10">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>
</html>
