<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMealPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'meal_type' => 'required|in:breakfast,lunch,dinner',
            'cuisine' => 'nullable|string|max:100',
            'planned_date' => 'required|date',
            'budget' => 'required|numeric|min:0',
            'servings' => 'required|integer|min:1',
            'is_cooked' => 'boolean',
            'notes' => 'nullable|string',
            'image_path' => 'nullable|string|max:255',
        ];
    }
}
