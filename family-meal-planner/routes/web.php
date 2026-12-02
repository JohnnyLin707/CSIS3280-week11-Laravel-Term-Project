<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MealPlanController as AdminMealPlanController;
use App\Http\Controllers\Admin\ShoppingItemController as AdminShoppingItemController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\ShoppingItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/meal-plans/suggest', [MealPlanController::class, 'suggest'])
        ->name('meal-plan.suggest');

    Route::resource('meal-plans', MealPlanController::class)
        ->parameters(['meal-plans' => 'mealPlan'])
        ->names([
            'index' => 'meal-plan.index',
            'create' => 'meal-plan.create',
            'store' => 'meal-plan.store',
            'show' => 'meal-plan.show',
            'edit' => 'meal-plan.edit',
            'update' => 'meal-plan.update',
            'destroy' => 'meal-plan.destroy',
        ]);

    Route::resource('shopping-items', ShoppingItemController::class)
        ->except(['show'])
        ->parameters(['shopping-items' => 'shoppingItem'])
        ->names([
            'index' => 'shopping-item.index',
            'create' => 'shopping-item.create',
            'store' => 'shopping-item.store',
            'edit' => 'shopping-item.edit',
            'update' => 'shopping-item.update',
            'destroy' => 'shopping-item.destroy',
        ]);
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('meal-plans', AdminMealPlanController::class)
            ->except(['show'])
            ->parameters(['meal-plans' => 'mealPlan'])
            ->names([
                'index' => 'meal-plan.index',
                'create' => 'meal-plan.create',
                'store' => 'meal-plan.store',
                'edit' => 'meal-plan.edit',
                'update' => 'meal-plan.update',
                'destroy' => 'meal-plan.destroy',
            ]);

        Route::resource('shopping-items', AdminShoppingItemController::class)
            ->except(['show'])
            ->parameters(['shopping-items' => 'shoppingItem'])
            ->names([
                'index' => 'shopping-item.index',
                'create' => 'shopping-item.create',
                'store' => 'shopping-item.store',
                'edit' => 'shopping-item.edit',
                'update' => 'shopping-item.update',
                'destroy' => 'shopping-item.destroy',
            ]);

        Route::resource('users', AdminUserController::class)
            ->except(['show'])
            ->names([
                'index' => 'user.index',
                'create' => 'user.create',
                'store' => 'user.store',
                'edit' => 'user.edit',
                'update' => 'user.update',
                'destroy' => 'user.destroy',
            ]);
    });
