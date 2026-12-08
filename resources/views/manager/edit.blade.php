@extends('layouts.app')
@section('content')
<div class="max-w-lg mx-auto bg-slate-900 border border-slate-800 rounded-2xl p-8">
    <h1 class="text-xl font-extrabold text-white mb-6">Редактировать {{ $car->brand }} {{ $car->model }}</h1>
    <form method="POST" action="{{ route('manager.cars.update', $car) }}" class="space-y-4">
        @csrf @method('PUT')
        <input type="text" name="brand" value="{{ $car->brand }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        <input type="text" name="model" value="{{ $car->model }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        <div class="grid grid-cols-2 gap-3">
            <input type="number" name="year" value="{{ $car->year }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
            <input type="number" name="price_per_day" value="{{ $car->price_per_day }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <select name="category" class="bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
                @foreach(['Эконом', 'Комфорт', 'Бизнес', 'Внедорожник'] as $cat)<option value="{{ $cat }}" @selected($car->category === $cat)>{{ $cat }}</option>@endforeach
            </select>
            <select name="transmission" class="bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
                <option value="АКПП" @selected($car->transmission === 'АКПП')>АКПП</option><option value="МКПП" @selected($car->transmission === 'МКПП')>МКПП</option>
            </select>
        </div>
        <input type="url" name="image_url" value="{{ $car->image_url }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        <textarea name="description" rows="3" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">{{ $car->description }}</textarea>
        <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_available" value="1" @checked($car->is_available)> Доступен в каталоге</label>
        <button type="submit" class="w-full bg-amber-500 text-slate-950 font-bold py-2.5 rounded-xl">Сохранить</button>
    </form>
</div>
@endsection
