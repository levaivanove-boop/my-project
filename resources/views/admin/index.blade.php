@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-extrabold text-white mb-6">Панель администратора</h1>
<div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-8 overflow-x-auto">
    <h2 class="text-lg font-bold text-white mb-4">Пользователи и роли</h2>
    <table class="w-full text-left text-sm">
        <thead class="text-xs text-slate-400 border-b border-slate-800">
            <tr><th class="py-3">ID</th><th class="py-3">Имя</th><th class="py-3">Роль</th><th class="py-3">Блокировка</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @foreach($users as $user)
                <tr>
                    <td class="py-3 text-slate-400">{{ $user->id }}</td>
                    <td class="py-3 text-white">{{ $user->name }} ({{ $user->username }})</td>
                    <td class="py-3">
                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex gap-2">@csrf @method('PATCH')
                            <select name="role_id" class="bg-slate-950 border border-slate-700 rounded-lg px-2 py-1 text-xs text-white">
                                @foreach($roles as $role)<option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ $role->name }}</option>@endforeach
                            </select>
                            <button type="submit" class="bg-slate-800 text-amber-400 px-2.5 py-1 rounded-lg text-xs">ОК</button>
                        </form>
                    </td>
                    <td class="py-3">
                        <form method="POST" action="{{ route('admin.users.block', $user) }}">@csrf @method('PATCH')
                            <button type="submit" class="px-3 py-1 rounded-lg text-xs {{ $user->is_blocked ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                {{ $user->is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
    <h2 class="text-lg font-bold text-white mb-4">Удаление автомобилей</h2>
    <div class="space-y-2">
        @foreach($cars as $car)
            <div class="p-3 bg-slate-950 border border-slate-800 rounded-xl flex justify-between items-center">
                <span class="text-white">{{ $car->brand }} {{ $car->model }}</span>
                <form method="POST" action="{{ route('admin.cars.delete', $car) }}">@csrf @method('DELETE')
                    <button type="submit" class="bg-rose-600 text-white px-3 py-1 rounded-lg text-xs">Удалить</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
