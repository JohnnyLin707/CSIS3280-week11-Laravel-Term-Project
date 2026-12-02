<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMealPlanRequest;
use App\Http\Requests\UpdateMealPlanRequest;
use App\Models\MealPlan;
use App\Models\User;

class MealPlanController extends Controller
{
    public function index()
    {
        $mealPlans = MealPlan::with('user')->orderByDesc('planned_date')->paginate(15);

        return view('admin.meal-plan.index', compact('mealPlans'));
    }

    public function create()
    {
        return view('admin.meal-plan.create', [
            'users' => User::orderBy('name')->get(['id', 'name']),
            'mealTypes' => ['breakfast', 'lunch', 'dinner'],
            'cuisines' => ['Chinese & Hong Kong', 'Hong Kong', 'Chinese', 'Indonesian', 'Malaysian', 'Singaporean', 'Thai'],
        ]);
    }

    public function store(StoreMealPlanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->input('user_id', auth()->id());
        $data['is_cooked'] = $request->boolean('is_cooked');

        MealPlan::create($data);

        return redirect()->route('admin.meal-plan.index')
            ->with('status', 'Meal plan created by administrator.');
    }

    public function edit(MealPlan $mealPlan)
    {
        return view('admin.meal-plan.edit', [
            'mealPlan' => $mealPlan,
            'users' => User::orderBy('name')->get(['id', 'name']),
            'mealTypes' => ['breakfast', 'lunch', 'dinner'],
            'cuisines' => ['Chinese & Hong Kong', 'Hong Kong', 'Chinese', 'Indonesian', 'Malaysian', 'Singaporean', 'Thai'],
        ]);
    }

    public function update(UpdateMealPlanRequest $request, MealPlan $mealPlan)
    {
        $data = $request->validated();
        $data['user_id'] = $request->input('user_id', $mealPlan->user_id);
        $data['is_cooked'] = $request->boolean('is_cooked');
        $mealPlan->update($data);

        return redirect()->route('admin.meal-plan.index')
            ->with('status', 'Meal plan updated by administrator.');
    }

    public function destroy(MealPlan $mealPlan)
    {
        $mealPlan->delete();

        return redirect()->route('admin.meal-plan.index')
            ->with('status', 'Meal plan and its shopping items were deleted.');
    }
}
