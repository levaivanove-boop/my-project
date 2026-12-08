@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('home') }}" class="text-sm text-slate-400 hover:text-amber-400 transition">← Вернуться в автопарк</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
    <div class="lg:col-span-3 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="bg-amber-500/10 text-amber-400 border border-amber-500/30 text-xs font-semibold px-3 py-1 rounded-full">
                    {{ $car->category }}
                </span>
                <span class="bg-slate-800 text-slate-300 text-xs px-3 py-1 rounded-full">{{ $car->year }} год</span>
                <span class="bg-slate-800 text-slate-300 text-xs px-3 py-1 rounded-full">{{ $car->transmission }}</span>
            </div>

            <h1 class="text-3xl font-extrabold text-white mb-4">{{ $car->brand }} {{ $car->model }}</h1>
            <p class="text-slate-300 leading-relaxed mb-6">{{ $car->description }}</p>
        </div>

        <div class="p-4 bg-slate-950 rounded-xl border border-slate-800 flex items-center justify-between">
            <span class="text-slate-400">Тариф аренды:</span>
            <span class="text-2xl font-extrabold text-amber-400">{{ number_format($car->price_per_day, 0, '', ' ') }} ₽ / сутки</span>
        </div>
    </div>

    <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 h-fit">
        <h2 class="text-xl font-bold text-white mb-2">Оформить бронь</h2>
        <p class="text-sm text-slate-400 mb-6">Укажите даты поездки — итоговая стоимость рассчитается автоматически.</p>

        @auth
            <form method="POST" action="{{ route('bookings.store', $car) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Дата получения</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}" required
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Дата возврата</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', date('Y-m-d', strtotime('+1 day'))) }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Контактный телефон</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+7 (999) 123-45-67" required
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
                </div>

                <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl flex justify-between items-center">
                    <span class="text-sm text-slate-400">Итого (<span id="days_count">1</span> дн.):</span>
                    <span class="text-xl font-extrabold text-amber-400"><span id="total_sum">{{ number_format($car->price_per_day, 0, '', ' ') }}</span> ₽</span>
                </div>

                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-3 rounded-xl transition">
                    Отправить заявку на бронь
                </button>
            </form>

            <script>
                const pricePerDay = {{ $car->price_per_day }};
                const startInput = document.getElementById('start_date');
                const endInput = document.getElementById('end_date');
                const daysSpan = document.getElementById('days_count');
                const sumSpan = document.getElementById('total_sum');

                function calcPrice() {
                    const start = new Date(startInput.value);
                    const end = new Date(endInput.value);
                    const diff = Math.round((end - start) / (1000 * 60 * 60 * 24));
                    const days = diff > 0 ? diff : 1;
                    daysSpan.textContent = days;
                    sumSpan.textContent = (days * pricePerDay).toLocaleString('ru-RU');
                }
                startInput.addEventListener('change', calcPrice);
                endInput.addEventListener('change', calcPrice);
            </script>
        @else
            <div class="p-5 bg-slate-950 border border-slate-800 rounded-xl text-center">
                <p class="text-sm text-slate-300 mb-4">Чтобы забронировать автомобиль, войдите в аккаунт или зарегистрируйтесь.</p>
                <a href="{{ route('login') }}" class="inline-block w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-2.5 rounded-xl transition">
                    Войти в аккаунт
                </a>
            </div>
        @endauth
    </div>
</div>
@endsection
