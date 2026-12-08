@extends('layouts.app')
@section('content')
<div class="mb-10 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 border border-slate-700/60 rounded-2xl p-8">
    <h1 class="text-3xl sm:text-4xl font-extrabold text-white mb-3">Аренда автомобилей без лишней бюрократии</h1>
    <p class="text-slate-400 max-w-2xl mb-6">Выберите подходящий автомобиль из нашего автопарка: от экономичных городских моделей до бизнес-седанов.</p>
    <form method="GET" action="{{ route('home') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <select name="category" class="bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white">
            <option value="">Все классы авто</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="transmission" class="bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white">
            <option value="">Любая КПП</option>
            <option value="АКПП" @selected(request('transmission') === 'АКПП')>Автомат (АКПП)</option>
            <option value="МКПП" @selected(request('transmission') === 'МКПП')>Механика (МКПП)</option>
        </select>
        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Макс. цена в сутки (₽)" class="bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-xl px-4 py-2.5 text-sm transition">Подобрать</button>
            @if(request()->hasAny(['category', 'transmission', 'max_price']))
                <a href="{{ route('home') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl px-3 py-2.5 text-sm flex items-center">Сброс</a>
            @endif
        </div>
    </form>
</div>
@if($cars->isEmpty())
    <div class="text-center py-16 bg-slate-900/50 rounded-2xl border border-slate-800"><p class="text-slate-400 text-lg">По выбранным параметрам свободных машин не найдено.</p></div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($cars as $car)
           <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between hover:border-amber-500/50 transition">
    <div>
        <div class="flex items-center justify-between gap-2 mb-3">
            <span class="bg-amber-500/10 text-amber-400 border border-amber-500/30 text-xs font-semibold px-3 py-1 rounded-full">
                {{ $car->category }}
            </span>
            <span class="text-xs text-slate-400 bg-slate-800 px-2.5 py-1 rounded-lg">{{ $car->year }} г. · {{ $car->transmission }}</span>
        </div>

        <h2 class="text-xl font-bold text-white mb-2">{{ $car->brand }} {{ $car->model }}</h2>
        <p class="text-sm text-slate-400 mb-6">{{ $car->description }}</p>
    </div>

    <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
        <div>
            <span class="text-xl font-extrabold text-amber-400">{{ number_format($car->price_per_day, 0, '', ' ') }} ₽</span>
            <span class="text-xs text-slate-400">/ сутки</span>
        </div>
        <a href="{{ route('cars.show', $car) }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold px-4 py-2 rounded-xl text-sm transition">
            Забронировать
        </a>
    </div>
</div>
        @endforeach
    </div>
@endif
@endsection
