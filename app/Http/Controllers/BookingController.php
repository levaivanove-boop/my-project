<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with('car')->where('user_id', Auth::id())->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request, Car $car): RedirectResponse
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
        ]);

        $hasConflict = Booking::where('car_id', $car->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                  ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                  ->orWhere(function ($q2) use ($validated) {
                      $q2->where('start_date', '<=', $validated['start_date'])
                         ->where('end_date', '>=', $validated['end_date']);
                  });
            })
            ->exists();

        if ($hasConflict) {
            return back()->withErrors(['start_date' => 'На выбранные даты этот автомобиль уже забронирован.'])->withInput();
        }

        $days = Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date']));
        $totalPrice = $days * $car->price_per_day;

        Booking::create([
            'user_id' => Auth::id(),
            'car_id' => $car->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_price' => $totalPrice,
            'phone' => $validated['phone'],
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Заявка на аренду успешно отправлена!');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        if ($booking->status === 'pending') {
            $booking->update(['status' => 'cancelled']);
        }
        return back()->with('success', 'Бронирование отменено.');
    }
}
