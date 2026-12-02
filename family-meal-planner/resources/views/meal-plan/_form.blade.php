@include('partials.errors')

<form action="{{ $action }}" method="POST" class="card shadow-sm p-4">
    @csrf
    @if (isset($method))
        @method($method)
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $mealPlan->title ?? '') }}" required>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="meal_type" class="form-label">Meal type</label>
            <select id="meal_type" name="meal_type" class="form-select" required>
                @foreach ($mealTypes as $type)
                    <option value="{{ $type }}" @selected(old('meal_type', $mealPlan->meal_type ?? '') === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label for="cuisine" class="form-label">Cuisine</label>
            <select id="cuisine" name="cuisine" class="form-select">
                <option value="">Select cuisine</option>
                @foreach ($cuisines as $cuisine)
                    <option value="{{ $cuisine }}" @selected(old('cuisine', $mealPlan->cuisine ?? '') === $cuisine)>{{ $cuisine }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label for="planned_date" class="form-label">Planned date</label>
            <input type="date" id="planned_date" name="planned_date" class="form-control" value="{{ old('planned_date', $mealPlan->planned_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="budget" class="form-label">Budget</label>
            <input type="number" step="0.01" min="0" id="budget" name="budget" class="form-control" value="{{ old('budget', $mealPlan->budget ?? 0) }}" required>
        </div>
        <div class="col-md-4 mb-3">
            <label for="servings" class="form-label">Servings</label>
            <input type="number" min="1" id="servings" name="servings" class="form-control" value="{{ old('servings', $mealPlan->servings ?? 1) }}" required>
        </div>
        <div class="col-md-4 mb-3 form-check mt-4">
            <input type="checkbox" id="is_cooked" name="is_cooked" value="1" class="form-check-input" @checked(old('is_cooked', $mealPlan->is_cooked ?? false))>
            <label for="is_cooked" class="form-check-label">Already cooked</label>
        </div>
    </div>

    <div class="mb-3">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" class="form-control" rows="4">{{ old('notes', $mealPlan->notes ?? '') }}</textarea>
    </div>

    <div class="mb-3">
        <label for="image_path" class="form-label">Image URL or path</label>
        <input type="text" id="image_path" name="image_path" class="form-control" value="{{ old('image_path', $mealPlan->image_path ?? '') }}">
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Save Meal Plan</button>
        <a href="{{ route('meal-plan.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
