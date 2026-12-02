<?php

namespace Database\Seeders;

use App\Models\MealPlan;
use App\Models\ShoppingItem;
use App\Models\User;
use App\Support\FoodCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Family Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'member@example.com'],
            [
                'name' => 'Family Member',
                'password' => Hash::make('password'),
                'role' => 'member',
            ]
        );

        MealPlan::query()->delete();

        foreach (FoodCatalog::all() as $index => $food) {
            $plan = MealPlan::create([
                'user_id' => $admin->id,
                'title' => $food['title'],
                'meal_type' => $food['meal_type'],
                'cuisine' => $food['cuisine'],
                'planned_date' => now()->addDays($index)->toDateString(),
                'budget' => $food['budget'],
                'servings' => $food['servings'],
                'is_cooked' => $index % 5 === 0,
                'notes' => $food['notes'],
            ]);

            foreach ($food['shopping_items'] as $itemIndex => $itemName) {
                ShoppingItem::create([
                    'meal_plan_id' => $plan->id,
                    'name' => $itemName,
                    'quantity' => 1,
                    'unit' => 'pack',
                    'category' => $this->categoryFor($itemName),
                    'is_bought' => ($index + $itemIndex) % 3 === 0,
                ]);
            }
        }
    }

    private function categoryFor(string $name): string
    {
        $name = strtolower($name);

        if (str_contains($name, 'rice') || str_contains($name, 'noodle') || str_contains($name, 'bread') || str_contains($name, 'flour') || str_contains($name, 'dough') || str_contains($name, 'toast') || str_contains($name, 'mantou') || str_contains($name, 'bun')) {
            return 'staple';
        }

        if (str_contains($name, 'chicken') || str_contains($name, 'beef') || str_contains($name, 'pork') || str_contains($name, 'shrimp') || str_contains($name, 'prawn') || str_contains($name, 'duck') || str_contains($name, 'egg') || str_contains($name, 'lobster') || str_contains($name, 'crab') || str_contains($name, 'fish')) {
            return 'protein';
        }

        if (str_contains($name, 'tea') || str_contains($name, 'coffee') || str_contains($name, 'milk')) {
            return 'drink';
        }

        if (str_contains($name, 'sauce') || str_contains($name, 'spice') || str_contains($name, 'pepper') || str_contains($name, 'sugar') || str_contains($name, 'salt') || str_contains($name, 'garlic') || str_contains($name, 'ginger') || str_contains($name, 'oil') || str_contains($name, 'curry')) {
            return 'seasoning';
        }

        if (str_contains($name, 'vegetable') || str_contains($name, 'bean') || str_contains($name, 'radish') || str_contains($name, 'scallion') || str_contains($name, 'onion') || str_contains($name, 'cucumber') || str_contains($name, 'basil') || str_contains($name, 'leaf') || str_contains($name, 'pineapple') || str_contains($name, 'potato')) {
            return 'vegetable';
        }

        return 'other';
    }
}
