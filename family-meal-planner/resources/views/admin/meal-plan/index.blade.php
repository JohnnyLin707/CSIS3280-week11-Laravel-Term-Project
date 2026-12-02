@extends('layouts.app')

@section('title', 'Admin Meal Plans')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Admin Meal Plans</h1>
        <a href="{{ route('admin.meal-plan.create') }}" class="btn btn-primary">Create Meal Plan</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead class="table-light"><tr><th>Date</th><th>Title</th><th>Owner</th><th>Type</th><th>Budget</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse ($mealPlans as $plan)
                    <tr>
                        <td>{{ $plan->planned_date->format('M d, Y') }}</td>
                        <td>{{ $plan->title }}</td>
                        <td>{{ $plan->user->name }}</td>
                        <td>{{ strtoupper($plan->meal_type) }}</td>
                        <td>${{ number_format($plan->budget, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.meal-plan.edit', $plan) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.meal-plan.destroy', $plan) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this plan and all shopping items?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No meal plans found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $mealPlans->links() }}
@endsection
