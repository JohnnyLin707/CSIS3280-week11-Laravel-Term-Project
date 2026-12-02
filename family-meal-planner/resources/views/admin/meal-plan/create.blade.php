@extends('layouts.app')

@section('title', 'Admin Create Meal Plan')

@section('content')
    <h1 class="h3 mb-4">Create Meal Plan</h1>
    @include('partials.errors')

    <form action="{{ route('admin.meal-plan.store') }}" method="POST" class="card shadow-sm p-4">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Owner</label>
                <select name="user_id" class="form-select" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Meal type</label>
                <select name="meal_type" class="form-select" required>
                    @foreach ($mealTypes as $type)
                        <option value="{{ $type }}" @selected(old('meal_type') === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Cuisine</label>
                <select name="cuisine" class="form-select">
                    @foreach ($cuisines as $cuisine)
                        <option value="{{ $cuisine }}" @selected(old('cuisine') === $cuisine)>{{ $cuisine }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Planned date</label>
                <input type="date" name="planned_date" class="form-control" value="{{ old('planned_date', now()->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label">Budget</label><input type="number" step="0.01" min="0" name="budget" class="form-control" value="{{ old('budget', 0) }}" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Servings</label><input type="number" min="1" name="servings" class="form-control" value="{{ old('servings', 1) }}" required></div>
            <div class="col-md-4 mb-3 form-check mt-4"><input type="checkbox" name="is_cooked" value="1" class="form-check-input" @checked(old('is_cooked'))><label class="form-check-label">Already cooked</label></div>
        </div>
        <div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea></div>
        <div class="mb-3"><label class="form-label">Image URL or path</label><input type="text" name="image_path" class="form-control" value="{{ old('image_path') }}"></div>
        <button type="submit" class="btn btn-primary">Save Meal Plan</button>
        <a href="{{ route('admin.meal-plan.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
@endsection
