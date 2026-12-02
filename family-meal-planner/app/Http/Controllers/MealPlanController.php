<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMealPlanRequest;
use App\Http\Requests\UpdateMealPlanRequest;
use App\Models\MealPlan;
use App\Services\RecipeApiService;
use Illuminate\Http\Request;

class MealPlanController extends Controller
{
    private function scopedQuery()
    {
        $query = MealPlan::query()->with('shoppingItems');

        if (! auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }

    private function authorizePlan(MealPlan $mealPlan): void
    {
        if (! auth()->user()->isAdmin() && $mealPlan->user_id !== auth()->id()) {
            abort(403, 'You are not allowed to manage this meal plan.');
        }
    }

    public function index()
    {
        $mealPlans = $this->scopedQuery()
            ->orderByDesc('planned_date')
            ->paginate(12);

        return view('meal-plan.index', compact('mealPlans'));
    }

    public function create()
    {
        return view('meal-plan.create', [
            'mealTypes' => ['breakfast', 'lunch', 'dinner'],
            'cuisines' => ['Chinese & Hong Kong', 'Hong Kong', 'Chinese', 'Indonesian', 'Malaysian', 'Singaporean', 'Thai'],
        ]);
    }

    public function store(StoreMealPlanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['is_cooked'] = $request->boolean('is_cooked');

        $mealPlan = MealPlan::create($data);

        return redirect()->route('meal-plan.show', $mealPlan)
            ->with('status', 'Meal plan created successfully.');
    }

    public function show(MealPlan $mealPlan)
    {
        $this->authorizePlan($mealPlan);
        $mealPlan->load('shoppingItems');

        return view('meal-plan.show', compact('mealPlan'));
    }

    public function edit(MealPlan $mealPlan)
    {
        $this->authorizePlan($mealPlan);

        return view('meal-plan.edit', [
            'mealPlan' => $mealPlan,
            'mealTypes' => ['breakfast', 'lunch', 'dinner'],
            'cuisines' => ['Chinese & Hong Kong', 'Hong Kong', 'Chinese', 'Indonesian', 'Malaysian', 'Singaporean', 'Thai'],
        ]);
    }

    public function update(UpdateMealPlanRequest $request, MealPlan $mealPlan)
    {
        $this->authorizePlan($mealPlan);
        $data = $request->validated();
        $data['is_cooked'] = $request->boolean('is_cooked');
        $mealPlan->update($data);

        return redirect()->route('meal-plan.show', $mealPlan)
            ->with('status', 'Meal plan updated successfully.');
    }

    public function destroy(MealPlan $mealPlan)
    {
        $this->authorizePlan($mealPlan);
        $mealPlan->delete();

        return redirect()->route('meal-plan.index')
            ->with('status', 'Meal plan and its shopping items were deleted.');
    }

    public function suggest(Request $request, RecipeApiService $api)
    {
        $name = $request->query('name', 'Nasi Lemak');
        $recipe = $api->findRecipe($name);

        if (! $recipe) {
            return response()->json([
                'title' => $name,
                'image' => null,
                'notes' => 'Local seed suggestion. Recipe API is temporarily unavailable.',
                'fallback' => true,
            ]);
        }

        return response()->json($recipe);
    }
}
