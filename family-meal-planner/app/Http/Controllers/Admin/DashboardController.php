<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MealPlan;
use App\Models\ShoppingItem;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'userCount' => User::count(),
            'mealPlanCount' => MealPlan::count(),
            'shoppingItemCount' => ShoppingItem::count(),
            'boughtCount' => ShoppingItem::where('is_bought', true)->count(),
            'recentPlans' => MealPlan::with('user')->latest('planned_date')->take(6)->get(),
        ]);
    }
}
