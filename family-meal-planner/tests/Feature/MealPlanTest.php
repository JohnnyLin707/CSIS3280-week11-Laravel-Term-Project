<?php

namespace Tests\Feature;

use App\Models\MealPlan;
use App\Models\ShoppingItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MealPlanTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Family Meal Planner');
    }

    public function test_member_can_create_a_valid_meal_plan(): void
    {
        $user = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($user)->post(route('meal-plan.store'), [
            'title' => 'Pad Thai',
            'meal_type' => 'lunch',
            'cuisine' => 'Thai',
            'planned_date' => '2026-12-05',
            'budget' => 22.50,
            'servings' => 3,
            'is_cooked' => false,
            'notes' => 'Served with peanuts.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('meal_plans', [
            'title' => 'Pad Thai',
            'user_id' => $user->id,
            'meal_type' => 'lunch',
        ]);
    }

    public function test_invalid_meal_plan_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'member']);

        $this->actingAs($user)->post(route('meal-plan.store'), [
            'title' => '',
            'meal_type' => 'lunch',
            'planned_date' => '2026-12-05',
            'budget' => -5,
            'servings' => 0,
        ])->assertSessionHasErrors(['title', 'budget', 'servings']);

        $this->assertDatabaseCount('meal_plans', 0);
    }

    public function test_member_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'member']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin Dashboard');
    }

    public function test_deleting_meal_plan_cascades_shopping_items(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $plan = MealPlan::create([
            'user_id' => $admin->id,
            'title' => 'Nasi Lemak',
            'meal_type' => 'lunch',
            'cuisine' => 'Malaysian',
            'planned_date' => '2026-12-05',
            'budget' => 18,
            'servings' => 3,
        ]);

        $item = ShoppingItem::create([
            'meal_plan_id' => $plan->id,
            'name' => 'coconut milk',
            'quantity' => 1,
            'unit' => 'pack',
            'category' => 'staple',
        ]);

        $this->actingAs($admin)
            ->delete(route('meal-plan.destroy', $plan))
            ->assertRedirect(route('meal-plan.index'));

        $this->assertDatabaseMissing('meal_plans', ['id' => $plan->id]);
        $this->assertDatabaseMissing('shopping_items', ['id' => $item->id]);
    }
}
