<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShoppingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'meal_plan_id',
        'name',
        'quantity',
        'unit',
        'category',
        'is_bought',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'is_bought' => 'boolean',
    ];

    public function mealPlan(): BelongsTo
    {
        return $this->belongsTo(MealPlan::class);
    }
}
