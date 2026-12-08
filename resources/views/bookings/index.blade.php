@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-extrabold text-white mb-6">Мои бронирования</h1>

@if($bookings->isEmpty())
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-10 text-center">
        <p class="text-slate-400 mb-4">У вас пока нет активных или прошлых поездок.</p>
        <a href="{{ route('home') }}" class="inline-block bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-5 py-2.5 rounded-xl">
            Выбрать автомобиль
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($bookings as $booking)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">{{ $booking->car->brand }} {{ $booking->car->model }}</h2>
                    <p class="text-sm text-slate-400">
                        С {{ $booking->start_date->format('d.m.Y') }} по {{ $booking->end_date->format('d.m.Y') }} · Тел: {{ $booking->phone }}
                    </p>
                    <p class="text-amber-400 font-bold mt-1">{{ number_format($booking->total_price, 0, '', ' ') }} ₽</p>
                </div>

                <div class="flex items-center gap-3">
                    @php
                        $badges = [
                            'pending' => ['Ожидает подтверждения', 'bg-amber-500/10 text-amber-400 border-amber-500/30'],
                            'approved' => ['Подтверждена', 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30'],
                            'rejected' => ['Отклонена', 'bg-rose-500/10 text-rose-400 border-rose-500/30'],
                            'cancelled' => ['Отменена вами', 'bg-slate-800 text-slate-400 border-slate-700'],
                        ];
                        [$label, $style] = $badges[$booking->status] ?? [$booking->status, 'bg-slate-800 text-slate-300'];
                    @endphp
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full border {{ $style }}">{{ $label }}</span>

                    @if($booking->status === 'pending')
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white px-3 py-1.5 rounded-lg transition">
                                Отменить
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
