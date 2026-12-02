@include('partials.errors')

<form action="{{ $action }}" method="POST" class="card shadow-sm p-4">
    @csrf
    @if (isset($method))
        @method($method)
    @endif

    @if (isset($mealPlans))
        <div class="mb-3">
            <label for="meal_plan_id" class="form-label">Meal plan</label>
            <select id="meal_plan_id" name="meal_plan_id" class="form-select" required>
                <option value="">Select a meal plan</option>
                @foreach ($mealPlans as $plan)
                    <option value="{{ $plan->id }}" @selected(old('meal_plan_id') == $plan->id)>{{ $plan->title }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="name" class="form-label">Item name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $shoppingItem->name ?? '') }}" required>
        </div>
        <div class="col-md-3 mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" step="0.01" min="0" id="quantity" name="quantity" class="form-control" value="{{ old('quantity', $shoppingItem->quantity ?? 1) }}" required>
        </div>
        <div class="col-md-3 mb-3">
            <label for="unit" class="form-label">Unit</label>
            <input type="text" id="unit" name="unit" class="form-control" value="{{ old('unit', $shoppingItem->unit ?? 'pack') }}" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category" class="form-select" required>
                @foreach (['protein', 'vegetable', 'staple', 'seasoning', 'drink', 'other'] as $category)
                    <option value="{{ $category }}" @selected(old('category', $shoppingItem->category ?? 'other') === $category)>{{ ucfirst($category) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3 form-check mt-4">
            <input type="checkbox" id="is_bought" name="is_bought" value="1" class="form-check-input" @checked(old('is_bought', $shoppingItem->is_bought ?? false))>
            <label for="is_bought" class="form-check-label">Already bought</label>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Save Shopping Item</button>
        <a href="{{ route('shopping-item.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
