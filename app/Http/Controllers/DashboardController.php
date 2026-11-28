<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        // Лише авто поточного користувача; with/withCount, щоб не було N+1
        $cars = Car::query()
            ->withTranslation()
            ->withCount('features')
            ->where('user_id', $user->id)
            ->latest('id')
            ->paginate(5);

        return view('dashboard', [
            'user' => $user,
            'cars' => $cars,
        ]);
    }
}
