{{-- resources/views/admin/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-900 min-h-screen">

    <div class="flex min-h-screen">
        {{-- LEFT SIDEBAR (Desktop) --}}
        <aside
            class="hidden md:flex flex-col w-64 bg-white border-r border-slate-200 shadow-sm rounded-r-2xl m-2 mr-0 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <p class="text-[11px] uppercase tracking-wide text-slate-400 font-semibold">
                    Admin Panel
                </p>
            </div>

            <nav class="flex-1 px-2 py-3 space-y-4 text-sm">

                {{-- Overview --}}
                <div>
                    <p class="px-3 mb-1 text-[11px] uppercase tracking-wide text-slate-400 font-semibold">
                        Overview
                    </p>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-2 px-3 py-2 rounded-md border
                        @if (request()->routeIs('admin.dashboard')) border-sky-500 bg-sky-50 text-sky-700 font-semibold
                        @else
                            border-transparent text-slate-700 hover:bg-slate-50 hover:border-slate-200 @endif
                       ">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>
                </div>

                {{-- Tasbih Management --}}
                <div>
                    <p class="px-3 mb-1 text-[11px] uppercase tracking-wide text-slate-400 font-semibold">
                        Tasbih Management
                    </p>

                    <a href="{{ route('admin.categories.index') }}"
                        class="flex items-center gap-2 px-3 py-2 rounded-md border mb-1
                        @if (request()->routeIs('admin.categories.*')) border-sky-500 bg-sky-50 text-sky-700 font-semibold
                        @else
                            border-transparent text-slate-700 hover:bg-slate-50 hover:border-slate-200 @endif
                       ">
                        <span>📁</span>
                        <span>Categories</span>
                    </a>

                    <a href="{{ route('admin.duas.index') }}"
                        class="flex items-center gap-2 px-3 py-2 rounded-md border
                        @if (request()->routeIs('admin.duas.*')) border-sky-500 bg-sky-50 text-sky-700 font-semibold
                        @else
                            border-transparent text-slate-700 hover:bg-slate-50 hover:border-slate-200 @endif
                       ">
                        <span>📜</span>
                        <span>Duas</span>
                    </a>
                </div>

                {{-- Public --}}
                <div class="mt-auto pt-3 border-t border-slate-100">
                    <p class="px-3 mb-1 text-[11px] uppercase tracking-wide text-slate-400 font-semibold">
                        Public
                    </p>
                    <a href="{{ route('client.home') }}" target="_blank"
                        class="flex items-center gap-2 px-3 py-2 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <span>🌐</span>
                        <span>Client Panel</span>
                    </a>
                </div>
            </nav>

            <div class="px-3 py-3 border-t border-slate-200">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center rounded-lg bg-rose-600 px-4 py-2 text-xs font-medium text-white shadow hover:bg-rose-700">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- RIGHT SIDE: HEADER + CONTENT --}}
        <div class="flex-1 flex flex-col">
            {{-- TOP HEADER (full width) --}}
            <header class="bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between">
                <div>
                    <h1 class="text-base font-semibold text-slate-800">
                        @yield('title', 'Dashboard')
                    </h1>
                    <p class="text-xs text-slate-500">
                        Tasbih অ্যাপের অ্যাডমিন প্যানেল।
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('client.home') }}" target="_blank"
                        class="inline-flex items-center rounded-md bg-sky-600 px-3 py-1.5 text-xs font-medium text-white shadow hover:bg-sky-700">
                        Client Panel
                    </a>

                    {{-- Mobile logout button (desktop এ sidebar এ আছে) --}}
                    <form method="POST" action="{{ route('admin.logout') }}" class="md:hidden">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center rounded-md bg-rose-600 px-3 py-1.5 text-xs font-medium text-white shadow hover:bg-rose-700">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            {{-- MOBILE NAV (sidebar এর কমপ্যাক্ট ভার্সন) --}}
            <nav class="md:hidden px-4 py-2 border-b border-slate-200 bg-slate-50 text-xs flex gap-2 overflow-x-auto">
                <a href="{{ route('admin.dashboard') }}"
                    class="px-3 py-1.5 rounded-full border
                    @if (request()->routeIs('admin.dashboard')) border-sky-500 bg-sky-100 text-sky-700 font-semibold
                    @else
                        border-slate-200 bg-white text-slate-700 @endif
                   ">
                    Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="px-3 py-1.5 rounded-full border
                    @if (request()->routeIs('admin.categories.*')) border-sky-500 bg-sky-100 text-sky-700 font-semibold
                    @else
                        border-slate-200 bg-white text-slate-700 @endif
                   ">
                    Categories
                </a>

                <a href="{{ route('admin.duas.index') }}"
                    class="px-3 py-1.5 rounded-full border
                    @if (request()->routeIs('admin.duas.*')) border-sky-500 bg-sky-100 text-sky-700 font-semibold
                    @else
                        border-slate-200 bg-white text-slate-700 @endif
                   ">
                    Duas
                </a>
            </nav>

            {{-- MAIN CONTENT --}}
            <main class="flex-1 px-4 py-4">
                @if (session('success'))
                    <div
                        class="mb-4 rounded-lg bg-emerald-50 text-emerald-700 px-4 py-3 text-sm border border-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-rose-50 text-rose-700 px-4 py-3 text-sm border border-rose-200">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>

</html>
