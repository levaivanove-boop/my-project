<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::with('role')->orderBy('id')->get();
        $roles = Role::all();
        $cars = Car::latest()->get();
        return view('admin.index', compact('users', 'roles', 'cars'));
    }

    public function deleteCar(Car $car): RedirectResponse
    {
        $car->delete();
        return back()->with('success', 'Автомобиль удалён из базы.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user->update(['role_id' => $validated['role_id']]);
        return back()->with('success', 'Роль пользователя изменена.');
    }

    public function updateBlock(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Нельзя заблокировать самого себя.');
        }

        $user->update(['is_blocked' => ! $user->is_blocked]);
        return back()->with('success', 'Статус блокировки обновлён.');
    }
}
