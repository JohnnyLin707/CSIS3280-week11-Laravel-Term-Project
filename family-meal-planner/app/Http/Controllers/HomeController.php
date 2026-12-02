<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;

class HomeController extends Controller
{
    public function index()
    {
        $query = MealPlan::query()
            ->with('shoppingItems')
            ->orderBy('planned_date');

        if (auth()->check() && ! auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        $plans = $query->take(8)->get();

        return view('home.index', compact('plans'));
    }
}
