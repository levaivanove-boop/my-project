<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(): View
    {
        $cars = Car::latest()->get();
        $bookings = Booking::with(['car', 'user'])->latest()->get();
        return view('manager.index', compact('cars', 'bookings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:2000', 'max:2027'],
            'category' => ['required', 'string'],
            'transmission' => ['required', 'string'],
            'price_per_day' => ['required', 'integer', 'min:500'],
            'image_url' => ['required', 'url'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['is_available'] = $request->boolean('is_available', true);
        Car::create($validated);

        return back()->with('success', 'Автомобиль добавлен в автопарк.');
    }

    public function edit(Car $car): View
    {
        return view('manager.edit', compact('car'));
    }

    public function update(Request $request, Car $car): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:2000', 'max:2027'],
            'category' => ['required', 'string'],
            'transmission' => ['required', 'string'],
            'price_per_day' => ['required', 'integer', 'min:500'],
            'image_url' => ['required', 'url'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['is_available'] = $request->has('is_available');
        $car->update($validated);

        return redirect()->route('manager.index')->with('success', 'Данные автомобиля обновлены.');
    }

    public function updateBookingStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
        ]);

        $booking->update(['status' => $validated['status']]);
        return back()->with('success', 'Статус бронирования обновлён.');
    }
}
