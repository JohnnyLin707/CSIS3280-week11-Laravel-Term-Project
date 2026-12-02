@extends('layouts.app')

@section('title', $mealPlan->title)

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-2">{{ $mealPlan->title }}</h1>
            <p class="text-muted mb-1">{{ $mealPlan->planned_date->format('M d, Y') }} &middot; {{ strtoupper($mealPlan->meal_type) }} &middot; {{ $mealPlan->cuisine }}</p>
            <p class="mb-0">Budget: ${{ number_format($mealPlan->budget, 2) }} &middot; Servings: {{ $mealPlan->servings }} &middot; Status: {{ $mealPlan->is_cooked ? 'Cooked' : 'Planned' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('meal-plan.edit', $mealPlan) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="{{ route('shopping-item.create') }}" class="btn btn-sm btn-primary">Add Shopping Item</a>
        </div>
    </div>

    @if ($mealPlan->notes)
        <div class="card mb-4">
            <div class="card-header">Notes</div>
            <div class="card-body">{{ $mealPlan->notes }}</div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Shopping Items</span>
            <span class="badge bg-secondary">{{ $mealPlan->shoppingItems->count() }} items</span>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mealPlan->shoppingItems as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->quantity }} {{ $item->unit }}</td>
                            <td>{{ ucfirst($item->category) }}</td>
                            <td>{!! $item->is_bought ? '<span class="badge bg-success">Bought</span>' : '<span class="badge bg-warning text-dark">To buy</span>' !!}</td>
                            <td class="text-end">
                                <a href="{{ route('shopping-item.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('shopping-item.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No shopping items yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('meal-plan.index') }}" class="btn btn-outline-secondary">Back to Meal Plans</a>
    </div>
@endsection
