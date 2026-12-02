<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MealPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'meal_type',
        'cuisine',
        'planned_date',
        'budget',
        'servings',
        'is_cooked',
        'notes',
        'image_path',
    ];

    protected $casts = [
        'planned_date' => 'date',
        'budget' => 'decimal:2',
        'is_cooked' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shoppingItems(): HasMany
    {
        return $this->hasMany(ShoppingItem::class);
    }
}
