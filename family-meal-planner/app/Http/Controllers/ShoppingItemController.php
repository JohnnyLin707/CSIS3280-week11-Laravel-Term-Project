<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShoppingItemRequest;
use App\Http\Requests\UpdateShoppingItemRequest;
use App\Models\MealPlan;
use App\Models\ShoppingItem;

class ShoppingItemController extends Controller
{
    private function authorizePlan(MealPlan $mealPlan): void
    {
        if (! auth()->user()->isAdmin() && $mealPlan->user_id !== auth()->id()) {
            abort(403, 'You are not allowed to manage shopping items for this plan.');
        }
    }

    private function authorizeItem(ShoppingItem $shoppingItem): void
    {
        $this->authorizePlan($shoppingItem->mealPlan);
    }

    public function index()
    {
        $query = ShoppingItem::query()->with('mealPlan');

        if (! auth()->user()->isAdmin()) {
            $query->whereHas('mealPlan', function ($query) {
                $query->where('user_id', auth()->id());
            });
        }

        $shoppingItems = $query->orderBy('is_bought')->orderBy('name')->paginate(15);
        $mealPlans = MealPlan::query()
            ->when(! auth()->user()->isAdmin(), function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orderBy('planned_date')
            ->get(['id', 'title']);

        return view('shopping-item.index', compact('shoppingItems', 'mealPlans'));
    }

    public function create()
    {
        $mealPlans = MealPlan::query()
            ->when(! auth()->user()->isAdmin(), function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orderBy('planned_date')
            ->get(['id', 'title']);

        return view('shopping-item.create', compact('mealPlans'));
    }

    public function store(StoreShoppingItemRequest $request)
    {
        $mealPlan = MealPlan::findOrFail($request->input('meal_plan_id'));
        $this->authorizePlan($mealPlan);

        $data = $request->validated();
        $data['is_bought'] = $request->boolean('is_bought');

        ShoppingItem::create($data);

        return redirect()->route('shopping-item.index')
            ->with('status', 'Shopping item created successfully.');
    }

    public function edit(ShoppingItem $shoppingItem)
    {
        $this->authorizeItem($shoppingItem);

        return view('shopping-item.edit', compact('shoppingItem'));
    }

    public function update(UpdateShoppingItemRequest $request, ShoppingItem $shoppingItem)
    {
        $this->authorizeItem($shoppingItem);
        $data = $request->validated();
        $data['is_bought'] = $request->boolean('is_bought');
        $shoppingItem->update($data);

        return redirect()->route('shopping-item.index')
            ->with('status', 'Shopping item updated successfully.');
    }

    public function destroy(ShoppingItem $shoppingItem)
    {
        $this->authorizeItem($shoppingItem);
        $shoppingItem->delete();

        return redirect()->route('shopping-item.index')
            ->with('status', 'Shopping item deleted successfully.');
    }
}
