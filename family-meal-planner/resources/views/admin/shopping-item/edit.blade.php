@extends('layouts.app')

@section('title', 'Admin Edit Shopping Item')

@section('content')
    <h1 class="h3 mb-4">Edit Shopping Item</h1>
    @include('partials.errors')

    <form action="{{ route('admin.shopping-item.update', $shoppingItem) }}" method="POST" class="card shadow-sm p-4">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Meal plan</label>
            <select name="meal_plan_id" class="form-select" required>
                @foreach ($mealPlans as $plan)
                    <option value="{{ $plan->id }}" @selected(old('meal_plan_id', $shoppingItem->meal_plan_id) == $plan->id)>{{ $plan->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Item name</label><input type="text" name="name" class="form-control" value="{{ old('name', $shoppingItem->name) }}" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Quantity</label><input type="number" step="0.01" min="0" name="quantity" class="form-control" value="{{ old('quantity', $shoppingItem->quantity) }}" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Unit</label><input type="text" name="unit" class="form-control" value="{{ old('unit', $shoppingItem->unit) }}" required></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select" required>
                    @foreach (['protein','vegetable','staple','seasoning','drink','other'] as $category)
                        <option value="{{ $category }}" @selected(old('category', $shoppingItem->category) === $category)>{{ ucfirst($category) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3 form-check mt-4"><input type="checkbox" name="is_bought" value="1" class="form-check-input" @checked(old('is_bought', $shoppingItem->is_bought))><label class="form-check-label">Already bought</label></div>
        </div>
        <button type="submit" class="btn btn-primary">Update Shopping Item</button>
        <a href="{{ route('admin.shopping-item.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
@endsection
