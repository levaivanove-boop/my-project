<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Car::query()->where('is_available', true);

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->string('transmission'));
        }
        if ($request->filled('max_price')) {
            $query->where('price_per_day', '<=', (int) $request->input('max_price'));
        }

        $cars = $query->latest()->get();
        $categories = ['Эконом', 'Комфорт', 'Бизнес', 'Внедорожник'];

        return view('cars.index', compact('cars', 'categories'));
    }

    public function show(Car $car): View
    {
        return view('cars.show', compact('car'));
    }
}
