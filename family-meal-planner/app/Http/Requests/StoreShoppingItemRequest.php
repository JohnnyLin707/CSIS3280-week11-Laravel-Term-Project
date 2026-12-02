<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShoppingItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'meal_plan_id' => 'required|exists:meal_plans,id',
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:20',
            'category' => 'required|in:protein,vegetable,staple,seasoning,drink,other',
            'is_bought' => 'boolean',
        ];
    }
}
