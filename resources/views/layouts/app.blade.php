<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveFlow — Автопрокат</title>
    @php
        $cssFile = collect(glob(public_path('build/assets/*.css')))->map(fn($f) => '/build/assets/' . basename($f))->first();
    @endphp
    @if($cssFile)
        <link rel="stylesheet" href="{{ $cssFile }}">
    @endif
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col font-sans">
    <header class="bg-slate-900/90 backdrop-blur border-b border-slate-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2 text-xl font-extrabold tracking-tight">
                <span class="bg-amber-500 text-slate-950 px-2.5 py-0.5 rounded-lg">DRIVE</span>
                <span class="text-white">FLOW</span>
            </a>

            <nav class="flex items-center gap-5 text-sm font-medium">
                <a href="/" class="text-slate-300 hover:text-amber-400 transition">Автопарк</a>

                @auth
                    <a href="/my-bookings" class="text-slate-300 hover:text-amber-400 transition">Мои поездки</a>

                    @if(in_array(auth()->user()->role?->name, ['manager', 'admin']))
                        <a href="/manager" class="text-amber-400 hover:text-amber-300 transition">Панель менеджера</a>
                    @endif

                    @if(auth()->user()->role?->name === 'admin')
                        <a href="/admin" class="text-rose-400 hover:text-rose-300 transition">Админ-панель</a>
                    @endif

                    <div class="h-4 w-px bg-slate-700"></div>
                    <span class="text-slate-400 hidden sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-1.5 rounded-lg transition">
                            Выйти
                        </button>
                    </form>
                @else
                    <a href="/login" class="text-slate-300 hover:text-white transition">Войти</a>
                    <a href="/register" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold px-4 py-2 rounded-lg transition">
                        Регистрация
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-rose-500/10 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-rose-500/10 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-800 bg-slate-900/50 py-6 text-center text-xs text-slate-500">
        © {{ date('Y') }} DriveFlow Car Rental. Все автомобили застрахованы по КАСКО и ОСАГО.
    </footer>
</body>
</html>
