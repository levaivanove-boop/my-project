@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-extrabold text-white mb-6">Панель менеджера автопарка</h1>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 h-fit">
        <h2 class="text-lg font-bold text-white mb-4">Добавить автомобиль</h2>
        <form method="POST" action="{{ route('manager.cars.store') }}" class="space-y-3">
            @csrf
            <input type="text" name="brand" placeholder="Марка" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
            <input type="text" name="model" placeholder="Модель" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
            <div class="grid grid-cols-2 gap-2">
                <input type="number" name="year" value="2024" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
                <input type="number" name="price_per_day" placeholder="Цена ₽/сут" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <select name="category" class="bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
                    <option value="Эконом">Эконом</option><option value="Комфорт">Комфорт</option><option value="Бизнес">Бизнес</option><option value="Внедорожник">Внедорожник</option>
                </select>
                <select name="transmission" class="bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
                    <option value="АКПП">АКПП</option><option value="МКПП">МКПП</option>
                </select>
            </div>
            <input type="url" name="image_url" placeholder="Ссылка на фото (https://...)" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
            <textarea name="description" rows="2" placeholder="Описание" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white"></textarea>
            <button type="submit" class="w-full bg-amber-500 text-slate-950 font-bold py-2.5 rounded-xl text-sm">+ Добавить в парк</button>
        </form>
    </div>
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Заявки на бронирование ({{ $bookings->count() }})</h2>
            <div class="space-y-3">
                @foreach($bookings as $booking)
                    <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl flex justify-between items-center">
                        <div>
                            <p class="font-bold text-white">{{ $booking->car->brand }} {{ $booking->car->model }} ({{ $booking->total_price }} ₽)</p>
                            <p class="text-xs text-slate-400">{{ $booking->user->name }} · {{ $booking->phone }} · {{ $booking->start_date->format('d.m.Y') }} — {{ $booking->end_date->format('d.m.Y') }}</p>
                        </div>
                        <form method="POST" action="{{ route('manager.bookings.status', $booking) }}" class="flex gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-white">
                                <option value="pending" @selected($booking->status === 'pending')>Ожидает</option>
                                <option value="approved" @selected($booking->status === 'approved')>Подтвердить</option>
                                <option value="rejected" @selected($booking->status === 'rejected')>Отклонить</option>
                            </select>
                            <button type="submit" class="bg-amber-500 text-slate-950 font-semibold px-3 py-1 rounded-lg text-xs">ОК</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Автомобили в парке</h2>
            <div class="space-y-2">
                @foreach($cars as $car)
                    <div class="p-3 bg-slate-950 border border-slate-800 rounded-xl flex justify-between items-center">
                        <span class="text-white">{{ $car->brand }} {{ $car->model }} — {{ $car->price_per_day }} ₽/сут</span>
                        <a href="{{ route('manager.cars.edit', $car) }}" class="text-xs bg-slate-800 text-amber-400 px-3 py-1.5 rounded-lg">Редактировать</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
