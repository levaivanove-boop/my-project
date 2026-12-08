@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-slate-900 border border-slate-800 rounded-2xl p-8">
    <h1 class="text-2xl font-extrabold text-white mb-2">Регистрация клиента</h1>
    <p class="text-sm text-slate-400 mb-6">Создайте аккаунт для быстрого бронирования автомобилей.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Логин (латиницей)</label>
            <input type="text" name="username" value="{{ old('username') }}" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Ваше имя</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Пароль (минимум 8 символов)</label>
            <input type="password" name="password" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Повторите пароль</label>
            <input type="password" name="password_confirmation" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>

        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-3 rounded-xl transition">
            Зарегистрироваться
        </button>
    </form>
</div>
@endsection
