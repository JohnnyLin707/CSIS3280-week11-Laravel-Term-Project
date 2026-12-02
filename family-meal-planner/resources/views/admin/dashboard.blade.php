@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h1 class="h3 mb-4">Admin Dashboard</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body"><h6 class="text-muted">Users</h6><h2>{{ $userCount }}</h2></div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body"><h6 class="text-muted">Meal Plans</h6><h2>{{ $mealPlanCount }}</h2></div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body"><h6 class="text-muted">Shopping Items</h6><h2>{{ $shoppingItemCount }}</h2></div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body"><h6 class="text-muted">Bought Items</h6><h2>{{ $boughtCount }}</h2></div></div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.meal-plan.index') }}" class="btn btn-primary">Manage Meal Plans</a>
        <a href="{{ route('admin.shopping-item.index') }}" class="btn btn-outline-primary">Manage Shopping Items</a>
        <a href="{{ route('admin.user.index') }}" class="btn btn-outline-primary">Manage Users</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">Recent Meal Plans</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Date</th><th>Title</th><th>Owner</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recentPlans as $plan)
                        <tr>
                            <td>{{ $plan->planned_date->format('M d, Y') }}</td>
                            <td>{{ $plan->title }}</td>
                            <td>{{ $plan->user->name }}</td>
                            <td>{{ $plan->is_cooked ? 'Cooked' : 'Planned' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No meal plans.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
