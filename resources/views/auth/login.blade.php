@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-slate-900 border border-slate-800 rounded-2xl p-8">
    <h1 class="text-2xl font-extrabold text-white mb-2">Вход в DriveFlow</h1>
    <p class="text-sm text-slate-400 mb-6">Войдите, чтобы управлять бронированиями и автопарком.</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Логин (username)</label>
            <input type="text" name="username" value="{{ old('username') }}" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Пароль</label>
            <input type="password" name="password" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>

        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-3 rounded-xl transition">
            Войти
        </button>
    </form>

    <div class="mt-6 p-4 bg-slate-950 border border-slate-800 rounded-xl text-xs text-slate-400 space-y-1">
        <p class="font-semibold text-slate-300">Тестовые аккаунты (пароль: <code class="text-amber-400">password123</code>):</p>
        <p>• Клиент: <code class="text-white">client</code></p>
        <p>• Менеджер: <code class="text-white">manager</code></p>
        <p>• Админ: <code class="text-white">admin</code></p>
    </div>
</div>
@endsection
