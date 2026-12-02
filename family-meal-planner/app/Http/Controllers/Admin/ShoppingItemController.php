<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShoppingItemRequest;
use App\Http\Requests\UpdateShoppingItemRequest;
use App\Models\MealPlan;
use App\Models\ShoppingItem;

class ShoppingItemController extends Controller
{
    public function index()
    {
        $shoppingItems = ShoppingItem::with('mealPlan')->orderBy('is_bought')->orderBy('name')->paginate(15);

        return view('admin.shopping-item.index', compact('shoppingItems'));
    }

    public function create()
    {
        return view('admin.shopping-item.create', [
            'mealPlans' => MealPlan::orderBy('planned_date')->get(['id', 'title']),
        ]);
    }

    public function store(StoreShoppingItemRequest $request)
    {
        $data = $request->validated();
        $data['is_bought'] = $request->boolean('is_bought');
        ShoppingItem::create($data);

        return redirect()->route('admin.shopping-item.index')
            ->with('status', 'Shopping item created by administrator.');
    }

    public function edit(ShoppingItem $shoppingItem)
    {
        return view('admin.shopping-item.edit', [
            'shoppingItem' => $shoppingItem,
            'mealPlans' => MealPlan::orderBy('planned_date')->get(['id', 'title']),
        ]);
    }

    public function update(UpdateShoppingItemRequest $request, ShoppingItem $shoppingItem)
    {
        $data = $request->validated();
        $data['is_bought'] = $request->boolean('is_bought');
        $shoppingItem->update($data);

        return redirect()->route('admin.shopping-item.index')
            ->with('status', 'Shopping item updated by administrator.');
    }

    public function destroy(ShoppingItem $shoppingItem)
    {
        $shoppingItem->delete();

        return redirect()->route('admin.shopping-item.index')
            ->with('status', 'Shopping item deleted by administrator.');
    }
}
