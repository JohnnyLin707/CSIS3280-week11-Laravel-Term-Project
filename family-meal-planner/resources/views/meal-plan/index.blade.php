@extends('layouts.app')

@section('title', 'Meal Plans')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Meal Plans</h1>
        <a href="{{ route('meal-plan.create') }}" class="btn btn-primary">Create Meal Plan</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Cuisine</th>
                    <th>Budget</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mealPlans as $plan)
                    <tr>
                        <td>{{ $plan->planned_date->format('M d, Y') }}</td>
                        <td><a href="{{ route('meal-plan.show', $plan) }}">{{ $plan->title }}</a></td>
                        <td><span class="badge bg-secondary">{{ strtoupper($plan->meal_type) }}</span></td>
                        <td>{{ $plan->cuisine ?? '-' }}</td>
                        <td>${{ number_format($plan->budget, 2) }}</td>
                        <td>
                            @if ($plan->is_cooked)
                                <span class="badge bg-success">Cooked</span>
                            @else
                                <span class="badge bg-warning text-dark">Planned</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('meal-plan.edit', $plan) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('meal-plan.destroy', $plan) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this meal plan and all shopping items?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No meal plans found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $mealPlans->links() }}
@endsection
