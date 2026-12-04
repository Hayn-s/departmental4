<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mural Monitoring')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen">

    <nav class="bg-slate-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-xl font-bold">Mural Monitoring</h1>
                <p class="text-xs text-slate-400">
                    Public Mural Condition Monitoring System
                </p>
            </div>

            <div class="flex items-center gap-6">

                <a href="{{ route('inspections.index') }}"
                   class="hover:text-teal-300">
                    Inspections
                </a>

                <span class="text-sm text-slate-300">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-8">

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="text-center text-sm text-slate-500 py-6">
        &copy; {{ date('Y') }} Public Mural Condition Monitoring System
    </footer>

</body>
</html>