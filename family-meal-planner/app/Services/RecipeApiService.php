<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class RecipeApiService
{
    public function findRecipe(string $name): ?array
    {
        $key = config('services.spoonacular.key');

        if (! $key) {
            return null;
        }

        return Cache::remember('recipe_'.md5($name), 600, function () use ($name, $key) {
            $response = Http::timeout(8)
                ->withHeaders(['x-api-key' => $key])
                ->get('https://api.spoonacular.com/recipes/complexSearch', [
                    'query' => $name,
                    'number' => 1,
                    'addRecipeInformation' => true,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $recipe = $response->json('results.0');

            if (! $recipe) {
                return null;
            }

            return [
                'title' => $recipe['title'] ?? $name,
                'image' => $recipe['image'] ?? null,
                'notes' => strip_tags($recipe['instructions'] ?? ''),
                'source' => $recipe['sourceUrl'] ?? null,
            ];
        });
    }
}
